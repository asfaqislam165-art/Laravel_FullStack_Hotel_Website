<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us - Grand Luxe Hotel</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link href="https://cdn.jsdelivr.net/npm/daisyui@5" rel="stylesheet" type="text/css" />
    <style>
        /* Custom Luxury Keyframe Animations */
        @keyframes floatSlow {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-8px); }
        }

        @keyframes pulseGlow {
            0%, 100% { opacity: 0.25; transform: scale(1); }
            50% { opacity: 0.45; transform: scale(1.03); }
        }

        @keyframes heroFadeUp {
            from {
                opacity: 0;
                transform: translateY(24px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .animate-hero-1 {
            animation: heroFadeUp 0.7s cubic-bezier(0.22, 1, 0.36, 1) forwards;
        }
        .animate-hero-2 {
            opacity: 0;
            animation: heroFadeUp 0.8s cubic-bezier(0.22, 1, 0.36, 1) 0.15s forwards;
        }
        .animate-hero-3 {
            opacity: 0;
            animation: heroFadeUp 0.8s cubic-bezier(0.22, 1, 0.36, 1) 0.3s forwards;
        }

        .animate-float-slow {
            animation: floatSlow 6s ease-in-out infinite;
        }

        .animate-glow-pulse {
            animation: pulseGlow 4.5s ease-in-out infinite;
        }

        /* Scroll Reveal States */
        .reveal {
            opacity: 0;
            transform: translateY(28px);
            transition: opacity 0.75s cubic-bezier(0.22, 1, 0.36, 1),
                        transform 0.75s cubic-bezier(0.22, 1, 0.36, 1);
        }

        .reveal-left {
            opacity: 0;
            transform: translateX(-28px);
            transition: opacity 0.8s cubic-bezier(0.22, 1, 0.36, 1),
                        transform 0.8s cubic-bezier(0.22, 1, 0.36, 1);
        }

        .reveal-right {
            opacity: 0;
            transform: translateX(28px);
            transition: opacity 0.8s cubic-bezier(0.22, 1, 0.36, 1),
                        transform 0.8s cubic-bezier(0.22, 1, 0.36, 1);
        }

        .reveal.is-visible,
        .reveal-left.is-visible,
        .reveal-right.is-visible {
            opacity: 1;
            transform: translate(0, 0);
        }

        /* Respect reduced motion preferences */
        @media (prefers-reduced-motion: reduce) {
            .animate-hero-1,
            .animate-hero-2,
            .animate-hero-3,
            .animate-float-slow,
            .animate-glow-pulse,
            .reveal,
            .reveal-left,
            .reveal-right {
                animation: none !important;
                transition: none !important;
                opacity: 1 !important;
                transform: none !important;
            }
        }
    </style>
</head>
<body class="bg-black text-white font-sans antialiased selection:bg-amber-400 selection:text-black overflow-x-hidden">
    @include('layouts.navigation')

    <!-- Hero Header Banner -->
    <div class="relative bg-gradient-to-b from-stone-900 to-black py-20 border-b border-stone-800/50 overflow-hidden">
        <!-- Subtle ambient amber spotlight -->
        <div class="pointer-events-none absolute -top-24 left-1/2 -translate-x-1/2 w-[520px] h-[220px] bg-amber-400/10 blur-3xl rounded-full"></div>

        <div class="relative max-w-6xl mx-auto px-4 text-center">
            <span class="animate-hero-1 inline-block text-amber-400 font-semibold tracking-widest uppercase text-sm">
                Welcome to Excellence
            </span>
            <h1 class="animate-hero-2 text-4xl md:text-6xl font-black mt-3 mb-4 tracking-tight text-white">
                Redefining World-Class Luxury
            </h1>
            <p class="animate-hero-3 text-stone-400 max-w-2xl mx-auto text-base md:text-lg">
                Crafting extraordinary experiences, timeless elegance, and memories that last a lifetime.
            </p>
        </div>
    </div>

    <div class="max-w-6xl mx-auto px-4 py-16 space-y-20">
        
        <!-- Main Story Section -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-12 items-center">
            <div class="reveal-left space-y-6">
                <div class="inline-block bg-amber-400/10 border border-amber-400/20 rounded-full px-4 py-1 text-xs text-amber-400 font-semibold uppercase tracking-wider">
                    Our Heritage
                </div>
                <h2 class="text-3xl md:text-4xl font-extrabold text-white tracking-wide">
                    About <span class="text-amber-400">Grand Luxe Hotel</span>
                </h2>
                <p class="text-stone-300 leading-relaxed text-justify">
                    Grand Luxe Hotel is an epitome of sophistication, offering unparalleled hospitality, bespoke suites, and elite amenities designed for high-end travelers and corporate executives. Since our inception, we have strived to create a sanctuary where modern luxury seamlessly blends with timeless comfort.
                </p>
                <p class="text-stone-300 leading-relaxed text-justify">
                    From our world-class fine-dining options to our serene wellness spas, every single corner of Grand Luxe is carefully curated to deliver an unforgettable stay. Whether you are visiting for high-level business conferences or a quiet, romantic retreat, our dedicated team ensures your stay exceeds every expectation.
                </p>
                <div class="pt-2">
                    <a href="#services" class="btn btn-warning bg-amber-400 hover:bg-amber-500 border-none text-black font-bold uppercase tracking-wider px-6 transition-all duration-300 hover:-translate-y-0.5 hover:shadow-lg hover:shadow-amber-400/20">
                        Explore Our Services
                    </a>
                </div>
            </div>

            <!-- Image / Visual Banner -->
            <div class="reveal-right relative animate-float-slow">
                <div class="animate-glow-pulse absolute -inset-1 rounded-3xl bg-gradient-to-r from-amber-500 to-amber-700 opacity-30 blur-xl"></div>
                <div class="relative bg-stone-900 rounded-3xl p-4 border border-stone-800 shadow-2xl overflow-hidden group">
                    <img src="https://images.unsplash.com/photo-1566073771259-6a8506099945?q=80&w=1200&auto=format&fit=crop" 
                         alt="Grand Luxe Interior" 
                         class="rounded-2xl object-cover w-full h-[400px] transition-transform duration-700 ease-out group-hover:scale-105">
                </div>
            </div>
        </div>

        <!-- Key Metrics & Achievements (Stats Counter) -->
        <div class="reveal grid grid-cols-2 md:grid-cols-4 gap-6 bg-stone-900/60 p-8 rounded-3xl border border-stone-800 text-center">
            <div class="space-y-2 p-2 rounded-2xl transition-transform duration-300 hover:-translate-y-1">
                <h3 class="text-4xl font-black text-amber-400 counter" data-target="150" data-suffix="+">0+</h3>
                <p class="text-sm text-stone-400 uppercase tracking-widest">Luxury Suites</p>
            </div>
            <div class="space-y-2 p-2 rounded-2xl transition-transform duration-300 hover:-translate-y-1">
                <h3 class="text-4xl font-black text-amber-400">5 Stars</h3>
                <p class="text-sm text-stone-400 uppercase tracking-widest">Global Rating</p>
            </div>
            <div class="space-y-2 p-2 rounded-2xl transition-transform duration-300 hover:-translate-y-1">
                <h3 class="text-4xl font-black text-amber-400 counter" data-target="12" data-suffix="+">0+</h3>
                <p class="text-sm text-stone-400 uppercase tracking-widest">Awards Won</p>
            </div>
            <div class="space-y-2 p-2 rounded-2xl transition-transform duration-300 hover:-translate-y-1">
                <h3 class="text-4xl font-black text-amber-400 counter" data-target="98" data-suffix="%">0%</h3>
                <p class="text-sm text-stone-400 uppercase tracking-widest">Satisfied Guests</p>
            </div>
        </div>

        <!-- Mission & Vision Cards -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            <div class="reveal bg-stone-900 p-8 rounded-3xl border border-stone-800 hover:border-amber-400/40 hover:-translate-y-1.5 hover:shadow-xl hover:shadow-amber-400/5 transition-all duration-300 group">
                <div class="w-12 h-12 bg-amber-400/10 text-amber-400 rounded-2xl flex items-center justify-center mb-6 transition-transform duration-300 group-hover:scale-110 group-hover:bg-amber-400/20">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                </div>
                <h3 class="text-2xl font-bold text-amber-400 mb-3">Our Mission</h3>
                <p class="text-stone-300 leading-relaxed">
                    To deliver uncompromised hospitality by combining personalized services, world-class culinary experiences, and luxurious accommodations that make every guest feel like royalty.
                </p>
            </div>

            <div class="reveal bg-stone-900 p-8 rounded-3xl border border-stone-800 hover:border-amber-400/40 hover:-translate-y-1.5 hover:shadow-xl hover:shadow-amber-400/5 transition-all duration-300 group" style="transition-delay: 120ms;">
                <div class="w-12 h-12 bg-amber-400/10 text-amber-400 rounded-2xl flex items-center justify-center mb-6 transition-transform duration-300 group-hover:scale-110 group-hover:bg-amber-400/20">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                </div>
                <h3 class="text-2xl font-bold text-amber-400 mb-3">Our Vision</h3>
                <p class="text-stone-300 leading-relaxed">
                    To set the benchmark for luxury hospitality worldwide, continuously innovating our eco-friendly practices, signature dining, and bespoke executive guest care.
                </p>
            </div>
        </div>

        <!-- Signature Features Grid -->
        <div id="services" class="space-y-8">
            <div class="reveal text-center">
                <h2 class="text-3xl font-extrabold text-amber-400 uppercase tracking-wider">Why Choose Us</h2>
                <p class="text-stone-400 mt-2">Discover what sets Grand Luxe Hotel apart from the rest</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <!-- Feature 1 -->
                <div class="reveal bg-stone-900 p-6 rounded-3xl border border-stone-800 hover:border-amber-400/30 hover:-translate-y-2 transition-all duration-300 text-center space-y-4 group">
                    <div class="text-amber-400 text-4xl transition-transform duration-300 group-hover:scale-125">🍽️</div>
                    <h4 class="text-xl font-bold text-white group-hover:text-amber-400 transition-colors">Fine-Dining Cuisine</h4>
                    <p class="text-stone-400 text-sm leading-relaxed">
                        Indulge in gourmet dishes prepared by Michelin-starred guest chefs using prime local & imported ingredients.
                    </p>
                </div>

                <!-- Feature 2 -->
                <div class="reveal bg-stone-900 p-6 rounded-3xl border border-stone-800 hover:border-amber-400/30 hover:-translate-y-2 transition-all duration-300 text-center space-y-4 group" style="transition-delay: 120ms;">
                    <div class="text-amber-400 text-4xl transition-transform duration-300 group-hover:scale-125">💆‍♀️</div>
                    <h4 class="text-xl font-bold text-white group-hover:text-amber-400 transition-colors">Wellness & Spa</h4>
                    <p class="text-stone-400 text-sm leading-relaxed">
                        Rejuvenate your body and mind with our exclusive aromatherapy, hot stone therapy, and sauna retreats.
                    </p>
                </div>

                <!-- Feature 3 -->
                <div class="reveal bg-stone-900 p-6 rounded-3xl border border-stone-800 hover:border-amber-400/30 hover:-translate-y-2 transition-all duration-300 text-center space-y-4 group" style="transition-delay: 240ms;">
                    <div class="text-amber-400 text-4xl transition-transform duration-300 group-hover:scale-125">👔</div>
                    <h4 class="text-xl font-bold text-white group-hover:text-amber-400 transition-colors">24/7 Butler Service</h4>
                    <p class="text-stone-400 text-sm leading-relaxed">
                        Our highly trained concierge and private butler service cater to your every request around the clock.
                    </p>
                </div>
            </div>
        </div>

        <!-- Call To Action (CTA) Banner -->
        <div class="reveal bg-gradient-to-r from-amber-500/20 via-stone-900 to-amber-500/20 p-10 rounded-3xl border border-amber-400/30 text-center space-y-6">
            <h2 class="text-3xl font-extrabold text-white">Ready for an Unforgettable Stay?</h2>
            <p class="text-stone-300 max-w-xl mx-auto">
                Book your luxury suite today and experience hospitality at its finest.
            </p>
            <div>
                <a href="/rooms" class="btn btn-warning bg-amber-400 hover:bg-amber-500 text-black border-none font-bold uppercase tracking-wider px-8 py-3 transition-all duration-300 hover:scale-105 hover:shadow-lg hover:shadow-amber-400/25">
                    Book A Room Now
                </a>
            </div>
        </div>

    </div>

    <!-- Simple Footer Section (Optional) -->
    <footer class="bg-stone-900 border-t border-stone-800 py-8 text-center text-stone-500 text-sm">
        © {{ date('Y') }} Grand Luxe Hotel. All rights reserved.
    </footer>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

            // Scroll reveal observer
            const revealElements = document.querySelectorAll('.reveal, .reveal-left, .reveal-right');

            if (prefersReducedMotion) {
                revealElements.forEach(el => el.classList.add('is-visible'));
            } else {
                const revealObserver = new IntersectionObserver((entries, observer) => {
                    entries.forEach(entry => {
                        if (entry.isIntersecting) {
                            entry.target.classList.add('is-visible');
                            observer.unobserve(entry.target);
                        }
                    });
                }, {
                    threshold: 0.12,
                    rootMargin: '0px 0px -40px 0px'
                });

                revealElements.forEach(el => revealObserver.observe(el));
            }

            // Animated number counters
            const counters = document.querySelectorAll('.counter');

            const animateCounter = (counter) => {
                const target = parseInt(counter.getAttribute('data-target'), 10);
                const suffix = counter.getAttribute('data-suffix') || '';
                const duration = 1500;
                const startTime = performance.now();

                const update = (currentTime) => {
                    const elapsed = currentTime - startTime;
                    const progress = Math.min(elapsed / duration, 1);
                    // Ease-out cubic
                    const eased = 1 - Math.pow(1 - progress, 3);
                    const currentValue = Math.round(eased * target);

                    counter.textContent = `${currentValue}${suffix}`;

                    if (progress < 1) {
                        requestAnimationFrame(update);
                    } else {
                        counter.textContent = `${target}${suffix}`;
                    }
                };

                requestAnimationFrame(update);
            };

            if (prefersReducedMotion) {
                counters.forEach(counter => {
                    counter.textContent = `${counter.getAttribute('data-target')}${counter.getAttribute('data-suffix') || ''}`;
                });
            } else {
                const counterObserver = new IntersectionObserver((entries, observer) => {
                    entries.forEach(entry => {
                        if (entry.isIntersecting) {
                            animateCounter(entry.target);
                            observer.unobserve(entry.target);
                        }
                    });
                }, { threshold: 0.4 });

                counters.forEach(counter => counterObserver.observe(counter));
            }
        });
    </script>
</body>
</html>