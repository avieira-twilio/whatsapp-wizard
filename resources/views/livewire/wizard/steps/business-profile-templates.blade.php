<div class="space-y-10">
    <div>
        <h2 class="text-xl font-semibold text-gray-800 mb-1">Step 4 — Business Profile & Message Template</h2>
        <p class="text-sm text-gray-500">Complete both sections below to finish onboarding.</p>
    </div>

    {{-- Business Profile --}}
    <div class="border border-gray-200 rounded-xl p-6">
        <h3 class="text-base font-semibold text-gray-700 mb-4">Business Profile</h3>

        @if($profileSaved)
            <div class="rounded-lg bg-green-50 border border-green-200 p-3 text-green-800 text-sm flex items-center gap-2">
                <svg class="w-4 h-4 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                Business profile saved.
            </div>
        @else
            @if($profileError)
                <div class="rounded-lg bg-red-50 border border-red-200 p-3 text-red-700 text-sm mb-4">{{ $profileError }}</div>
            @endif
            <form wire:submit="saveProfile" class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Display Name <span class="text-red-500">*</span></label>
                    <input type="text" wire:model="displayName" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-green-500" />
                    @error('displayName') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Description</label>
                    <textarea wire:model="description" rows="3" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-green-500"></textarea>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Address</label>
                    <input type="text" wire:model="address" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-green-500" />
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Logo (optional, max 2MB)</label>
                    <input type="file" wire:model="logo" accept="image/*" class="text-sm" />
                    @error('logo') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
                <button type="submit" class="bg-green-600 hover:bg-green-700 text-white font-semibold px-5 py-2 rounded-lg text-sm transition" wire:loading.attr="disabled">
                    <span wire:loading.remove wire:target="saveProfile">Save Profile</span>
                    <span wire:loading wire:target="saveProfile">Saving…</span>
                </button>
            </form>
        @endif
    </div>

    {{-- Message Template --}}
    <div class="border border-gray-200 rounded-xl p-6">
        <h3 class="text-base font-semibold text-gray-700 mb-1">Message Template</h3>
        <p class="text-xs text-gray-500 mb-4">Templates are submitted to Meta for approval. Use <code class="bg-gray-100 px-1 rounded">@{{1}}</code> for variables.</p>

        @if($templateSaved)
            <div class="rounded-lg bg-green-50 border border-green-200 p-3 text-green-800 text-sm flex items-center gap-2">
                <svg class="w-4 h-4 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                Template submitted for approval.
            </div>
        @else
            @if($templateError)
                <div class="rounded-lg bg-red-50 border border-red-200 p-3 text-red-700 text-sm mb-4">{{ $templateError }}</div>
            @endif
            <form wire:submit="saveTemplate" class="space-y-4">
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Template Name <span class="text-red-500">*</span></label>
                        <input type="text" wire:model="templateName" placeholder="e.g. order_confirmation"
                            class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-green-500 font-mono" />
                        <p class="text-xs text-gray-400 mt-1">Lowercase letters, numbers, underscores only.</p>
                        @error('templateName') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Category <span class="text-red-500">*</span></label>
                        <select wire:model="templateCategory" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-green-500">
                            <option value="UTILITY">Utility</option>
                            <option value="MARKETING">Marketing</option>
                            <option value="AUTHENTICATION">Authentication</option>
                        </select>
                    </div>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Language</label>
                    <select wire:model="templateLanguage" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-green-500">
                        <option value="en_US">English (US)</option>
                        <option value="en_GB">English (UK)</option>
                        <option value="es">Spanish</option>
                        <option value="pt_BR">Portuguese (Brazil)</option>
                        <option value="fr">French</option>
                        <option value="de">German</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Message Body <span class="text-red-500">*</span></label>
                    <textarea wire:model="templateBody" rows="4"
                        placeholder="Hello @{{1}}, your order @{{2}} has been confirmed."
                        class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-green-500 font-mono"></textarea>
                    @error('templateBody') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
                <button type="submit" class="bg-green-600 hover:bg-green-700 text-white font-semibold px-5 py-2 rounded-lg text-sm transition" wire:loading.attr="disabled">
                    <span wire:loading.remove wire:target="saveTemplate">Submit Template</span>
                    <span wire:loading wire:target="saveTemplate">Submitting…</span>
                </button>
            </form>
        @endif
    </div>
</div>
