<div>
    <h2 class="text-xl font-semibold text-gray-800 mb-1">Step 3 — Register Your Phone Number</h2>
    <p class="text-sm text-gray-500 mb-6">Select the phone number you want to activate for WhatsApp.</p>

    @if($success)
        <div class="rounded-lg bg-green-50 border border-green-200 p-4 text-green-800 flex items-center gap-2">
            <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
            Phone number registered for WhatsApp!
        </div>
    @else
        @if($error)
            <div class="rounded-lg bg-red-50 border border-red-200 p-3 text-red-700 text-sm mb-4">{{ $error }}</div>
        @endif

        {{-- Dev sandbox option --}}
        @if($devBypass)
            <div class="rounded-lg bg-yellow-50 border border-yellow-300 p-4 mb-6">
                <p class="text-sm font-semibold text-yellow-800 mb-1">🛠 Dev Mode — Twilio WhatsApp Sandbox</p>
                <p class="text-sm text-yellow-700 mb-3">
                    Use the shared Twilio sandbox number <strong class="font-mono">{{ $sandboxNumber }}</strong> for testing.
                </p>

                <div class="bg-white border border-yellow-200 rounded-lg p-3 mb-3 text-sm">
                    <p class="font-medium text-gray-700 mb-1">To receive WhatsApp messages in the sandbox:</p>
                    <ol class="list-decimal list-inside space-y-1 text-gray-600">
                        <li>Open WhatsApp on your phone</li>
                        <li>Send a message to <strong class="font-mono">{{ $sandboxNumber }}</strong></li>
                        <li>Find your sandbox join code in the <a href="https://console.twilio.com/us1/develop/sms/try-it-out/whatsapp-learn" target="_blank" class="text-blue-600 underline">Twilio Console → Messaging → Try it out → WhatsApp</a></li>
                        <li>Send that join code (e.g. <code class="bg-gray-100 px-1 rounded">join example-word</code>) to the sandbox number</li>
                    </ol>
                </div>

                <button wire:click="useSandbox"
                    class="bg-yellow-500 hover:bg-yellow-600 text-white font-semibold px-5 py-2 rounded-lg text-sm transition"
                    wire:loading.attr="disabled">
                    <span wire:loading.remove>Use Sandbox Number</span>
                    <span wire:loading>Setting up…</span>
                </button>
            </div>
            <div class="text-sm text-gray-400 text-center mb-4">— or register a real number below —</div>
        @endif

        {{-- Real number selection --}}
        @if(count($availableNumbers) > 0)
            <form wire:submit="register" class="space-y-5">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Select a phone number from your Twilio account</label>
                    <div class="space-y-2">
                        @foreach($availableNumbers as $number)
                            <label class="flex items-center gap-3 p-3 border rounded-lg cursor-pointer hover:bg-gray-50
                                {{ $selectedSid === $number['sid'] ? 'border-green-500 bg-green-50' : 'border-gray-200' }}">
                                <input type="radio" wire:model="selectedSid" value="{{ $number['sid'] }}" class="text-green-600" />
                                <div>
                                    <p class="font-medium text-sm text-gray-800 font-mono">{{ $number['phone_number'] }}</p>
                                    <p class="text-xs text-gray-500">{{ $number['friendly_name'] }}</p>
                                </div>
                            </label>
                        @endforeach
                    </div>
                    @error('selectedSid') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <button type="submit"
                    class="bg-green-600 hover:bg-green-700 text-white font-semibold px-6 py-2 rounded-lg text-sm transition"
                    wire:loading.attr="disabled">
                    <span wire:loading.remove>Register for WhatsApp</span>
                    <span wire:loading>Registering…</span>
                </button>
            </form>
        @else
            <div class="rounded-lg bg-gray-50 border border-gray-200 p-4 text-gray-600 text-sm">
                No phone numbers found on this Twilio account.
                <a href="https://console.twilio.com/us1/develop/phone-numbers/manage/incoming" target="_blank" class="text-blue-600 underline">Buy a number in the Twilio Console</a>,
                then <button wire:click="loadNumbers" class="underline font-medium text-green-600">reload</button>.
            </div>
        @endif
    @endif
</div>
