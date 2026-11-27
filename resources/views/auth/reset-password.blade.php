<x-guest-layout>
    <div class="w-full flex flex-col justify-center items-center bg-black text-white px-4 py-8">
        <div class="mb-6 text-center">
            <a href="/" class="text-4xl font-extrabold text-amber-400 uppercase tracking-widest">Grand Luxe Hotel</a>
            <p class="text-stone-400 text-sm mt-2">Choose a secure new password for your account</p>
        </div>

        <div class="w-full sm:max-w-md p-8 bg-stone-900 rounded-3xl border-0 shadow-2xl">
            <form method="POST" action="{{ route('password.store') }}" class="space-y-4">
                @csrf

                <!-- Password Reset Token -->
                <input type="hidden" name="token" value="{{ $request->route('token') }}">

                <div>
                    <label class="block text-stone-300 text-sm font-bold">Email Address</label>
                    <input id="email" class="w-full mt-1 bg-stone-800 border-0 ring-0 focus:ring-1 focus:ring-amber-400 text-white rounded-xl p-3" type="email" name="email" value="{{ old('email', $request->email) }}" required autofocus autocomplete="username" />
                    <x-input-error :messages="$errors->get('email')" class="mt-2 text-xs text-red-400" />
                </div>

                <div>
                    <label class="block text-stone-300 text-sm font-bold">New Password</label>
                    <input id="password" class="w-full mt-1 bg-stone-800 border-0 ring-0 focus:ring-1 focus:ring-amber-400 text-white rounded-xl p-3" type="password" name="password" required autocomplete="new-password" />
                    <x-input-error :messages="$errors->get('password')" class="mt-2 text-xs text-red-400" />
                </div>

                <div>
                    <label class="block text-stone-300 text-sm font-bold">Confirm Password</label>
                    <input id="password_confirmation" class="w-full mt-1 bg-stone-800 border-0 ring-0 focus:ring-1 focus:ring-amber-400 text-white rounded-xl p-3" type="password" name="password_confirmation" required autocomplete="new-password" />
                    <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2 text-xs text-red-400" />
                </div>

                <button type="submit" class="w-full bg-amber-400 hover:bg-amber-300 text-black font-extrabold py-3.5 rounded-xl transition shadow-lg">
                    Reset Password
                </button>
            </form>
        </div>
    </div>
</x-guest-layout>