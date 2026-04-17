<x-site-layout>
    <div class="bg-gray-50 font-sans leading-normal tracking-normal overflow-hidden">
        <!-- Hero Section -->
        <section class="relative h-[65vh] flex items-center justify-center text-white overflow-hidden !py-0">
            <div class="absolute inset-0 z-0">
                <img src="{{ asset('assets/images/component-c/hero-policy.jpg') }}"
                    class="w-full h-full object-cover object-center transform scale-105 hover:scale-100 transition-transform duration-700 brightness-50"
                    alt="Institutional Strengthening">
                <div class="absolute inset-0 bg-gradient-to-b from-black/70 to-black/30"></div>
            </div>

            <div class="relative z-10 text-center px-4 max-w-5xl">
                <span
                    class="inline-block px-4 py-1 rounded-full bg-blue-700/80 backdrop-blur-sm text-sm font-semibold uppercase tracking-widest mb-6 animate-fade-in-down">Component
                    C</span>
                <h1
                    class="text-4xl md:text-6xl font-bold mb-6 text-white leading-tight drop-shadow-2xl animate-fade-in-up">
                    Institutional Capacity & <br />
                    <span class="text-blue-300">Community Empowerment</span>
                </h1>
                <p
                    class="text-lg md:text-xl text-gray-100 mb-10 max-w-3xl mx-auto leading-relaxed animate-fade-in opacity-90">

                    Strengthening systems and providing technical support for long-term climate resilience in the FCT.
                </p>
                <div class="flex flex-wrap justify-center gap-4 animate-bounce-in">
                    <a href="#governance"
                        class="px-8 py-3 bg-blue-700 hover:bg-blue-800 text-white rounded-xl font-bold transition-all transform hover:-translate-y-1 shadow-lg">Policy
                        & Governance</a>
                    <a href="#crf"
                        class="px-8 py-3 bg-white/10 hover:bg-white/20 backdrop-blur-md border border-white/30 text-white rounded-xl font-bold transition-all transform hover:-translate-y-1">Revolving
                        Fund (CRF)</a>
                </div>
            </div>
        </section>

        <!-- Component Content -->
        <div id="component-c" class="bg-white">
            @include('partials.components.c')
        </div>

        <!-- Call to Action -->
        <section class="py-16 bg-gray-50 text-center !py-10 border-t">
            <div class="max-w-3xl mx-auto px-4">
                <h2 class="text-2xl md:text-3xl font-bold text-gray-900 mb-6">Part of the Larger ACReSAL Vision</h2>
                <p class="text-gray-800 mb-8 text-lg font-medium">Explore how ACReSAL is transforming the Federal
                    Capital Territory landscape.</p>
                <div class="flex justify-center gap-6">
                    <a href="{{ route('project-components') }}"
                        class="text-blue-700 font-bold hover:text-black flex items-center gap-2 transition-colors">
                        View All Components
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M17 8l4 4m0 0l-4 4m4-4H3"></path>
                        </svg>
                    </a>
                </div>
            </div>
        </section>
    </div>

    <style>
        @keyframes fade-in-up {
            from {
                opacity: 0;
                transform: translateY(20px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes fade-in-down {
            from {
                opacity: 0;
                transform: translateY(-20px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes fade-in {
            from {
                opacity: 0;
            }

            to {
                opacity: 1;
            }
        }

        @keyframes bounce-in {
            0% {
                opacity: 0;
                transform: scale(0.9);
            }

            100% {
                opacity: 1;
                transform: scale(1);
            }
        }

        .animate-fade-in-up {
            animation: fade-in-up 0.6s ease-out forwards;
        }

        .animate-fade-in-down {
            animation: fade-in-down 0.6s ease-out forwards;
        }

        .animate-fade-in {
            animation: fade-in 0.8s ease-out forwards;
        }

        .animate-bounce-in {
            animation: bounce-in 0.5s ease-out forwards;
        }
    </style>
</x-site-layout>
