<x-app-layout>
    <div class="py-12 bg-black min-h-screen text-white flex justify-center items-center">
        <div class="w-full sm:max-w-md p-8 bg-stone-900 rounded-3xl shadow-2xl">
            <h2 class="text-xl font-extrabold text-amber-400 mb-6 text-center uppercase tracking-widest">Edit Review</h2>

            <form action="{{ route('admin.reviews.update', $review->id) }}" method="POST" class="space-y-4">
                @csrf
                @method('PUT')

                <div>
                    <label class="block text-stone-300 text-sm font-bold">Guest / User</label>
                    <select name="user_id" required class="w-full mt-1 bg-stone-800 border-0 text-white rounded-xl p-3 focus:ring-1 focus:ring-amber-400">
                        @foreach($users as $user)
                            <option value="{{ $user->id }}" {{ $review->user_id == $user->id ? 'selected' : '' }}>
                                {{ $user->name }} ({{ $user->email }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-stone-300 text-sm font-bold">Rating (1-5)</label>
                    <input type="number" name="rating" min="1" max="5" value="{{ $review->rating }}" required class="w-full mt-1 bg-stone-800 border-0 text-white rounded-xl p-3 focus:ring-1 focus:ring-amber-400">
                </div>

                <div>
                    <label class="block text-stone-300 text-sm font-bold">Comment</label>
                    <textarea name="comment" rows="4" required class="w-full mt-1 bg-stone-800 border-0 text-white rounded-xl p-3 focus:ring-1 focus:ring-amber-400">{{ $review->comment }}</textarea>
                </div>

                <div>
                    <label class="block text-stone-300 text-sm font-bold">Status</label>
                    <select name="is_approved" class="w-full mt-1 bg-stone-800 border-0 text-white rounded-xl p-3 focus:ring-1 focus:ring-amber-400">
                        <option value="1" {{ $review->is_approved ? 'selected' : '' }}>Approved</option>
                        <option value="0" {{ !$review->is_approved ? 'selected' : '' }}>Pending</option>
                    </select>
                </div>

                <button type="submit" class="w-full bg-amber-400 hover:bg-amber-300 text-black font-extrabold py-3.5 rounded-xl transition shadow-lg">Update Review</button>
            </form>
        </div>
    </div>
</x-app-layout>