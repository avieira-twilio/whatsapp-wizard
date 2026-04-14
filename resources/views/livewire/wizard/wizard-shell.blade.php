<div class="max-w-3xl mx-auto py-10 px-4">
    {{-- Progress Bar --}}
    <div class="mb-8">
        <h1 class="text-2xl font-bold text-gray-800 mb-4">WhatsApp Onboarding Wizard</h1>
        <div class="flex items-center gap-2">
            @foreach([1 => 'Connect Twilio', 2 => 'Meta Signup', 3 => 'Phone Number', 4 => 'Profile & Templates'] as $num => $label)
                <button
                    wire:click="goToStep({{ $num }})"
                    class="flex items-center gap-2 px-3 py-2 rounded-lg text-sm font-medium transition
                        {{ $currentStep === $num ? 'bg-green-600 text-white' : (in_array($num, $completedSteps) ? 'bg-green-100 text-green-700' : 'bg-gray-200 text-gray-500') }}"
                >
                    @if(in_array($num, $completedSteps))
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                    @else
                        <span class="w-5 h-5 rounded-full border-2 flex items-center justify-center text-xs">{{ $num }}</span>
                    @endif
                    {{ $label }}
                </button>
                @if($num < 4)
                    <div class="flex-1 h-px bg-gray-300"></div>
                @endif
            @endforeach
        </div>
    </div>

    {{-- Step Content --}}
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-8">
        @if($currentStep === 1)
            <livewire:wizard.steps.connect-twilio-account />
        @elseif($currentStep === 2)
            <livewire:wizard.steps.meta-embedded-signup />
        @elseif($currentStep === 3)
            <livewire:wizard.steps.phone-number-registration />
        @elseif($currentStep === 4)
            <livewire:wizard.steps.business-profile-templates />
        @endif
    </div>

    {{-- Listen for step completion to advance --}}
    <script>
        document.addEventListener('livewire:initialized', () => {
            Livewire.on('step-complete', ({ step }) => {
                if (step < 4) {
                    setTimeout(() => @this.goToStep(step + 1), 800);
                }
            });
        });
    </script>
</div>
