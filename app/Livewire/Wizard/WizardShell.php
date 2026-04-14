<?php

namespace App\Livewire\Wizard;

use App\Models\OnboardingStep;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class WizardShell extends Component
{
    public int $currentStep = 1;

    public function mount(?int $step = null): void
    {
        $this->currentStep = $step ?? $this->resolveCurrentStep();
    }

    private function resolveCurrentStep(): int
    {
        $user = Auth::user();

        // Find the first incomplete step (1–4)
        for ($i = 1; $i <= 4; $i++) {
            $stepRecord = OnboardingStep::where('user_id', $user->id)
                ->where('step', $i)
                ->first();

            if (! $stepRecord || $stepRecord->status !== 'complete') {
                return $i;
            }
        }

        return 4; // all complete, show last step
    }

    public function goToStep(int $step): void
    {
        if ($step >= 1 && $step <= 4) {
            $this->currentStep = $step;
        }
    }

    public function render()
    {
        $user = Auth::user();
        $completedSteps = OnboardingStep::where('user_id', $user->id)
            ->where('status', 'complete')
            ->pluck('step')
            ->toArray();

        return view('livewire.wizard.wizard-shell', [
            'completedSteps' => $completedSteps,
        ])->layout('layouts.app');
    }
}
