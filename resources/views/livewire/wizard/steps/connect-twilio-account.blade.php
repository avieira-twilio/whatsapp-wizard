<div>
    <h2 class="text-xl font-semibold text-gray-800 mb-1">Step 1 — Connect Your Twilio Account</h2>
    <p class="text-sm text-gray-500 mb-6">Enter your Twilio Account SID and Auth Token. You can find these in the <a href="https://console.twilio.com" target="_blank" class="text-green-600 underline">Twilio Console</a>.</p>

    @if($success)
        <div class="rounded-lg bg-green-50 border border-green-200 p-4 text-green-800 flex items-center gap-2">
            <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
            Twilio account connected successfully! Moving to next step…
        </div>
    @else
        @if($existing)
            <div class="rounded-lg bg-blue-50 border border-blue-200 p-3 text-blue-800 text-sm mb-4">
                Currently connected: <strong>{{ $existing->friendly_name ?? $existing->account_sid }}</strong>. Re-enter credentials to update.
            </div>
        @endif

        @if($error)
            <div class="rounded-lg bg-red-50 border border-red-200 p-3 text-red-700 text-sm mb-4">{{ $error }}</div>
        @endif

        <form wire:submit="save" class="space-y-5">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Account SID</label>
                <input type="text" wire:model="accountSid" placeholder="ACxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxx"
                    class="w-full border border-gray-300 rounded-lg px-4 py-2 text-sm focus:ring-2 focus:ring-green-500 focus:border-green-500 font-mono" />
                @error('accountSid') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Auth Token</label>
                <input type="password" wire:model="authToken" placeholder="••••••••••••••••••••••••••••••••"
                    class="w-full border border-gray-300 rounded-lg px-4 py-2 text-sm focus:ring-2 focus:ring-green-500 focus:border-green-500 font-mono" />
                @error('authToken') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <button type="submit"
                class="bg-green-600 hover:bg-green-700 text-white font-semibold px-6 py-2 rounded-lg text-sm transition flex items-center gap-2"
                wire:loading.attr="disabled">
                <span wire:loading.remove>Validate & Connect</span>
                <span wire:loading>Validating…</span>
            </button>
        </form>
    @endif
</div>
