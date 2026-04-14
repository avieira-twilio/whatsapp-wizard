<div>
    <h2 class="text-xl font-semibold text-gray-800 mb-1">Step 2 — Connect WhatsApp Business Account</h2>
    <p class="text-sm text-gray-500 mb-6">Sign in with Facebook and authorize your WhatsApp Business Account (WABA) to be linked to Twilio.</p>

    @if($wabaConnected)
        <div class="rounded-lg bg-green-50 border border-green-200 p-4 text-green-800 flex items-center gap-2">
            <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
            WABA connected!
            @if($wabaId === 'sandbox-waba-dev')
                <span class="text-xs bg-yellow-100 text-yellow-700 px-2 py-0.5 rounded-full font-medium ml-1">Sandbox / Dev Mode</span>
            @else
                <code class="font-mono text-xs bg-green-100 px-1 rounded">{{ $wabaId }}</code>
            @endif
        </div>
    @else
        {{-- Dev bypass --}}
        @if($devBypass)
            <div class="rounded-lg bg-yellow-50 border border-yellow-300 p-4 mb-6">
                <p class="text-sm font-semibold text-yellow-800 mb-1">🛠 Dev Mode</p>
                <p class="text-sm text-yellow-700 mb-3">
                    Meta App credentials are not configured yet. Use the sandbox bypass to continue testing the wizard flow.
                </p>
                <button wire:click="bypassWithSandbox"
                    class="bg-yellow-500 hover:bg-yellow-600 text-white font-semibold px-5 py-2 rounded-lg text-sm transition"
                    wire:loading.attr="disabled">
                    <span wire:loading.remove>Continue with Sandbox (Dev Mode)</span>
                    <span wire:loading>Setting up…</span>
                </button>
            </div>
            <div class="text-sm text-gray-400 text-center">— or connect a real Meta account below —</div>
            <div class="mt-4">
        @endif

        <div id="meta-signup-error" class="hidden rounded-lg bg-red-50 border border-red-200 p-3 text-red-700 text-sm mb-4"></div>

        @if($metaAppId)
            <button id="meta-signup-btn"
                class="bg-blue-600 hover:bg-blue-700 text-white font-semibold px-6 py-3 rounded-lg text-sm transition flex items-center gap-3 {{ $devBypass ? 'opacity-50' : '' }}">
                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M24 12.073C24 5.405 18.627 0 12 0S0 5.405 0 12.073C0 18.1 4.388 23.094 10.125 24v-8.437H7.078v-3.49h3.047V9.41c0-3.025 1.792-4.697 4.533-4.697 1.312 0 2.686.235 2.686.235v2.97H15.83c-1.49 0-1.955.93-1.955 1.874v2.25h3.328l-.532 3.49h-2.796V24C19.612 23.094 24 18.1 24 12.073z"/></svg>
                Continue with Facebook
            </button>
        @else
            <p class="text-sm text-gray-400 italic">Facebook login not available — META_APP_ID not configured.</p>
        @endif

        @if($devBypass)
            </div>
        @endif

        {{-- Facebook JS SDK (only loaded when app ID is configured) --}}
        @if($metaAppId)
        <script>
            window.fbAsyncInit = function () {
                FB.init({
                    appId: '{{ $metaAppId }}',
                    autoLogAppEvents: true,
                    xfbml: true,
                    version: '{{ config("meta.graph_version", "v21.0") }}'
                });
            };

            (function (d, s, id) {
                var js, fjs = d.getElementsByTagName(s)[0];
                if (d.getElementById(id)) return;
                js = d.createElement(s); js.id = id;
                js.src = "https://connect.facebook.net/en_US/sdk.js";
                fjs.parentNode.insertBefore(js, fjs);
            }(document, 'script', 'facebook-jssdk'));

            document.addEventListener('DOMContentLoaded', function () {
                var btn = document.getElementById('meta-signup-btn');
                var errBox = document.getElementById('meta-signup-error');
                if (!btn) return;

                btn.addEventListener('click', function () {
                    FB.login(function (response) {
                        if (response.authResponse && response.authResponse.code) {
                            fetch('{{ route("meta.callback") }}', {
                                method: 'POST',
                                headers: {
                                    'Content-Type': 'application/json',
                                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                                },
                                body: JSON.stringify({ code: response.authResponse.code })
                            })
                            .then(r => r.json())
                            .then(data => {
                                if (data.waba_id) {
                                    @this.onWabaConnected(data.waba_id);
                                } else {
                                    errBox.textContent = data.message || 'Connection failed.';
                                    errBox.classList.remove('hidden');
                                }
                            });
                        }
                    }, {
                        config_id: '{{ $metaConfigId }}',
                        response_type: 'code',
                        override_default_response_type: true,
                        extras: { sessionInfoVersion: 2 }
                    });
                });
            });
        </script>
        @endif
    @endif
</div>
