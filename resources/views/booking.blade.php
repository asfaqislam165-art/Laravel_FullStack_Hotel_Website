<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Book Your Stay - Grand Luxe Hotel</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <!-- DaisyUI & FontAwesome -->
    <link href="https://cdn.jsdelivr.net/npm/daisyui@5" rel="stylesheet" type="text/css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <style>
        @keyframes heroFadeUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes pulseAmbient {
            0%, 100% {
                opacity: 0.45;
                transform: scale(1);
            }
            50% {
                opacity: 0.85;
                transform: scale(1.08);
            }
        }

        @keyframes bannerPop {
            from {
                opacity: 0;
                transform: translateY(-8px) scale(0.98);
            }
            to {
                opacity: 1;
                transform: translateY(0) scale(1);
            }
        }

        .animate-hero-1 {
            animation: heroFadeUp 0.65s cubic-bezier(0.22, 1, 0.36, 1) forwards;
        }
        .animate-hero-2 {
            opacity: 0;
            animation: heroFadeUp 0.75s cubic-bezier(0.22, 1, 0.36, 1) 0.12s forwards;
        }
        .animate-hero-3 {
            opacity: 0;
            animation: heroFadeUp 0.75s cubic-bezier(0.22, 1, 0.36, 1) 0.24s forwards;
        }

        .animate-ambient {
            animation: pulseAmbient 5s ease-in-out infinite;
        }

        .animate-status {
            animation: bannerPop 0.45s cubic-bezier(0.22, 1, 0.36, 1) forwards;
        }

        .reveal {
            opacity: 0;
            transform: translateY(26px);
            transition: opacity 0.75s cubic-bezier(0.22, 1, 0.36, 1),
                        transform 0.75s cubic-bezier(0.22, 1, 0.36, 1);
        }

        .reveal.is-visible {
            opacity: 1;
            transform: translateY(0);
        }

        .field-group {
            transition: transform 0.25s cubic-bezier(0.22, 1, 0.36, 1);
        }

        .field-group:focus-within {
            transform: translateY(-1px);
        }

        @media (prefers-reduced-motion: reduce) {
            .animate-hero-1,
            .animate-hero-2,
            .animate-hero-3,
            .animate-ambient,
            .animate-status,
            .reveal,
            .field-group {
                animation: none !important;
                transition: none !important;
                opacity: 1 !important;
                transform: none !important;
            }
        }
    </style>
</head>
<body class="bg-black text-white font-sans antialiased selection:bg-amber-400 selection:text-black overflow-x-hidden">

    <!-- Navigation Header -->
    <header class="sticky top-0 z-50 bg-black/80 backdrop-blur-md border-b border-stone-800 transition-colors duration-300">
        @include('layouts.navigation')
    </header>

    <!-- Header Banner Section -->
    <section class="relative bg-gradient-to-b from-stone-900 to-black py-16 border-b border-stone-800/50 overflow-hidden">
        <div class="pointer-events-none absolute -top-24 left-1/2 -translate-x-1/2 w-[480px] h-[200px] bg-amber-400/10 blur-3xl rounded-full animate-ambient"></div>

        <div class="relative max-w-6xl mx-auto px-4 text-center">
            <span class="animate-hero-1 inline-block text-amber-400 font-semibold tracking-widest uppercase text-sm">
                Reservations
            </span>
            <h1 class="animate-hero-2 text-4xl md:text-5xl font-black mt-2 mb-3 tracking-tight text-white uppercase">
                Book Your Stay
            </h1>
            <p class="animate-hero-3 text-stone-400 max-w-xl mx-auto text-sm md:text-base">
                Reserve your luxury suite with ease and enjoy world-class hospitality tailored to your experience.
            </p>
        </div>
    </section>

    <!-- Booking Form Section -->
    <main class="max-w-4xl mx-auto px-4 py-16">
        <div class="reveal bg-stone-900 p-8 md:p-12 rounded-3xl border border-stone-800 hover:border-amber-400/25 transition-colors duration-500 shadow-2xl relative overflow-hidden">
            <!-- Glow Accent -->
            <div class="animate-ambient absolute -top-24 -left-24 w-56 h-56 bg-amber-500/15 rounded-full blur-3xl pointer-events-none"></div>

            <div class="relative text-center mb-8">
                <h2 class="text-2xl md:text-3xl font-extrabold text-amber-400 uppercase tracking-wide">
                    Suite Reservation Request
                </h2>
                <p class="text-stone-400 text-sm mt-1">Please fill in the details below to complete your booking.</p>
            </div>

            @if(session('status'))
                <div class="animate-status relative mb-8 p-4 bg-amber-400/10 border border-amber-400/30 text-amber-400 rounded-2xl text-center font-bold text-sm flex items-center justify-center gap-2">
                    <i class="fa-solid fa-circle-check"></i> {{ session('status') }}
                </div>
            @endif

            <form action="{{ route('booking.store') }}" method="POST" class="relative space-y-6">
                @csrf
                
                <!-- Room Selection -->
                <div class="field-group">
                    <label class="block text-xs uppercase font-bold tracking-wider text-amber-400 mb-2">Select Accommodations</label>
                    <div class="relative">
                        <select id="roomSelect" name="room_id" required class="w-full bg-black/60 border border-stone-800 focus:border-amber-400 focus:ring-2 focus:ring-amber-400/20 text-white rounded-xl p-3.5 outline-none transition-all duration-200 appearance-none cursor-pointer">
                            @foreach($rooms as $r)
                                <option value="{{ $r->id }}" data-price="{{ $r->price_per_night }}" class="bg-stone-900 text-white">
                                    {{ $r->room_type }} (No. {{ $r->room_number }}) - ${{ $r->price_per_night }}/night
                                </option>
                            @endforeach
                        </select>
                        <i class="fa-solid fa-chevron-down absolute right-4 top-1/2 -translate-y-1/2 text-stone-500 pointer-events-none text-xs transition-transform duration-200"></i>
                    </div>
                </div>

                <!-- Guest Info -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="field-group">
                        <label class="block text-xs uppercase font-bold tracking-wider text-stone-300 mb-2">Full Name</label>
                        <input type="text" name="guest_name" required value="{{ Auth::check() ? Auth::user()->name : '' }}" placeholder="John Doe" class="w-full bg-black/60 border border-stone-800 focus:border-amber-400 focus:ring-2 focus:ring-amber-400/20 text-white rounded-xl p-3.5 outline-none transition-all duration-200 placeholder-stone-600">
                    </div>
                    <div class="field-group">
                        <label class="block text-xs uppercase font-bold tracking-wider text-stone-300 mb-2">Email Address</label>
                        <input type="email" name="email" required value="{{ Auth::check() ? Auth::user()->email : '' }}" placeholder="john@example.com" class="w-full bg-black/60 border border-stone-800 focus:border-amber-400 focus:ring-2 focus:ring-amber-400/20 text-white rounded-xl p-3.5 outline-none transition-all duration-200 placeholder-stone-600">
                    </div>
                </div>

                <!-- Dates & Phone -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div class="field-group">
                        <label class="block text-xs uppercase font-bold tracking-wider text-stone-300 mb-2">Phone Number</label>
                        <input type="text" name="phone" required placeholder="+1 (555) 000-0000" class="w-full bg-black/60 border border-stone-800 focus:border-amber-400 focus:ring-2 focus:ring-amber-400/20 text-white rounded-xl p-3.5 outline-none transition-all duration-200 placeholder-stone-600">
                    </div>
                    <div class="field-group">
                        <label class="block text-xs uppercase font-bold tracking-wider text-stone-300 mb-2">Check In</label>
                        <input id="checkIn" type="date" name="check_in" required class="w-full bg-black/60 border border-stone-800 focus:border-amber-400 focus:ring-2 focus:ring-amber-400/20 text-white rounded-xl p-3.5 outline-none transition-all duration-200 [color-scheme:dark]">
                    </div>
                    <div class="field-group">
                        <label class="block text-xs uppercase font-bold tracking-wider text-stone-300 mb-2">Check Out</label>
                        <input id="checkOut" type="date" name="check_out" required class="w-full bg-black/60 border border-stone-800 focus:border-amber-400 focus:ring-2 focus:ring-amber-400/20 text-white rounded-xl p-3.5 outline-none transition-all duration-200 [color-scheme:dark]">
                    </div>
                </div>

                <!-- Guests Count -->
                <div class="field-group">
                    <label class="block text-xs uppercase font-bold tracking-wider text-stone-300 mb-2">Total Guests</label>
                    <input type="number" min="1" name="guests_count" value="1" required class="w-full bg-black/60 border border-stone-800 focus:border-amber-400 focus:ring-2 focus:ring-amber-400/20 text-white rounded-xl p-3.5 outline-none transition-all duration-200">
                </div>

                <!-- Special Requests -->
                <div class="field-group">
                    <label class="block text-xs uppercase font-bold tracking-wider text-stone-300 mb-2">Special Requests</label>
                    <textarea name="special_requests" rows="3" placeholder="Airport pickup, high floor, dietary preferences..." class="w-full bg-black/60 border border-stone-800 focus:border-amber-400 focus:ring-2 focus:ring-amber-400/20 text-white rounded-xl p-3.5 outline-none transition-all duration-200 placeholder-stone-600 resize-none"></textarea>
                </div>

                <!-- Live Stay Estimate Bar (appears smoothly when valid dates are chosen) -->
                <div id="stayEstimate" class="hidden items-center justify-between bg-black/50 border border-amber-400/20 rounded-2xl px-5 py-3.5 text-sm transition-all duration-300">
                    <span class="text-stone-300">
                        <i class="fa-regular fa-moon text-amber-400 mr-1.5"></i>
                        Estimated Stay: <strong id="nightsCount" class="text-white">0</strong> night(s)
                    </span>
                    <span class="text-amber-400 font-extrabold text-base">
                        Approx. Total: $<span id="estimatedTotal">0</span>
                    </span>
                </div>

                <!-- Submit Button -->
                <button type="submit" class="w-full bg-amber-400 text-black font-extrabold py-4 rounded-xl hover:bg-amber-300 hover:-translate-y-0.5 active:translate-y-0 transition-all duration-200 shadow-lg hover:shadow-amber-400/25 uppercase tracking-wider text-sm flex items-center justify-center gap-2 cursor-pointer group">
                    <i class="fa-solid fa-calendar-check transition-transform duration-200 group-hover:scale-110"></i>
                    Confirm Reservation
                </button>
            </form>
        </div>
    </main>

    <!-- Footer Section -->
    <footer class="reveal footer sm:footer-horizontal bg-stone-900 text-white p-10 border-t border-stone-800">
        <nav class="space-y-2">
            <h6 class="footer-title text-amber-400 uppercase font-bold tracking-wider">Social Media</h6>
            <a href="#" class="link link-hover flex items-center gap-2 transition-transform duration-200 hover:translate-x-1"><i class="fa-brands fa-facebook-f text-amber-400"></i> Facebook</a>
            <a href="#" class="link link-hover flex items-center gap-2 transition-transform duration-200 hover:translate-x-1"><i class="fa-brands fa-youtube text-amber-400"></i> Youtube</a>
            <a href="#" class="link link-hover flex items-center gap-2 transition-transform duration-200 hover:translate-x-1"><i class="fa-brands fa-whatsapp text-amber-400"></i> Whatsapp</a>
            <a href="#" class="link link-hover flex items-center gap-2 transition-transform duration-200 hover:translate-x-1"><i class="fa-regular fa-envelope text-amber-400"></i> Email</a>
        </nav>
        <nav class="space-y-2">
            <h6 class="footer-title text-amber-400 uppercase font-bold tracking-wider">Quick Links</h6>
            <a href="/about" class="link link-hover transition-transform duration-200 hover:translate-x-1">About us</a>
            <a href="/facilities" class="link link-hover transition-transform duration-200 hover:translate-x-1">Facilities</a>
            <a href="/rooms" class="link link-hover transition-transform duration-200 hover:translate-x-1">Rooms</a>
            <a href="/booking" class="link link-hover transition-transform duration-200 hover:translate-x-1">Booking</a>
        </nav>
        <nav class="space-y-2">
            <h6 class="footer-title text-amber-400 uppercase font-bold tracking-wider">Legal</h6>
            <a href="#" class="link link-hover transition-transform duration-200 hover:translate-x-1">Terms of use</a>
            <a href="#" class="link link-hover transition-transform duration-200 hover:translate-x-1">Privacy policy</a>
            <a href="#" class="link link-hover transition-transform duration-200 hover:translate-x-1">Cookie policy</a>
        </nav>
    </footer>

    <!-- Copyright Footer -->
    <footer class="bg-black text-stone-500 footer footer-center p-4 border-t border-stone-900 text-xs">
        <aside>
            <p>Copyright © {{ date('Y') }} Mahin IT & Limited - All rights reserved.</p>
        </aside>
    </footer>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

            // Scroll reveal
            const revealElements = document.querySelectorAll('.reveal');
            if (prefersReducedMotion) {
                revealElements.forEach(el => el.classList.add('is-visible'));
            } else {
                const observer = new IntersectionObserver((entries, obs) => {
                    entries.forEach(entry => {
                        if (entry.isIntersecting) {
                            entry.target.classList.add('is-visible');
                            obs.unobserve(entry.target);
                        }
                    });
                }, { threshold: 0.1, rootMargin: '0px 0px -30px 0px' });

                revealElements.forEach(el => observer.observe(el));
            }

            // Live night & price estimate animation
            const roomSelect = document.getElementById('roomSelect');
            const checkIn = document.getElementById('checkIn');
            const checkOut = document.getElementById('checkOut');
            const estimateBox = document.getElementById('stayEstimate');
            const nightsCount = document.getElementById('nightsCount');
            const estimatedTotal = document.getElementById('estimatedTotal');

            function updateEstimate() {
                if (!checkIn.value || !checkOut.value) {
                    estimateBox.classList.add('hidden');
                    estimateBox.classList.remove('flex');
                    return;
                }

                const start = new Date(checkIn.value + 'T00:00:00');
                const end = new Date(checkOut.value + 'T00:00:00');
                const diffTime = end - start;
                const nights = Math.ceil(diffTime / (1000 * 60 * 60 * 24));

                const selectedOption = roomSelect.options[roomSelect.selectedIndex];
                const pricePerNight = parseFloat(selectedOption?.getAttribute('data-price') || 0);

                if (nights > 0 && pricePerNight > 0) {
                    nightsCount.textContent = nights;
                    estimatedTotal.textContent = (nights * pricePerNight).toLocaleString();
                    estimateBox.classList.remove('hidden');
                    estimateBox.classList.add('flex');
                } else {
                    estimateBox.classList.add('hidden');
                    estimateBox.classList.remove('flex');
                }
            }

            roomSelect?.addEventListener('change', updateEstimate);
            checkIn?.addEventListener('change', () => {
                if (checkIn.value && (!checkOut.value || checkOut.value <= checkIn.value)) {
                    const nextDay = new Date(checkIn.value + 'T00:00:00');
                    nextDay.setDate(nextDay.getDate() + 1);
                    checkOut.min = nextDay.toISOString().split('T')[0];
                }
                updateEstimate();
            });
            checkOut?.addEventListener('change', updateEstimate);
        });
    </script>
</body>
</html>