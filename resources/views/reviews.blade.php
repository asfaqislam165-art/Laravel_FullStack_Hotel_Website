<x-app-layout>
    <style>
        @keyframes revFadeUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes dotPulse {
            0%, 100% {
                opacity: 1;
                transform: scale(1);
            }
            50% {
                opacity: 0.55;
                transform: scale(1.25);
            }
        }

        .animate-rev-1 {
            animation: revFadeUp 0.65s cubic-bezier(0.22, 1, 0.36, 1) forwards;
        }
        .animate-rev-2 {
            opacity: 0;
            animation: revFadeUp 0.75s cubic-bezier(0.22, 1, 0.36, 1) 0.12s forwards;
        }
        .animate-rev-3 {
            opacity: 0;
            animation: revFadeUp 0.75s cubic-bezier(0.22, 1, 0.36, 1) 0.24s forwards;
        }

        .animate-dot {
            animation: dotPulse 3s ease-in-out infinite;
        }

        .reveal {
            opacity: 0;
            transform: translateY(22px);
            transition: opacity 0.7s cubic-bezier(0.22, 1, 0.36, 1),
                        transform 0.7s cubic-bezier(0.22, 1, 0.36, 1);
        }

        .reveal.is-visible {
            opacity: 1;
            transform: translateY(0);
        }

        .review-card {
            opacity: 0;
            transform: translateY(24px);
            transition: opacity 0.7s cubic-bezier(0.22, 1, 0.36, 1),
                        transform 0.7s cubic-bezier(0.22, 1, 0.36, 1),
                        border-color 0.3s ease,
                        box-shadow 0.3s ease;
        }

        .review-card.is-visible {
            opacity: 1;
            transform: translateY(0);
        }

        .review-card.is-visible:hover {
            transform: translateY(-4px);
        }

        @media (prefers-reduced-motion: reduce) {
            .animate-rev-1,
            .animate-rev-2,
            .animate-rev-3,
            .animate-dot,
            .reveal,
            .review-card {
                animation: none !important;
                transition: none !important;
                opacity: 1 !important;
                transform: none !important;
            }
        }
    </style>

    <!-- Top padding added because of fixed navbar -->
    <div class="bg-black text-white min-h-screen pt-32 pb-20 px-4 overflow-x-hidden">
        <div class="max-w-4xl mx-auto">
            
            <!-- Page Header -->
            <div class="text-center mb-12">
                <span class="animate-rev-1 inline-block text-amber-400 text-xs font-extrabold uppercase tracking-widest">
                    Testimonials
                </span>
                <h2 class="animate-rev-2 text-3xl md:text-4xl font-extrabold text-white mt-2 uppercase tracking-wider">
                    Guest Experiences
                </h2>
                <p class="animate-rev-3 text-stone-400 text-sm mt-2 max-w-lg mx-auto">
                    Read authentic feedback from our valued guests about their stay at Grand Luxe Hotel.
                </p>
            </div>

            <!-- Approved Reviews List Section -->
            <div class="space-y-6">
                <div class="reveal flex flex-wrap items-center justify-between gap-3 border-b border-stone-800 pb-4 mb-8">
                    <h3 class="text-2xl font-extrabold text-white uppercase tracking-wide">All Guest Reviews</h3>
                    <span class="text-stone-400 text-xs font-bold bg-stone-900 px-4 py-2 rounded-full border border-stone-800 hover:border-amber-400/30 transition-colors">
                        {{ \App\Models\Review::where('is_approved', true)->count() }} Verified Reviews
                    </span>
                </div>

                @php
                    $reviews = \App\Models\Review::where('is_approved', true)->with('user')->latest()->get();
                @endphp

                @forelse($reviews as $index => $review)
                    <div class="review-card bg-stone-900 p-8 rounded-3xl border border-stone-800 shadow-2xl hover:border-amber-400/40 hover:shadow-amber-400/5 group"
                         style="transition-delay: {{ min($index * 90, 450) }}ms;">
                        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center mb-4 gap-2">
                            <span class="font-bold text-white text-base flex items-center space-x-3 group-hover:text-amber-400 transition-colors duration-200">
                                <span class="animate-dot w-2.5 h-2.5 rounded-full bg-amber-400 inline-block"></span>
                                <span>{{ $review->user->name ?? 'Valued Guest' }}</span>
                            </span>
                            <span class="text-amber-400 text-sm font-bold tracking-widest transition-transform duration-200 group-hover:scale-105">
                                @for($i = 0; $i < $review->rating; $i++) ⭐ @endfor
                            </span>
                        </div>
                        <p class="text-stone-300 text-sm leading-relaxed mb-6 italic">
                            "{{ $review->comment }}"
                        </p>
                        <div class="flex justify-between items-center text-xs text-stone-500 pt-4 border-t border-stone-800/80">
                            <span>Stayed at Grand Luxe Hotel</span>
                            <span>{{ $review->created_at->diffForHumans() }}</span>
                        </div>
                    </div>
                @empty
                    <div class="reveal text-center py-16 bg-stone-900 rounded-3xl border border-stone-800 shadow-xl">
                        <p class="text-stone-400 text-sm">No reviews published yet.</p>
                    </div>
                @endforelse
            </div>

        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
            const animatedItems = document.querySelectorAll('.reveal, .review-card');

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
</x-app-layout>