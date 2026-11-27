<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Concierge - Grand Luxe Hotel</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link href="https://cdn.jsdelivr.net/npm/daisyui@5" rel="stylesheet" type="text/css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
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

        @keyframes floatSlow {
            0%, 100% {
                transform: translateY(0px);
            }
            50% {
                transform: translateY(-8px);
            }
        }

        @keyframes pulseGlow {
            0%, 100% {
                opacity: 0.18;
                transform: scale(1);
            }
            50% {
                opacity: 0.38;
                transform: scale(1.03);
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
        .animate-hero-4 {
            opacity: 0;
            animation: heroFadeUp 0.8s cubic-bezier(0.22, 1, 0.36, 1) 0.36s forwards;
        }

        .animate-float-slow {
            animation: floatSlow 6s ease-in-out infinite;
        }

        .animate-glow-pulse {
            animation: pulseGlow 4.5s ease-in-out infinite;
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

        @media (prefers-reduced-motion: reduce) {
            .animate-hero-1,
            .animate-hero-2,
            .animate-hero-3,
            .animate-hero-4,
            .animate-float-slow,
            .animate-glow-pulse,
            .reveal {
                animation: none !important;
                transition: none !important;
                opacity: 1 !important;
                transform: none !important;
            }
        }
    </style>
</head>
<body class="bg-black text-white font-sans antialiased selection:bg-amber-400 selection:text-black overflow-x-hidden">

    <!-- Navigation -->
    @include('layouts.navigation')

    <!-- Hero / Contact Concierge Section -->
    <div class="hero bg-stone-900 min-h-[70vh] py-16 px-4 relative overflow-hidden">
        <!-- Subtle ambient amber spotlight -->
        <div class="pointer-events-none absolute -top-24 left-1/2 -translate-x-1/2 w-[500px] h-[220px] bg-amber-400/10 blur-3xl rounded-full"></div>

        <div class="hero-content flex-col lg:flex-row gap-12 max-w-6xl mx-auto w-full relative">
            
            <!-- Image / Visual Side -->
            <div class="w-full lg:w-1/2 relative animate-hero-1">
                <div class="animate-float-slow relative">
                    <div class="animate-glow-pulse absolute -inset-1 rounded-3xl bg-gradient-to-r from-amber-500 to-amber-700 opacity-20 blur-xl"></div>
                    <div class="relative rounded-2xl overflow-hidden border border-stone-800 shadow-2xl group">
                        <img
                            alt="Grand Luxe Concierge"
                            src="https://images.unsplash.com/photo-1582719478250-c89cae4dc85b?q=80&w=1000&auto=format&fit=crop"
                            class="w-full h-[400px] object-cover transition-transform duration-700 ease-out group-hover:scale-105"
                        />
                    </div>
                </div>
            </div>

            <!-- Content Side -->
            <div class="w-full lg:w-1/2 space-y-6">
                <span class="animate-hero-2 inline-block text-amber-400 font-semibold tracking-widest uppercase text-sm">
                    24/7 Assistance
                </span>
                <h1 class="animate-hero-2 text-4xl lg:text-5xl font-black text-white tracking-tight">
                    Contact Concierge
                </h1>
                <p class="animate-hero-3 text-stone-300 leading-relaxed">
                    Have special requests, reservation inquiries, or need bespoke travel arrangements during your stay at Grand Luxe Hotel? Our dedicated concierge team is at your service around the clock.
                </p>

                <!-- Quick Contact Info Cards -->
                <div class="animate-hero-4 space-y-4 pt-2">
                    <a href="tel:+15552345678" class="flex items-center space-x-4 bg-black/40 p-4 rounded-xl border border-stone-800 hover:border-amber-400/40 hover:bg-black/60 hover:-translate-y-0.5 transition-all duration-300 group">
                        <div class="w-10 h-10 bg-amber-400/10 text-amber-400 rounded-lg flex items-center justify-center font-bold transition-transform duration-300 group-hover:scale-110 group-hover:bg-amber-400/20">
                            <i class="fa-solid fa-phone"></i>
                        </div>
                        <div>
                            <p class="text-xs text-stone-400 uppercase tracking-wider">Call Directly</p>
                            <p class="text-white font-semibold group-hover:text-amber-400 transition-colors">+1 (555) 234-5678</p>
                        </div>
                    </a>

                    <a href="mailto:concierge@grandluxehotel.com" class="flex items-center space-x-4 bg-black/40 p-4 rounded-xl border border-stone-800 hover:border-amber-400/40 hover:bg-black/60 hover:-translate-y-0.5 transition-all duration-300 group">
                        <div class="w-10 h-10 bg-amber-400/10 text-amber-400 rounded-lg flex items-center justify-center font-bold transition-transform duration-300 group-hover:scale-110 group-hover:bg-amber-400/20">
                            <i class="fa-regular fa-envelope"></i>
                        </div>
                        <div>
                            <p class="text-xs text-stone-400 uppercase tracking-wider">Email Us</p>
                            <p class="text-white font-semibold group-hover:text-amber-400 transition-colors">concierge@grandluxehotel.com</p>
                        </div>
                    </a>
                </div>
            </div>

        </div>
    </div>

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
            const revealElements = document.querySelectorAll('.reveal');

            if (prefersReducedMotion) {
                revealElements.forEach(el => el.classList.add('is-visible'));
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

            revealElements.forEach(el => observer.observe(el));
        });
    </script>

</body>
</html>