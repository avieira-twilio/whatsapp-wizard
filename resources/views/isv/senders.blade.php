<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">WhatsApp Senders</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                @if($senders->isEmpty())
                    <div class="p-10 text-center text-gray-500">
                        <p class="text-sm">No senders registered yet.</p>
                        <a href="{{ route('wizard', ['step' => 3]) }}" class="mt-2 inline-block text-sm text-green-600 underline">Complete step 3 to register a number</a>
                    </div>
                @else
                    <table class="w-full text-sm">
                        <thead class="bg-gray-50 border-b border-gray-100">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Phone Number</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">WABA ID</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Registered</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-50">
                            @foreach($senders as $sender)
                                <tr>
                                    <td class="px-6 py-4 font-mono font-medium">{{ $sender->phone_number }}</td>
                                    <td class="px-6 py-4 font-mono text-gray-500 text-xs">{{ $sender->waba_id }}</td>
                                    <td class="px-6 py-4">
                                        <span class="px-2 py-0.5 rounded-full text-xs font-medium
                                            {{ $sender->status === 'active' ? 'bg-green-100 text-green-700' : 'bg-yellow-100 text-yellow-700' }}">
                                            {{ ucfirst($sender->status) }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 text-gray-500">{{ $sender->created_at->diffForHumans() }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
