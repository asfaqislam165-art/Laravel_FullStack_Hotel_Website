<x-app-layout>
    @php
        // সরাসরি ডাটাবেজ থেকে পেন্ডিং রিজার্ভেশন কাউন্ট করা হচ্ছে (যদি আপনার স্ট্যাটাস কলাম 'pending' বা 'status' না থাকে, তবে আপনার টেবিল অনুযায়ী কুয়েরি অ্যাডজাস্ট করে নেবেন)
        $pendingBookingCount = \App\Models\Booking::where('status', 'pending')->count();
    @endphp

    <!-- Hidden Checkbox for Sidebar Toggle (Mobile) -->
    <input type="checkbox" id="sidebar-toggle" class="peer sr-only" />

    <!-- Backdrop for Mobile Sidebar -->
    <label
        for="sidebar-toggle"
        aria-hidden="true"
        class="fixed inset-0 z-30 hidden bg-black/70 peer-checked:block lg:hidden backdrop-blur-sm"
    ></label>

    <div class="min-h-screen bg-black text-white flex flex-col lg:flex-row overflow-x-hidden">
        
        <!-- Admin Sidebar -->
        <div
            id="dashboard-sidebar"
            class="fixed inset-y-0 start-0 z-40 flex w-64 -translate-x-full flex-col justify-between overflow-y-auto border-e border-stone-800 bg-stone-950 transition-transform duration-300 peer-checked:translate-x-0 lg:static lg:shrink-0 lg:translate-x-0 max-lg:rtl:translate-x-full"
        >
            <div class="p-6">
                <!-- Brand / Logo -->
                <a href="{{ route('admin.dashboard') }}" class="block text-2xl font-extrabold tracking-widest text-amber-400 uppercase">
                    Grand Luxe
                </a>
                <p class="text-xs text-stone-500 mt-1 uppercase tracking-wider">Admin Control Panel</p>

                <!-- Navigation Links -->
                <nav aria-label="Dashboard" class="mt-8">
                    <ul class="space-y-1.5">
                        <li>
                            <a
                                href="{{ route('admin.dashboard') }}"
                                class="flex items-center gap-3 rounded-xl bg-amber-400/10 px-4 py-3 text-sm font-bold text-amber-400"
                            >
                                <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"/></svg>
                                Overview
                            </a>
                        </li>

                        <li>
                            <a
                                href="{{ route('admin.rooms.index') }}"
                                class="flex items-center gap-3 rounded-xl px-4 py-3 text-sm font-medium text-stone-400 transition-colors hover:bg-stone-900 hover:text-white"
                            >
                                <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                                Rooms & Suites
                            </a>
                        </li>

                        <li>
                            <a
                                href="{{ route('admin.facilities.index') }}"
                                class="flex items-center gap-3 rounded-xl px-4 py-3 text-sm font-medium text-stone-400 transition-colors hover:bg-stone-900 hover:text-white"
                            >
                                <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                                Facilities
                            </a>
                        </li>

                        <li>
                            <a
                                href="{{ route('admin.bookings.index') }}"
                                class="flex items-center justify-between rounded-xl px-4 py-3 text-sm font-medium text-stone-400 transition-colors hover:bg-stone-900 hover:text-white"
                            >
                                <span class="flex items-center gap-3">
                                    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                    Reservations
                                </span>
                                @if ($pendingBookingCount > 0)
                                    <span class="rounded-full bg-amber-400/20 border border-amber-400/30 px-2 py-0.5 text-xs font-bold text-amber-400">
                                        {{ $pendingBookingCount }}
                                    </span>
                                @endif
                            </a>
                        </li>

                        <li>
                            <a
                                href="{{ route('admin.reviews.index') }}"
                                class="flex items-center gap-3 rounded-xl px-4 py-3 text-sm font-medium text-stone-400 transition-colors hover:bg-stone-900 hover:text-white"
                            >
                                <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"/></svg>
                                Guest Reviews
                            </a>
                        </li>
                    </ul>
                </nav>
            </div>

            <!-- Admin Profile Foot -->
            <div class="sticky inset-x-0 bottom-0 border-t border-stone-800 p-4 bg-stone-950">
                <div class="flex items-center gap-3">
                    <div class="size-10 rounded-full bg-amber-400 text-black font-extrabold flex items-center justify-center shrink-0">
                        {{ substr(Auth::user()->name, 0, 1) }}
                    </div>
                    <div class="overflow-hidden">
                        <p class="text-xs font-bold text-white truncate">{{ Auth::user()->name }}</p>
                        <p class="text-[11px] text-amber-400 truncate">System Administrator</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Main Content Area -->
        <div class="flex flex-1 flex-col min-w-0 overflow-y-auto">
            <header class="flex items-center justify-between border-b border-stone-800 bg-stone-950/80 backdrop-blur px-4 sm:px-6 py-4 sticky top-0 z-20">
                <div class="flex items-center gap-3 sm:gap-4">
                    <label
                        for="sidebar-toggle"
                        id="sidebar-toggle-label"
                        aria-expanded="false"
                        aria-controls="dashboard-sidebar"
                        class="cursor-pointer rounded-xl p-2.5 text-stone-300 transition-colors peer-focus-visible:ring-2 peer-focus-visible:ring-amber-400 hover:bg-stone-900 lg:hidden bg-stone-900 shrink-0"
                    >
                        <span class="sr-only">Toggle menu</span>

                        <svg
                            aria-hidden="true"
                            xmlns="http://www.w3.org/2000/svg"
                            class="size-5"
                            fill="none"
                            viewBox="0 0 24 24"
                            stroke="currentColor"
                            stroke-width="2"
                        >
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
                        </svg>
                    </label>

                    <h1 class="text-base sm:text-lg font-bold text-white truncate">Overview & Analytics</h1>
                </div>

                <div class="flex items-center gap-3 shrink-0">
                    <span class="text-xs font-bold text-amber-400 bg-amber-400/10 border border-amber-400/20 px-3 py-1.5 rounded-xl">
                        Guests: {{ $userCount }}
                    </span>
                </div>
            </header>

            <main class="flex-1 space-y-6 p-4 sm:p-6 lg:p-8">

                <!-- Pending Bookings Notification Banner -->
                @if ($pendingBookingCount > 0)
                    <div role="status" class="flex items-center justify-between gap-4 rounded-2xl border border-amber-400/30 bg-amber-400/10 p-4 sm:p-5 text-sm font-medium text-amber-300 shadow-xl">
                        <div class="flex items-center gap-3">
                            <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-amber-400 text-black font-extrabold" aria-hidden="true">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/></svg>
                            </span>
                            <span>
                                You have <strong class="text-amber-400">{{ $pendingBookingCount }}</strong> new reservation request{{ $pendingBookingCount === 1 ? '' : 's' }} awaiting your review.
                            </span>
                        </div>
                        <a
                            href="{{ route('admin.bookings.index') }}"
                            class="shrink-0 rounded-xl bg-amber-400 px-4 py-2 text-xs font-bold text-stone-950 transition hover:bg-amber-300 shadow-sm"
                        >
                            View Reservations →
                        </a>
                    </div>
                @endif

                <!-- Real Database Metric Summary Cards -->
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                    <div class="rounded-2xl border border-stone-800 bg-stone-900 p-5 sm:p-6 shadow-xl">
                        <p class="text-xs font-bold uppercase tracking-wider text-stone-400">Total Rooms</p>
                        <p class="text-2xl sm:text-3xl font-extrabold text-white mt-2">{{ $roomCount }}</p>
                    </div>
                    <div class="rounded-2xl border border-stone-800 bg-stone-900 p-5 sm:p-6 shadow-xl">
                        <p class="text-xs font-bold uppercase tracking-wider text-stone-400">Total Facilities</p>
                        <p class="text-2xl sm:text-3xl font-extrabold text-white mt-2">{{ $facilityCount }}</p>
                    </div>
                    <div class="rounded-2xl border border-stone-800 bg-stone-900 p-5 sm:p-6 shadow-xl">
                        <p class="text-xs font-bold uppercase tracking-wider text-stone-400">Reservations</p>
                        <p class="text-2xl sm:text-3xl font-extrabold text-amber-400 mt-2">{{ $bookingCount }}</p>
                    </div>
                    <div class="rounded-2xl border border-stone-800 bg-stone-900 p-5 sm:p-6 shadow-xl">
                        <p class="text-xs font-bold uppercase tracking-wider text-stone-400">Registered Users</p>
                        <p class="text-2xl sm:text-3xl font-extrabold text-white mt-2">{{ $userCount }}</p>
                    </div>
                </div>

                <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">
                    <!-- Chart Card -->
                    <div class="rounded-2xl border border-stone-800 bg-stone-900 p-5 sm:p-6 lg:col-span-2 shadow-xl">
                        <h2 class="text-sm font-medium text-white uppercase tracking-wider">New Reservations Overview</h2>

                        <div class="mt-4 h-64 sm:h-72 w-full">
                            <canvas
                                id="new-customers-bar-chart"
                                role="img"
                                aria-label="Bar chart showing monthly hotel bookings"
                            ></canvas>
                        </div>
                    </div>

                    <!-- Occupancy Breakdown -->
                    <div class="rounded-2xl border border-stone-800 bg-stone-900 p-5 sm:p-6 shadow-xl flex flex-col justify-between">
                        <div>
                            <h2 class="text-sm font-medium text-white uppercase tracking-wider">Suite Distribution</h2>

                            <ul class="mt-4 space-y-4">
                                <li>
                                    <div class="flex items-center justify-between text-sm">
                                        <span class="font-medium text-stone-200">Presidential Suites</span>
                                        <span class="text-stone-400 font-bold">45%</span>
                                    </div>

                                    <div class="mt-1.5 h-1.5 rounded-full bg-stone-800">
                                        <div class="h-1.5 rounded-full bg-amber-400" style="width: 45%"></div>
                                    </div>
                                </li>

                                <li>
                                    <div class="flex items-center justify-between text-sm">
                                        <span class="font-medium text-stone-200">Deluxe King</span>
                                        <span class="text-stone-400 font-bold">35%</span>
                                    </div>

                                    <div class="mt-1.5 h-1.5 rounded-full bg-stone-800">
                                        <div class="h-1.5 rounded-full bg-amber-400" style="width: 32%"></div>
                                    </div>
                                </li>

                                <li>
                                    <div class="flex items-center justify-between text-sm">
                                        <span class="font-medium text-stone-200">Executive Suites</span>
                                        <span class="text-stone-400 font-bold">20%</span>
                                    </div>

                                    <div class="mt-1.5 h-1.5 rounded-full bg-stone-800">
                                        <div class="h-1.5 rounded-full bg-amber-400" style="width: 20%"></div>
                                    </div>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>

                <!-- Real Database Registered Users Table -->
                <div class="rounded-2xl border border-stone-800 bg-stone-900 p-5 sm:p-6 shadow-xl">
                    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                        <h2 class="text-sm font-medium text-white uppercase tracking-wider">All Registered Users (Database)</h2>

                        <div class="flex flex-col gap-2 sm:flex-row sm:items-center">
                            <label for="customer-search-input" class="sr-only">Search users</label>

                            <div class="relative w-full sm:w-auto">
                                <input
                                    type="text"
                                    id="customer-search-input"
                                    placeholder="Search users..."
                                    class="w-full sm:w-64 rounded-xl bg-stone-800 border-0 py-2.5 px-4 text-sm text-white placeholder-stone-500 focus:ring-1 focus:ring-amber-400 shadow-inner"
                                />

                                <span class="pointer-events-none absolute inset-y-0 grid w-8 place-content-center text-stone-400 right-0">
                                    <svg aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-4">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z"/>
                                    </svg>
                                </span>
                            </div>
                        </div>
                    </div>

                    <div class="mt-4 overflow-x-auto -mx-5 sm:mx-0 px-5 sm:px-0">
                        <table class="min-w-full divide-y divide-stone-800 text-left">
                            <thead>
                                <tr class="text-stone-400 text-xs uppercase font-bold">
                                    <th class="px-3 py-3 whitespace-nowrap">User Name</th>
                                    <th class="px-3 py-3 whitespace-nowrap">Email Address</th>
                                    <th class="px-3 py-3 whitespace-nowrap">User Type</th>
                                    <th class="px-3 py-3 whitespace-nowrap">Joined Date</th>
                                </tr>
                            </thead>

                            <tbody class="divide-y divide-stone-800 text-sm">
                                @forelse($recentUsers as $guest)
                                    <tr data-customer-row class="text-stone-300 hover:bg-stone-800/40 transition">
                                        <td class="px-3 py-3 whitespace-nowrap font-bold text-white flex items-center gap-2">
                                            <div class="size-7 rounded-full bg-stone-800 border border-stone-700 text-amber-400 text-xs font-bold flex items-center justify-center shrink-0">
                                                {{ substr($guest->name, 0, 1) }}
                                            </div>
                                            <span class="truncate max-w-[150px] sm:max-w-none">{{ $guest->name }}</span>
                                        </td>
                                        <td class="px-3 py-3 whitespace-nowrap text-stone-400">{{ $guest->email }}</td>
                                        <td class="px-3 py-3 whitespace-nowrap">
                                            <span class="rounded-full px-2.5 py-0.5 text-xs font-bold {{ $guest->usertype == 'admin' ? 'bg-amber-400/10 text-amber-400 border border-amber-400/20' : 'bg-stone-800 text-stone-300' }}">
                                                {{ ucfirst($guest->usertype ?? 'user') }}
                                            </span>
                                        </td>
                                        <td class="px-3 py-3 whitespace-nowrap text-stone-500 text-xs">{{ $guest->created_at->format('d M, Y') }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="px-3 py-8 text-center text-stone-500 text-sm">No registered users found in the database.</td>
                                    </tr>
                                @endforelse

                                <tr id="customers-empty-row" class="hidden">
                                    <td class="px-3 py-6 text-center text-stone-500" colspan="4">
                                        No users match your search criteria.
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </main>
        </div>
    </div>

    <!-- Chart.js & Interactive Table Filter Script -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.5.1/dist/chart.umd.min.js"></script>
    <script>
        const newCustomersBarChartCanvas = document.getElementById('new-customers-bar-chart')

        new Chart(newCustomersBarChartCanvas, {
            type: 'bar',
            data: {
                labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'],
                datasets: [
                    {
                        label: 'Reservations',
                        data: @json($chartData),
                        backgroundColor: '#fbbf24',
                        hoverBackgroundColor: '#f59e0b',
                        borderRadius: 6,
                        maxBarThickness: 28,
                    },
                ],
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                interaction: {
                    mode: 'index',
                    intersect: false,
                },
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        callbacks: {
                            label: (tooltipItem) => `${tooltipItem.formattedValue} reservations`,
                        },
                        backgroundColor: '#1c1917',
                        titleColor: '#fbbf24',
                        bodyColor: '#e7e5e4',
                        borderColor: '#292524',
                        borderWidth: 1,
                    },
                },
                scales: {
                    x: {
                        grid: { display: false },
                        ticks: { color: '#78716c', font: { size: 11 } },
                    },
                    y: {
                        beginAtZero: true,
                        grid: { color: '#292524' },
                        ticks: { color: '#78716c', font: { size: 11 } },
                        precision: 0
                    },
                },
            },
        })

        const customerSearchInput = document.getElementById('customer-search-input')
        const customerRows = document.querySelectorAll('[data-customer-row]')
        const customersEmptyRow = document.getElementById('customers-empty-row')

        function refreshCustomerRows() {
            const searchTerm = customerSearchInput.value.trim().toLowerCase()
            let visibleRowCount = 0

            customerRows.forEach((customerRow) => {
                const matchesSearch = customerRow.textContent.toLowerCase().includes(searchTerm)
                customerRow.classList.toggle('hidden', !matchesSearch)

                if (matchesSearch) {
                    visibleRowCount += 1
                }
            })

            customersEmptyRow.classList.toggle('hidden', visibleRowCount > 0)
        }

        if (customerSearchInput) {
            customerSearchInput.addEventListener('input', refreshCustomerRows)
        }

        const sidebarToggleCheckbox = document.getElementById('sidebar-toggle')
        const sidebarToggleLabel = document.getElementById('sidebar-toggle-label')

        if (sidebarToggleCheckbox && sidebarToggleLabel) {
            sidebarToggleCheckbox.addEventListener('change', () => {
                sidebarToggleLabel.setAttribute('aria-expanded', String(sidebarToggleCheckbox.checked))
            })
        }
    </script>
</x-app-layout>