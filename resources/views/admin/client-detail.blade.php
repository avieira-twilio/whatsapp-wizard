<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div class="flex items-center gap-3">
                <a href="{{ route('admin.dashboard') }}" class="text-gray-400 hover:text-gray-600">← Admin</a>
                <h2 class="font-semibold text-xl text-gray-800">{{ $user->name }}</h2>
                <span class="text-sm text-gray-400">{{ $user->email }}</span>
            </div>
            <form method="POST" action="{{ route('admin.clients.impersonate', $user) }}">
                @csrf
                <button class="bg-orange-500 hover:bg-orange-600 text-white text-sm font-medium px-4 py-2 rounded-lg transition">
                    View as Client
                </button>
            </form>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

            {{-- Onboarding steps --}}
            <div class="bg-white rounded-2xl border border-gray-100 p-6">
                <h3 class="font-semibold text-gray-800 mb-4">Onboarding Steps</h3>
                <div class="grid grid-cols-4 gap-3">
                    @foreach([1 => 'Connect Twilio', 2 => 'Meta Signup', 3 => 'Phone Number', 4 => 'Profile & Templates'] as $num => $label)
                        @php $step = $steps[$num] ?? null; $done = $step && $step->status === 'complete'; @endphp
                        <div class="border {{ $done ? 'border-green-200 bg-green-50' : 'border-gray-200 bg-gray-50' }} rounded-xl p-4">
                            <div class="w-6 h-6 rounded-full flex items-center justify-center mb-2 {{ $done ? 'bg-green-500' : 'bg-gray-300' }}">
                                @if($done)
                                    <svg class="w-3 h-3 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                @else
                                    <span class="text-xs text-white font-bold">{{ $num }}</span>
                                @endif
                            </div>
                            <p class="text-xs font-medium text-gray-700">{{ $label }}</p>
                            @if($done)
                                <p class="text-xs text-gray-400 mt-0.5">{{ $step->completed_at?->format('M j') }}</p>
                            @else
                                <p class="text-xs text-gray-400 mt-0.5">Pending</p>
                            @endif
                        </div>
                    @endforeach
                </div>
            </div>

            {{-- Senders & Templates side by side --}}
            <div class="grid grid-cols-2 gap-6">
                <div class="bg-white rounded-2xl border border-gray-100 p-6">
                    <h3 class="font-semibold text-gray-800 mb-3">WhatsApp Senders ({{ $senders->count() }})</h3>
                    @forelse($senders as $s)
                        <div class="text-sm py-2 border-b border-gray-50 last:border-0">
                            <p class="font-mono font-medium">{{ $s->phone_number }}</p>
                            <p class="text-xs text-gray-400">{{ $s->status }}</p>
                        </div>
                    @empty
                        <p class="text-sm text-gray-400">None yet</p>
                    @endforelse
                </div>

                <div class="bg-white rounded-2xl border border-gray-100 p-6">
                    <h3 class="font-semibold text-gray-800 mb-3">Message Templates ({{ $templates->count() }})</h3>
                    @forelse($templates as $t)
                        <div class="text-sm py-2 border-b border-gray-50 last:border-0 flex items-center justify-between">
                            <div>
                                <p class="font-mono font-medium">{{ $t->name }}</p>
                                <p class="text-xs text-gray-400">{{ $t->category }} · {{ $t->language }}</p>
                            </div>
                            @php $colors = ['pending' => 'bg-yellow-100 text-yellow-700', 'approved' => 'bg-green-100 text-green-700', 'rejected' => 'bg-red-100 text-red-700']; @endphp
                            <span class="px-2 py-0.5 rounded-full text-xs font-medium {{ $colors[$t->meta_status] ?? '' }}">{{ ucfirst($t->meta_status) }}</span>
                        </div>
                    @empty
                        <p class="text-sm text-gray-400">None yet</p>
                    @endforelse
                </div>
            </div>

            {{-- Business profile --}}
            @if($profile)
                <div class="bg-white rounded-2xl border border-gray-100 p-6">
                    <h3 class="font-semibold text-gray-800 mb-3">Business Profile</h3>
                    <div class="flex items-start gap-4">
                        @if($profile->logo_path)
                            <img src="{{ Storage::url($profile->logo_path) }}" class="w-14 h-14 rounded-lg object-cover" alt="Logo" />
                        @endif
                        <div>
                            <p class="font-medium text-gray-800">{{ $profile->display_name }}</p>
                            <p class="text-sm text-gray-500 mt-0.5">{{ $profile->description }}</p>
                            @if($profile->address)
                                <p class="text-xs text-gray-400 mt-1">{{ $profile->address }}</p>
                            @endif
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
