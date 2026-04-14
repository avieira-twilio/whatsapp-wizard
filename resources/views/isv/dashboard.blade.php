<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800">My Onboarding Progress</h2>
            @if(session('impersonating_user_id'))
                <div class="flex items-center gap-3">
                    <span class="text-sm bg-yellow-100 text-yellow-800 px-3 py-1 rounded-full font-medium">
                        Viewing as {{ $user->name }}
                    </span>
                    <form method="POST" action="{{ route('admin.stop-impersonating') }}">
                        @csrf
                        <button class="text-sm text-red-600 underline">Stop Impersonating</button>
                    </form>
                </div>
            @endif
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">

            {{-- Progress summary --}}
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 mb-6">
                <div class="flex items-center justify-between mb-4">
                    <div>
                        <p class="text-sm text-gray-500">Welcome, {{ $user->name }}</p>
                        <p class="text-2xl font-bold text-gray-800">{{ $completedCount }}/4 steps complete</p>
                    </div>
                    @if($completedCount < 4)
                        <a href="{{ route('wizard') }}" class="bg-green-600 hover:bg-green-700 text-white font-semibold px-5 py-2 rounded-lg text-sm transition">
                            {{ $completedCount === 0 ? 'Start Onboarding' : 'Continue Wizard' }}
                        </a>
                    @else
                        <span class="bg-green-100 text-green-700 font-semibold px-4 py-2 rounded-lg text-sm">✓ Onboarding Complete</span>
                    @endif
                </div>
                <div class="w-full bg-gray-200 rounded-full h-2">
                    <div class="bg-green-500 h-2 rounded-full transition-all" style="width: {{ ($completedCount / 4) * 100 }}%"></div>
                </div>
            </div>

            {{-- Step cards --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                @foreach([1 => ['Connect Twilio Account', 'Link your Twilio credentials'], 2 => ['Meta Embedded Signup', 'Connect your WhatsApp Business Account'], 3 => ['Phone Number', 'Register a number for WhatsApp'], 4 => ['Business Profile & Templates', 'Set up your profile and message templates']] as $num => $info)
                    @php $step = $steps[$num] ?? null; $done = $step && $step->status === 'complete'; @endphp
                    <div class="bg-white rounded-xl border {{ $done ? 'border-green-200' : 'border-gray-200' }} p-5 flex items-start gap-4">
                        <div class="w-8 h-8 rounded-full flex items-center justify-center flex-shrink-0 {{ $done ? 'bg-green-500' : 'bg-gray-200' }}">
                            @if($done)
                                <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                            @else
                                <span class="text-xs font-bold text-gray-500">{{ $num }}</span>
                            @endif
                        </div>
                        <div>
                            <p class="font-medium text-gray-800 text-sm">{{ $info[0] }}</p>
                            <p class="text-xs text-gray-500 mt-0.5">{{ $info[1] }}</p>
                            @if($done)
                                <p class="text-xs text-green-600 mt-1 font-medium">Completed {{ $step->completed_at?->diffForHumans() }}</p>
                            @else
                                <a href="{{ route('wizard', ['step' => $num]) }}" class="text-xs text-green-600 underline mt-1 inline-block">Start this step →</a>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>

            {{-- Quick links --}}
            @if($completedCount > 0)
                <div class="mt-6 flex gap-4">
                    <a href="{{ route('senders') }}" class="text-sm text-gray-600 hover:text-green-600 underline">View Senders</a>
                    <a href="{{ route('templates') }}" class="text-sm text-gray-600 hover:text-green-600 underline">View Templates</a>
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
