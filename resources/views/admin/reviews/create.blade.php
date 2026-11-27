<x-app-layout>
    <div class="py-12 bg-black min-h-screen text-white flex justify-center items-center">
        <div class="w-full sm:max-w-md p-8 bg-stone-900 rounded-3xl shadow-2xl">
            <h2 class="text-xl font-extrabold text-amber-400 mb-6 text-center uppercase tracking-widest">Add Review as Admin</h2>

            <form action="{{ route('admin.reviews.store') }}" method="POST" class="space-y-4">
                @csrf

                <div>
                    <label class="block text-stone-300 text-sm font-bold">Select Guest / User</label>
                    <select name="user_id" required class="w-full mt-1 bg-stone-800 border-0 text-white rounded-xl p-3 focus:ring-1 focus:ring-amber-400">
                        <option value="">-- Choose User --</option>
                        @foreach($users as $user)
                            <option value="{{ $user->id }}">{{ $user->name }} ({{ $user->email }})</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-stone-300 text-sm font-bold">Rating (1-5)</label>
                    <input type="number" name="rating" min="1" max="5" value="5" required class="w-full mt-1 bg-stone-800 border-0 text-white rounded-xl p-3 focus:ring-1 focus:ring-amber-400">
                </div>

                <div>
                    <label class="block text-stone-300 text-sm font-bold">Comment</label>
                    <textarea name="comment" rows="4" required placeholder="Write review comment..." class="w-full mt-1 bg-stone-800 border-0 text-white rounded-xl p-3 focus:ring-1 focus:ring-amber-400"></textarea>
                </div>

                <div>
                    <label class="block text-stone-300 text-sm font-bold">Status</label>
                    <select name="is_approved" class="w-full mt-1 bg-stone-800 border-0 text-white rounded-xl p-3 focus:ring-1 focus:ring-amber-400">
                        <option value="1">Approved (Show on site)</option>
                        <option value="0">Pending</option>
                    </select>
                </div>

                <button type="submit" class="w-full bg-amber-400 hover:bg-amber-300 text-black font-extrabold py-3.5 rounded-xl transition shadow-lg">Save Review</button>
            </form>
        </div>
    </div>
</x-app-layout>