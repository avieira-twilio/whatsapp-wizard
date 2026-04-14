<?php

namespace App\Livewire\Wizard\Steps;

use App\Models\OnboardingStep;
use App\Models\TwilioAccount;
use App\Models\WhatsappSender;
use App\Services\TwilioService;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class PhoneNumberRegistration extends Component
{
    public array $availableNumbers = [];
    public string $selectedSid     = '';
    public ?string $error          = null;
    public bool $success           = false;
    public bool $devBypass         = false;
    public string $sandboxNumber   = '';

    public function mount(): void
    {
        $this->devBypass     = $this->isBypassEnabled();
        $this->sandboxNumber = env('TWILIO_WHATSAPP_SANDBOX_NUMBER', '+14155238886');
        $this->loadNumbers();
    }

    public function loadNumbers(): void
    {
        $account = TwilioAccount::where('user_id', Auth::id())->first();

        if (! $account) {
            $this->error = 'No Twilio account connected. Please complete step 1 first.';
            return;
        }

        $service = new TwilioService($account->account_sid, $account->auth_token);
        $this->availableNumbers = $service->listIncomingNumbers();
    }

    /**
     * Dev bypass: use the Twilio shared sandbox number instead of registering a real one.
     */
    public function useSandbox(): void
    {
        abort_unless($this->isBypassEnabled(), 403);

        $user = Auth::user();

        WhatsappSender::updateOrCreate(
            ['user_id' => $user->id, 'phone_number' => $this->sandboxNumber],
            [
                'twilio_sid' => 'sandbox',
                'waba_id'    => 'sandbox-waba-dev',
                'status'     => 'sandbox',
            ]
        );

        OnboardingStep::updateOrCreate(
            ['user_id' => $user->id, 'step' => 3],
            [
                'status'       => 'complete',
                'metadata'     => [
                    'phone_number' => $this->sandboxNumber,
                    'sandbox'      => true,
                ],
                'completed_at' => now(),
            ]
        );

        $this->success = true;
        $this->dispatch('step-complete', step: 3);
    }

    public function register(): void
    {
        $this->error = null;
        $this->validate(['selectedSid' => 'required|string']);

        $user    = Auth::user();
        $account = TwilioAccount::where('user_id', $user->id)->first();
        $step2   = OnboardingStep::where('user_id', $user->id)->where('step', 2)->first();

        if (! $account || ! $step2) {
            $this->error = 'Please complete the previous steps first.';
            return;
        }

        $wabaId        = $step2->metadata['waba_id'] ?? null;
        $phoneNumberId = $step2->metadata['phone_number_id'] ?? null;

        $numberData = collect($this->availableNumbers)->firstWhere('sid', $this->selectedSid);

        if (! $numberData) {
            $this->error = 'Selected number not found.';
            return;
        }

        // Skip the real Twilio API call when using sandbox/dev WABA placeholder
        $isSandboxWaba = in_array($wabaId, ['sandbox-waba-dev', null]);

        if (! $isSandboxWaba) {
            $service = new TwilioService($account->account_sid, $account->auth_token);
            $result  = $service->registerWhatsapp($this->selectedSid, $wabaId, $phoneNumberId);

            if (isset($result['error'])) {
                $this->error = $result['error'];
                return;
            }
        }

        WhatsappSender::updateOrCreate(
            ['user_id' => $user->id, 'phone_number' => $numberData['phone_number']],
            [
                'twilio_sid' => $this->selectedSid,
                'waba_id'    => $wabaId,
                'status'     => 'active',
            ]
        );

        OnboardingStep::updateOrCreate(
            ['user_id' => $user->id, 'step' => 3],
            [
                'status'       => 'complete',
                'metadata'     => ['phone_number' => $numberData['phone_number']],
                'completed_at' => now(),
            ]
        );

        $this->success = true;
        $this->dispatch('step-complete', step: 3);
    }

    private function isBypassEnabled(): bool
    {
        return app()->environment('local') && (bool) env('WHATSAPP_DEV_BYPASS', false);
    }

    public function render()
    {
        return view('livewire.wizard.steps.phone-number-registration');
    }
}
