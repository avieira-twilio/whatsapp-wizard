<?php

namespace App\Livewire\Wizard\Steps;

use App\Models\OnboardingStep;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class MetaEmbeddedSignup extends Component
{
    public bool $wabaConnected = false;
    public ?string $wabaId     = null;
    public bool $devBypass     = false;

    public function mount(): void
    {
        $this->devBypass = $this->isBypassEnabled();

        $step = OnboardingStep::where('user_id', Auth::id())->where('step', 2)->first();

        if ($step && $step->status === 'complete') {
            $this->wabaConnected = true;
            $this->wabaId        = $step->metadata['waba_id'] ?? null;
        }
    }

    /**
     * Dev-mode bypass: store a sandbox placeholder WABA and mark step complete.
     * Only callable when WHATSAPP_DEV_BYPASS=true.
     */
    public function bypassWithSandbox(): void
    {
        abort_unless($this->isBypassEnabled(), 403);

        $user = Auth::user();

        OnboardingStep::updateOrCreate(
            ['user_id' => $user->id, 'step' => 2],
            [
                'status'       => 'complete',
                'metadata'     => [
                    'waba_id'         => 'sandbox-waba-dev',
                    'phone_number_id' => 'sandbox-phone-id-dev',
                    'access_token'    => encrypt('sandbox-token-dev'),
                    'sandbox'         => true,
                ],
                'completed_at' => now(),
            ]
        );

        $this->wabaConnected = true;
        $this->wabaId        = 'sandbox-waba-dev';
        $this->dispatch('step-complete', step: 2);
    }

    /**
     * Called by JS after the /api/meta/callback POST succeeds (production flow).
     */
    public function onWabaConnected(string $wabaId): void
    {
        $this->wabaConnected = true;
        $this->wabaId        = $wabaId;
        $this->dispatch('step-complete', step: 2);
    }

    private function isBypassEnabled(): bool
    {
        return app()->environment('local') && (bool) env('WHATSAPP_DEV_BYPASS', false);
    }

    public function render()
    {
        return view('livewire.wizard.steps.meta-embedded-signup', [
            'metaAppId'    => config('meta.app_id'),
            'metaConfigId' => config('meta.config_id'),
        ]);
    }
}
