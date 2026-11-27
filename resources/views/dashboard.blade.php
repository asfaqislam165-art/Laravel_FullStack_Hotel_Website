<x-app-layout>
    <style>
        @keyframes dashFadeUp {
            from {
                opacity: 0;
                transform: translateY(18px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .animate-dash-title {
            animation: dashFadeUp 0.6s cubic-bezier(0.22, 1, 0.36, 1) forwards;
        }

        .reveal {
            opacity: 0;
            transform: translateY(24px);
            transition: opacity 0.75s cubic-bezier(0.22, 1, 0.36, 1),
                        transform 0.75s cubic-bezier(0.22, 1, 0.36, 1);
        }

        .reveal.is-visible {
            opacity: 1;
            transform: translateY(0);
        }

        .booking-row {
            opacity: 0;
            transform: translateY(12px);
            transition: opacity 0.5s cubic-bezier(0.22, 1, 0.36, 1),
                        transform 0.5s cubic-bezier(0.22, 1, 0.36, 1),
                        background-color 0.2s ease;
        }

        .booking-row.is-visible {
            opacity: 1;
            transform: translateY(0);
        }

        @media (prefers-reduced-motion: reduce) {
            .animate-dash-title,
            .reveal,
            .booking-row {
                animation: none !important;
                transition: none !important;
                opacity: 1 !important;
                transform: none !important;
            }
        }
    </style>

    <div class="bg-black text-white min-h-screen py-12 overflow-x-hidden">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <h2 class="animate-dash-title text-2xl md:text-3xl font-bold text-amber-400 mb-6 tracking-wide">
                My Reservation Dashboard
            </h2>
            
            <div class="reveal bg-stone-900 p-8 rounded-3xl border border-stone-800/80 hover:border-amber-400/20 transition-colors duration-300 shadow-2xl">
                <h3 class="text-lg font-bold mb-4 text-white">Your Booked Suites & History</h3>
                
                @if($userBookings->isEmpty())
                    <p class="text-stone-400 text-sm">
                        You haven't booked any suites yet.
                        <a href="{{ route('booking') }}" class="text-amber-400 underline font-bold hover:text-amber-300 transition-colors">
                            Book a suite now
                        </a>.
                    </p>
                @else
                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-sm text-white">
                            <thead class="bg-stone-800/90 text-stone-400 uppercase text-xs">
                                <tr>
                                    <th class="p-4 rounded-tl-xl">Suite / Room</th>
                                    <th class="p-4">Check-In</th>
                                    <th class="p-4">Check-Out</th>
                                    <th class="p-4 rounded-tr-xl">Status</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-stone-800">
                                @foreach($userBookings as $index => $item)
                                    <tr class="booking-row hover:bg-stone-800/40" style="transition-delay: {{ min($index * 70, 420) }}ms;">
                                        <td class="p-4 font-bold text-amber-400">
                                            {{ $item->room->room_type ?? 'N/A' }} (No. {{ $item->room->room_number ?? 'N/A' }})
                                        </td>
                                        <td class="p-4 text-stone-300">{{ $item->check_in }}</td>
                                        <td class="p-4 text-stone-300">{{ $item->check_out }}</td>
                                        <td class="p-4">
                                            <span class="inline-block px-3 py-1 text-xs font-bold rounded-full transition-transform duration-200 hover:scale-105
                                                @if($item->status == 'Approved' || $item->status == 'Confirmed')
                                                    bg-emerald-500/15 text-emerald-400 border border-emerald-500/30
                                                @elseif($item->status == 'Cancelled' || $item->status == 'Rejected')
                                                    bg-rose-500/15 text-rose-400 border border-rose-500/30
                                                @else
                                                    bg-amber-400/15 text-amber-400 border border-amber-400/30
                                                @endif">
                                                {{ $item->status }}
                                            </span>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
            const revealCards = document.querySelectorAll('.reveal');
            const rows = document.querySelectorAll('.booking-row');

            if (prefersReducedMotion) {
                revealCards.forEach(el => el.classList.add('is-visible'));
                rows.forEach(row => row.classList.add('is-visible'));
                return;
            }

            const cardObserver = new IntersectionObserver((entries, obs) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('is-visible');
                        rows.forEach(row => row.classList.add('is-visible'));
                        obs.unobserve(entry.target);
                    }
                });
            }, { threshold: 0.1, rootMargin: '0px 0px -20px 0px' });

            revealCards.forEach(card => cardObserver.observe(card));
        });
    </script>
</x-app-layout>