<?php

namespace App\Livewire\Wizard\Steps;

use App\Models\BusinessProfile;
use App\Models\MessageTemplate;
use App\Models\OnboardingStep;
use App\Models\TwilioAccount;
use App\Models\WhatsappSender;
use App\Services\TwilioService;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Livewire\Component;
use Livewire\WithFileUploads;

class BusinessProfileTemplates extends Component
{
    use WithFileUploads;

    // Business profile fields
    public string $displayName  = '';
    public string $description  = '';
    public string $address      = '';
    public $logo                = null;

    // Template fields
    public string $templateName     = '';
    public string $templateCategory = 'UTILITY';
    public string $templateLanguage = 'en_US';
    public string $templateBody     = '';

    public ?string $profileError  = null;
    public bool $profileSaved     = false;
    public ?string $templateError = null;
    public bool $templateSaved    = false;

    protected array $rules = [
        'displayName'      => 'required|string|max:100',
        'description'      => 'nullable|string|max:512',
        'address'          => 'nullable|string|max:256',
        'logo'             => 'nullable|image|max:2048',
        'templateName'     => 'required|string|max:64|regex:/^[a-z0-9_]+$/',
        'templateCategory' => 'required|in:MARKETING,UTILITY,AUTHENTICATION',
        'templateLanguage' => 'required|string',
        'templateBody'     => 'required|string|max:1024',
    ];

    public function mount(): void
    {
        $profile = BusinessProfile::where('user_id', Auth::id())->first();
        if ($profile) {
            $this->displayName = $profile->display_name;
            $this->description = $profile->description ?? '';
            $this->address     = $profile->address ?? '';
        }
    }

    public function saveProfile(): void
    {
        $this->profileError = null;
        $this->validateOnly('displayName');
        $this->validateOnly('description');
        $this->validateOnly('address');
        $this->validateOnly('logo');

        $user    = Auth::user();
        $account = TwilioAccount::where('user_id', $user->id)->first();
        $sender  = WhatsappSender::where('user_id', $user->id)->first();

        $logoPath = null;
        if ($this->logo) {
            $logoPath = $this->logo->store('logos', 'public');
        }

        $profile = BusinessProfile::updateOrCreate(
            ['user_id' => $user->id],
            [
                'display_name' => $this->displayName,
                'description'  => $this->description,
                'address'      => $this->address,
                'logo_path'    => $logoPath ?? optional(BusinessProfile::where('user_id', $user->id)->first())->logo_path,
            ]
        );

        $isSandbox = $this->isSandboxMode($user);

        if ($account && $sender && ! $isSandbox) {
            $logoUrl = $logoPath ? Storage::disk('public')->url($logoPath) : null;

            $service = new TwilioService($account->account_sid, $account->auth_token);
            $service->updateBusinessProfile($sender->phone_number, [
                'display_name' => $this->displayName,
                'description'  => $this->description,
                'address'      => $this->address,
                'logo_url'     => $logoUrl,
            ]);
        }

        $this->profileSaved = true;
        $this->checkCompletion($user);
    }

    public function saveTemplate(): void
    {
        $this->templateError = null;
        $this->validateOnly('templateName');
        $this->validateOnly('templateCategory');
        $this->validateOnly('templateLanguage');
        $this->validateOnly('templateBody');

        $user    = Auth::user();
        $account = TwilioAccount::where('user_id', $user->id)->first();
        $sender  = WhatsappSender::where('user_id', $user->id)->first();

        if (! $account) {
            $this->templateError = 'No Twilio account connected.';
            return;
        }

        $isSandbox = $this->isSandboxMode($user);
        $twilioSid = null;

        if (! $isSandbox) {
            $service = new TwilioService($account->account_sid, $account->auth_token);
            $result  = $service->createMessageTemplate($this->templateName, $this->templateBody, $this->templateLanguage);

            if (isset($result['error'])) {
                $this->templateError = $result['error'];
                return;
            }

            $twilioSid = $result['sid'] ?? null;
        }

        MessageTemplate::create([
            'user_id'     => $user->id,
            'name'        => $this->templateName,
            'category'    => $this->templateCategory,
            'language'    => $this->templateLanguage,
            'body'        => $this->templateBody,
            'meta_status' => $isSandbox ? 'pending' : ($result['status'] ?? 'pending'),
            'twilio_sid'  => $twilioSid,
        ]);

        $this->templateSaved = true;
        $this->checkCompletion($user);
    }

    private function isSandboxMode($user): bool
    {
        // Sandbox if the WABA stored in step 2 is the dev placeholder
        $step2 = \App\Models\OnboardingStep::where('user_id', $user->id)->where('step', 2)->first();
        return $step2 && ($step2->metadata['waba_id'] ?? null) === 'sandbox-waba-dev';
    }

    private function checkCompletion($user): void
    {
        if ($this->profileSaved && $this->templateSaved) {
            OnboardingStep::updateOrCreate(
                ['user_id' => $user->id, 'step' => 4],
                ['status' => 'complete', 'completed_at' => now()]
            );
            $this->dispatch('step-complete', step: 4);
        }
    }

    public function render()
    {
        return view('livewire.wizard.steps.business-profile-templates');
    }
}
