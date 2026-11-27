<x-app-layout>
    <div class="py-12 bg-black min-h-screen text-white">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="flex justify-between items-center mb-6">
                <h2 class="text-2xl font-extrabold text-amber-400 tracking-wider">Manage Guest Reviews</h2>
                <a href="{{ route('admin.reviews.create') }}" class="bg-amber-400 hover:bg-amber-300 text-black font-extrabold px-5 py-2.5 rounded-xl transition shadow-lg text-sm">
                    + Add New Review
                </a>
            </div>

            @if(session('success'))
                <div class="mb-4 p-4 bg-stone-900 border-l-4 border-amber-400 text-amber-300 rounded-xl text-sm">
                    {{ session('success') }}
                </div>
            @endif

            <div class="bg-stone-900 overflow-hidden shadow-2xl rounded-3xl p-6">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="border-b border-stone-800 text-stone-400 text-sm">
                            <th class="p-3">Guest</th>
                            <th class="p-3">Rating</th>
                            <th class="p-3">Comment</th>
                            <th class="p-3">Status</th>
                            <th class="p-3 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-stone-800 text-sm">
                        @forelse($reviews as $review)
                            <tr>
                                <td class="p-3 font-bold text-white">{{ $review->user->name ?? 'Guest' }}</td>
                                <td class="p-3 text-amber-400 font-bold">⭐ {{ $review->rating }}/5</td>
                                <td class="p-3 text-stone-300 max-w-xs truncate">{{ $review->comment }}</td>
                                <td class="p-3">
                                    <span class="px-2.5 py-1 text-xs rounded-full {{ $review->is_approved ? 'bg-green-900 text-green-300' : 'bg-yellow-900 text-yellow-300' }}">
                                        {{ $review->is_approved ? 'Approved' : 'Pending' }}
                                    </span>
                                </td>
                                <td class="p-3 text-right space-x-2">
                                    <a href="{{ route('admin.reviews.edit', $review->id) }}" class="text-amber-400 hover:underline">Edit</a>
                                    <form action="{{ route('admin.reviews.destroy', $review->id) }}" method="POST" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-400 hover:underline" onclick="return confirm('Are you sure?')">Delete</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="p-4 text-center text-stone-500">No reviews found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
                <div class="mt-4">
                    {{ $reviews->links() }}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>