<x-app-layout>
    <!-- Custom Page Header -->
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-extrabold text-2xl text-amber-400 tracking-wider uppercase">
                {{ __('Account Profile') }}
            </h2>
            <span class="text-xs text-stone-300 bg-stone-800 px-3 py-1 rounded-full border border-stone-700">
                Manage your account settings & security
            </span>
        </div>
    </x-slot>

    <!-- Global CSS override to force form texts and labels to white/stone-300 inside dark cards -->
    <style>
        .profile-card label { color: #d6d3d1 !important; } /* stone-300 */
        .profile-card input[type="text"],
        .profile-card input[type="email"],
        .profile-card input[type="password"] {
            background-color: #1c1917 !important; /* stone-900 */
            color: #ffffff !important;
            border-color: #292524 !important; /* stone-800 */
        }
        .profile-card input:focus {
            border-color: #fbbf24 !important; /* amber-400 */
            ring-color: #fbbf24 !important;
        }
        .profile-card p, .profile-card span, .profile-card div {
            color: #a8a29e; /* stone-400 */
        }
        .profile-card h2, .profile-card h3 {
            color: #ffffff !important;
        }
    </style>

    <!-- Main Container with Dark Luxury Theme -->
    <div class="py-12 bg-stone-950 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-8">
            
            <!-- Update Profile Information Section -->
            <div class="profile-card p-6 sm:p-10 bg-stone-900 shadow-2xl rounded-2xl border border-stone-800/80 transition hover:border-stone-700">
                <div class="max-w-xl">
                    <div class="mb-6 border-b border-stone-800 pb-4">
                        <h3 class="text-lg font-bold text-white flex items-center space-x-2">
                            <span class="w-2 h-2 rounded-full bg-amber-400"></span>
                            <span>Profile Information</span>
                        </h3>
                        <p class="text-sm text-stone-400 mt-1">Update your account's profile information and email address.</p>
                    </div>
                    @include('profile.partials.update-profile-information-form')
                </div>
            </div>

            <!-- Update Password Section -->
            <div class="profile-card p-6 sm:p-10 bg-stone-900 shadow-2xl rounded-2xl border border-stone-800/80 transition hover:border-stone-700">
                <div class="max-w-xl">
                    <div class="mb-6 border-b border-stone-800 pb-4">
                        <h3 class="text-lg font-bold text-white flex items-center space-x-2">
                            <span class="w-2 h-2 rounded-full bg-amber-400"></span>
                            <span>Update Password</span>
                        </h3>
                        <p class="text-sm text-stone-400 mt-1">Ensure your account is using a long, random password to stay secure.</p>
                    </div>
                    @include('profile.partials.update-password-form')
                </div>
            </div>

            <!-- Delete User Section -->
            <div class="profile-card p-6 sm:p-10 bg-stone-900 shadow-2xl rounded-2xl border border-red-900/30 transition hover:border-red-900/50">
                <div class="max-w-xl">
                    <div class="mb-6 border-b border-stone-800 pb-4">
                        <h3 class="text-lg font-bold text-red-400 flex items-center space-x-2">
                            <span class="w-2 h-2 rounded-full bg-red-500"></span>
                            <span>Delete Account</span>
                        </h3>
                        <p class="text-sm text-stone-400 mt-1">Once your account is deleted, all of its resources and data will be permanently deleted.</p>
                    </div>
                    @include('profile.partials.delete-user-form')
                </div>
            </div>

        </div>
    </div>
</x-app-layout>