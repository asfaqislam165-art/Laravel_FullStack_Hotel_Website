<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Suites & Rooms - Grand Luxe Hotel</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <!-- DaisyUI & FontAwesome -->
    <link href="https://cdn.jsdelivr.net/npm/daisyui@5" rel="stylesheet" type="text/css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <style>
        @keyframes heroFadeUp {
            from {
                opacity: 0;
                transform: translateY(22px);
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

        .room-card {
            opacity: 0;
            transform: translateY(28px);
            transition: opacity 0.7s cubic-bezier(0.22, 1, 0.36, 1),
                        transform 0.7s cubic-bezier(0.22, 1, 0.36, 1),
                        border-color 0.3s ease,
                        box-shadow 0.3s ease;
        }

        .room-card.is-visible {
            opacity: 1;
            transform: translateY(0);
        }

        .room-card.is-visible:hover {
            transform: translateY(-6px);
        }

        @media (prefers-reduced-motion: reduce) {
            .animate-hero-1,
            .animate-hero-2,
            .animate-hero-3,
            .animate-ambient,
            .reveal,
            .room-card {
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
        <div class="pointer-events-none absolute -top-24 left-1/2 -translate-x-1/2 w-[500px] h-[210px] bg-amber-400/10 blur-3xl rounded-full animate-ambient"></div>

        <div class="relative max-w-6xl mx-auto px-4 text-center">
            <span class="animate-hero-1 inline-block text-amber-400 font-semibold tracking-widest uppercase text-sm">
                Exquisite Accommodations
            </span>
            <h1 class="animate-hero-2 text-4xl md:text-5xl font-black mt-2 mb-3 tracking-tight text-white uppercase">
                Rooms & Suites
            </h1>
            <p class="animate-hero-3 text-stone-400 max-w-xl mx-auto text-sm md:text-base">
                Discover our world-class luxury suites, featuring sophisticated interiors, premium furnishings, and modern amenities.
            </p>
        </div>
    </section>

    <!-- Rooms List Section -->
    <main class="max-w-7xl mx-auto px-4 py-16">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            @foreach ($rooms as $index => $room)
                <div class="room-card bg-stone-900 rounded-3xl overflow-hidden border border-stone-800 shadow-2xl flex flex-col hover:border-amber-400/40 hover:shadow-amber-400/5 group"
                     style="transition-delay: {{ min(($index % 3) * 110, 330) }}ms;">
                    @if($room->image)
                        <div class="relative overflow-hidden h-60">
                            <img src="{{ asset('img/' . $room->image) }}"
                                 alt="{{ $room->room_type }}"
                                 class="w-full h-full object-cover transition-transform duration-700 ease-out group-hover:scale-105">
                        </div>
                    @endif
                    <div class="p-6 flex flex-col flex-grow space-y-3">
                        <h3 class="text-2xl font-bold text-white tracking-wide group-hover:text-amber-400 transition-colors duration-200">
                            {{ $room->room_type }}
                        </h3>
                        <p class="text-amber-400 font-extrabold text-lg">
                            ${{ $room->price_per_night }} <span class="text-xs font-normal text-stone-400 uppercase">/ Night</span>
                        </p>
                        <p class="text-stone-300 text-sm leading-relaxed flex-grow">
                            {{ $room->description }}
                        </p>
                        <div class="pt-4">
                            <a href="{{ route('booking') }}" class="block w-full text-center bg-amber-400 text-black font-extrabold py-3.5 rounded-xl hover:bg-amber-300 hover:-translate-y-0.5 active:translate-y-0 transition-all duration-200 shadow-lg hover:shadow-amber-400/20 uppercase tracking-wider text-sm">
                                Reserve Suite
                            </a>
                        </div>
                    </div>
                </div>
            @endforeach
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
            const animatedItems = document.querySelectorAll('.reveal, .room-card');

            if (prefersReducedMotion) {
                animatedItems.forEach(el => el.classList.add('is-visible'));
                return;
            }

            const observer = new IntersectionObserver((entries, obs) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('is-visible');
                        obs.unobserve(entry.target);
                    }
                });
            }, { threshold: 0.1, rootMargin: '0px 0px -30px 0px' });

            animatedItems.forEach(el => observer.observe(el));
        });
    </script>

</body>
</html>