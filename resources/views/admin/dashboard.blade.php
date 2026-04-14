<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">Admin — ISV Clients</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">

            {{-- Stats row --}}
            <div class="grid grid-cols-3 gap-4 mb-6">
                <div class="bg-white rounded-xl border border-gray-100 p-5">
                    <p class="text-xs text-gray-500 uppercase font-medium">Total Clients</p>
                    <p class="text-3xl font-bold text-gray-800 mt-1">{{ $clients->total() }}</p>
                </div>
                <div class="bg-white rounded-xl border border-gray-100 p-5">
                    <p class="text-xs text-gray-500 uppercase font-medium">Fully Onboarded</p>
                    <p class="text-3xl font-bold text-green-600 mt-1">{{ $clients->where('completed_steps', 4)->count() }}</p>
                </div>
                <div class="bg-white rounded-xl border border-gray-100 p-5">
                    <p class="text-xs text-gray-500 uppercase font-medium">In Progress</p>
                    <p class="text-3xl font-bold text-yellow-600 mt-1">{{ $clients->where('completed_steps', '<', 4)->count() }}</p>
                </div>
            </div>

            {{-- Client table --}}
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                <table class="w-full text-sm">
                    <thead class="bg-gray-50 border-b border-gray-100">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Client</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Progress</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Joined</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50">
                        @forelse($clients as $client)
                            <tr>
                                <td class="px-6 py-4">
                                    <p class="font-medium text-gray-800">{{ $client->name }}</p>
                                    <p class="text-xs text-gray-400">{{ $client->email }}</p>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-2">
                                        <div class="w-24 bg-gray-200 rounded-full h-1.5">
                                            <div class="bg-green-500 h-1.5 rounded-full" style="width: {{ ($client->completed_steps / 4) * 100 }}%"></div>
                                        </div>
                                        <span class="text-xs text-gray-500">{{ $client->completed_steps }}/4</span>
                                        @if($client->completed_steps === 4)
                                            <span class="text-xs bg-green-100 text-green-700 px-2 py-0.5 rounded-full font-medium">Done</span>
                                        @endif
                                    </div>
                                </td>
                                <td class="px-6 py-4 text-gray-500">{{ $client->created_at->format('M j, Y') }}</td>
                                <td class="px-6 py-4">
                                    <div class="flex gap-3">
                                        <a href="{{ route('admin.clients.show', $client) }}" class="text-sm text-blue-600 hover:underline">View</a>
                                        <form method="POST" action="{{ route('admin.clients.impersonate', $client) }}">
                                            @csrf
                                            <button class="text-sm text-orange-600 hover:underline">Impersonate</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-6 py-10 text-center text-gray-400 text-sm">No ISV clients yet.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
                @if($clients->hasPages())
                    <div class="px-6 py-4 border-t border-gray-50">{{ $clients->links() }}</div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
