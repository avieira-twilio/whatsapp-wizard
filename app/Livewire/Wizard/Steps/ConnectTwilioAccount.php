<?php

namespace App\Livewire\Wizard\Steps;

use App\Models\OnboardingStep;
use App\Models\TwilioAccount;
use App\Services\TwilioService;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class ConnectTwilioAccount extends Component
{
    public string $accountSid = '';
    public string $authToken  = '';
    public ?string $error     = null;
    public bool $success      = false;

    protected array $rules = [
        'accountSid' => 'required|string|starts_with:AC',
        'authToken'  => 'required|string|min:32',
    ];

    public function save(): void
    {
        $this->error = null;
        $this->validate();

        $service = new TwilioService($this->accountSid, $this->authToken);

        if (! $service->validateAccount()) {
            $this->error = 'Could not validate these credentials. Please check your Account SID and Auth Token.';
            return;
        }

        $friendlyName = $service->getAccountFriendlyName();
        $user = Auth::user();

        TwilioAccount::updateOrCreate(
            ['user_id' => $user->id],
            [
                'account_sid'   => $this->accountSid,
                'auth_token'    => $this->authToken,
                'friendly_name' => $friendlyName,
                'connected_at'  => now(),
            ]
        );

        OnboardingStep::updateOrCreate(
            ['user_id' => $user->id, 'step' => 1],
            ['status' => 'complete', 'completed_at' => now()]
        );

        $this->success = true;
        $this->dispatch('step-complete', step: 1);
    }

    public function render()
    {
        $existing = TwilioAccount::where('user_id', Auth::id())->first();

        return view('livewire.wizard.steps.connect-twilio-account', compact('existing'));
    }
}
