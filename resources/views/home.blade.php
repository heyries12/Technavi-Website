@extends('layouts.app')

@section('wrapper-class', 'min-h-screen w-full bg-slate-900 relative overflow-hidden flex flex-col font-sans selection:bg-cyan-500 selection:text-white')

@section('ambient-lights')
<div class="ambient-light bg-blue-500 w-[500px] h-[500px] -top-24 -left-24" style="animation-delay: 0s;"></div>
<div class="ambient-light bg-teal-400 w-[600px] h-[600px] -bottom-24 -right-24" style="animation-delay: 2s;"></div>
<div class="ambient-light bg-indigo-500 w-[800px] h-[400px] top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 opacity-20"></div>
@endsection

@section('main-class', 'flex-grow relative z-10 overflow-y-auto')

@push('styles')
<link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;700;900&display=swap" rel="stylesheet">
<style>
    .font-modern {
        font-family: 'Montserrat', sans-serif;
    }
</style>
@endpush

@section('content')

    <!-- Section 1: Hero -->
    <section class="content-section min-h-screen flex flex-col items-center justify-center">
        <!-- PC Image -->
        <div class="relative w-full max-w-4xl mx-auto mb-8 animate-slide-up overflow-visible">
            <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-3/4 h-3/4 bg-blue-500/20 blur-[60px] rounded-full pointer-events-none"></div>
            
            <img src="{{ asset('images/pc-hero.png') }}"
                 alt="Gaming PC Setup"
                 class="relative w-full h-auto max-h-[450px] object-contain drop-shadow-2xl hover:scale-125 transition-transform duration-300"
                 style="filter: brightness(1.2);" />
        </div>

        <!-- Page Header -->
        <div class="text-center space-y-2 animate-slide-up" style="animation-delay: 0.2s;">
            <div class="flex items-center justify-center gap-4 mb-4">
                <div class="w-16 h-16 bg-gradient-to-br from-cyan-400 to-blue-600 rounded-2xl flex items-center justify-center shadow-lg shadow-cyan-500/30 transform -rotate-12">
                    <svg width="40" height="40" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M5 21L19 12L5 3V21Z" fill="white" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </div>
                <h1 class="text-5xl md:text-7xl font-extrabold text-white tracking-tight font-modern">
                    TECHNAVI
                </h1>
            </div>
            <p class="text-lg md:text-xl text-cyan-400 font-bold tracking-wider font-modern">
                Navigate Your PC Parts
            </p>
        </div>
    </section>

    <!-- Section 2: Primary Objectives -->
    <section class="content-section bg-slate-900/50">
        <div class="w-full max-w-7xl mx-auto px-4">
            <div class="scroll-reveal text-center mb-16">
                <h2 class="text-4xl md:text-5xl font-extrabold text-white mb-4 font-modern">
                    Our Primary Objectives
                </h2>
                <p class="text-lg text-cyan-400 font-medium">
                    Empowering you to understand and build with confidence
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <!-- Objective A -->
                <div class="scroll-reveal glass-card rounded-2xl p-8 hover:scale-105 transition-transform duration-300">
                    <div class="flex items-start gap-4">
                        <div class="text-5xl">🎓</div>
                        <div>
                            <h3 class="text-2xl font-bold text-white mb-3 font-modern">
                                Demystify Computer Hardware
                            </h3>
                            <p class="text-gray-300 leading-relaxed">
                                Break down complex technical concepts into easy-to-understand explanations. Learn what each component does and why it matters.
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Objective B -->
                <div class="scroll-reveal glass-card rounded-2xl p-8 hover:scale-105 transition-transform duration-300" style="transition-delay: 0.1s;">
                    <div class="flex items-start gap-4">
                        <div class="text-5xl">🔍</div>
                        <div>
                            <h3 class="text-2xl font-bold text-white mb-3 font-modern">
                                Visual Component Identification
                            </h3>
                            <p class="text-gray-300 leading-relaxed">
                                Discover and recognize PC components through high-quality images and detailed visual guides. See exactly what you're looking for.
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Objective C -->
                <div class="scroll-reveal glass-card rounded-2xl p-8 hover:scale-105 transition-transform duration-300" style="transition-delay: 0.2s;">
                    <div class="flex items-start gap-4">
                        <div class="text-5xl">💪</div>
                        <div>
                            <h3 class="text-2xl font-bold text-white mb-3 font-modern">
                                Build Confidence
                            </h3>
                            <p class="text-gray-300 leading-relaxed">
                                Empower yourself with the knowledge and skills to make informed decisions about PC hardware and assembly.
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Objective D -->
                <div class="scroll-reveal glass-card rounded-2xl p-8 hover:scale-105 transition-transform duration-300" style="transition-delay: 0.3s;">
                    <div class="flex items-start gap-4">
                        <div class="text-5xl">🔗</div>
                        <div>
                            <h3 class="text-2xl font-bold text-white mb-3 font-modern">
                                Bridge Theory with Practice
                            </h3>
                            <p class="text-gray-300 leading-relaxed">
                                Connect theoretical knowledge with practical application through hands-on tutorials and real-world examples.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Section 3: Tutorial Page Role -->
    <section class="content-section">
        <div class="w-full max-w-7xl mx-auto px-4">
            <div class="scroll-reveal text-center mb-16">
                <h2 class="text-4xl md:text-5xl font-extrabold text-white mb-4 font-modern">
                    Your Learning Journey
                </h2>
                <p class="text-lg text-cyan-400 font-medium">
                    Structured pathways from beginner to expert
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <!-- Categorized Learning -->
                <div class="scroll-reveal glass-card rounded-2xl p-8 text-center">
                    <div class="text-6xl mb-6">📚</div>
                    <h3 class="text-2xl font-bold text-white mb-4 font-modern">
                        Categorized Learning Paths
                    </h3>
                    <p class="text-gray-300 leading-relaxed">
                        Organized tutorials covering core components, peripherals, networking, and more. Learn at your own pace.
                    </p>
                </div>

                <!-- Component Deep Dives -->
                <div class="scroll-reveal glass-card rounded-2xl p-8 text-center" style="transition-delay: 0.1s;">
                    <div class="text-6xl mb-6">🔬</div>
                    <h3 class="text-2xl font-bold text-white mb-4 font-modern">
                        Component-Specific Deep Dives
                    </h3>
                    <p class="text-gray-300 leading-relaxed">
                        Detailed guides for each component type, from CPUs to power supplies. Understand specifications and compatibility.
                    </p>
                </div>

                <!-- Troubleshooting -->
                <div class="scroll-reveal glass-card rounded-2xl p-8 text-center" style="transition-delay: 0.2s;">
                    <div class="text-6xl mb-6">🔧</div>
                    <h3 class="text-2xl font-bold text-white mb-4 font-modern">
                        Troubleshooting Section
                    </h3>
                    <p class="text-gray-300 leading-relaxed">
                        Common issues, solutions, and best practices. Get unstuck quickly with expert guidance and tips.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- Section 4: Target Audience -->
    <section class="content-section bg-slate-900/50">
        <div class="w-full max-w-7xl mx-auto px-4">
            <div class="scroll-reveal text-center mb-16">
                <h2 class="text-4xl md:text-5xl font-extrabold text-white mb-4 font-modern">
                    Who Is This For?
                </h2>
                <p class="text-lg text-cyan-400 font-medium">
                    Whether you're starting fresh or upgrading, we've got you covered
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <!-- First-Time Builder -->
                <div class="scroll-reveal glass-card rounded-2xl p-8">
                    <div class="text-6xl mb-6 text-center">🎮</div>
                    <h3 class="text-2xl font-bold text-white mb-4 text-center font-modern">
                        The First-Time Builder
                    </h3>
                    <p class="text-gray-300 leading-relaxed">
                        Never built a PC before? Perfect. We start from the absolute basics and guide you through every step of your first build.
                    </p>
                </div>

                <!-- The Student -->
                <div class="scroll-reveal glass-card rounded-2xl p-8" style="transition-delay: 0.1s;">
                    <div class="text-6xl mb-6 text-center">📖</div>
                    <h3 class="text-2xl font-bold text-white mb-4 text-center font-modern">
                        The Student
                    </h3>
                    <p class="text-gray-300 leading-relaxed">
                        Studying computer science or IT? Enhance your theoretical knowledge with practical insights into hardware architecture and assembly.
                    </p>
                </div>

                <!-- The Upgrader -->
                <div class="scroll-reveal glass-card rounded-2xl p-8" style="transition-delay: 0.2s;">
                    <div class="text-6xl mb-6 text-center">⚡</div>
                    <h3 class="text-2xl font-bold text-white mb-4 text-center font-modern">
                        The Upgrader
                    </h3>
                    <p class="text-gray-300 leading-relaxed">
                        Looking to boost performance? Learn which components to upgrade, compatibility considerations, and how to maximize your investment.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- Section 5: Design Philosophy -->
    <section class="content-section min-h-screen flex items-center justify-center">
        <div class="w-full max-w-5xl mx-auto px-4">
            <div class="scroll-reveal text-center">
                <h2 class="text-4xl md:text-6xl font-extrabold text-white mb-8 font-modern">
                    Design Philosophy
                </h2>
                
                <div class="glass-card rounded-3xl p-12 mb-12">
                    <p class="text-xl md:text-2xl text-gray-200 leading-relaxed mb-8">
                        TechNavi combines <span class="text-cyan-400 font-bold">sleek aesthetics</span> with 
                        <span class="text-cyan-400 font-bold">intuitive functionality</span>. Our dark, modern interface 
                        with ambient lighting creates an immersive learning environment that's both beautiful and practical.
                    </p>
                    
                    <div class="border-t border-white/20 pt-8">
                        <h3 class="text-2xl font-bold text-white mb-6 font-modern">
                            Our UX Pattern
                        </h3>
                        <div class="flex flex-col md:flex-row items-center justify-center gap-6 text-lg">
                            <div class="flex items-center gap-3">
                                <div class="w-12 h-12 bg-gradient-to-br from-cyan-400 to-blue-600 rounded-xl flex items-center justify-center">
                                    <span class="text-2xl">👁️</span>
                                </div>
                                <span class="text-white font-semibold">Explore</span>
                            </div>
                            
                            <i class="fa-solid fa-arrow-right text-cyan-400 text-2xl hidden md:block"></i>
                            <i class="fa-solid fa-arrow-down text-cyan-400 text-2xl md:hidden"></i>
                            
                            <div class="flex items-center gap-3">
                                <div class="w-12 h-12 bg-gradient-to-br from-cyan-400 to-blue-600 rounded-xl flex items-center justify-center">
                                    <span class="text-2xl">📚</span>
                                </div>
                                <span class="text-white font-semibold">Learn</span>
                            </div>
                            
                            <i class="fa-solid fa-arrow-right text-cyan-400 text-2xl hidden md:block"></i>
                            <i class="fa-solid fa-arrow-down text-cyan-400 text-2xl md:hidden"></i>
                            
                            <div class="flex items-center gap-3">
                                <div class="w-12 h-12 bg-gradient-to-br from-cyan-400 to-blue-600 rounded-xl flex items-center justify-center">
                                    <span class="text-2xl">▶️</span>
                                </div>
                                <span class="text-white font-semibold">Watch</span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="flex flex-col items-center gap-4">
                    <p class="text-cyan-400 text-lg font-semibold">
                        Ready to begin your journey?
                    </p>
                    <div class="flex gap-4">
                        @guest
                        <a href="/parts/core" @click.prevent="isLoginModalOpen = true" class="bg-gradient-to-r from-cyan-500 to-blue-600 text-white px-8 py-4 rounded-xl font-bold text-lg hover:shadow-lg hover:shadow-cyan-500/50 transition-all duration-300 hover:scale-105">
                            Explore Components
                        </a>
                        <a href="/tutorial" @click.prevent="isLoginModalOpen = true" class="glass-card text-white px-8 py-4 rounded-xl font-bold text-lg hover:bg-white/20 transition-all duration-300 hover:scale-105">
                            Start Learning
                        </a>
                        @else
                        <a href="/parts/core" class="bg-gradient-to-r from-cyan-500 to-blue-600 text-white px-8 py-4 rounded-xl font-bold text-lg hover:shadow-lg hover:shadow-cyan-500/50 transition-all duration-300 hover:scale-105">
                            Explore Components
                        </a>
                        <a href="/tutorial" class="glass-card text-white px-8 py-4 rounded-xl font-bold text-lg hover:bg-white/20 transition-all duration-300 hover:scale-105">
                            Start Learning
                        </a>
                        @endguest
                    </div>
                </div>
            </div>
        </div>
    </section>

@endsection

@section('decorative-elements')
<div class="absolute bottom-16 left-0 w-1/3 md:w-1/4 space-y-6 opacity-60 pointer-events-none hidden md:block">
    <div class="tech-line w-1/2 ml-8"></div>
    <div class="tech-line w-3/4 ml-8"></div>
    <div class="tech-line w-full ml-8"></div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('alpine:init', () => {
    // Intersection Observer for scroll reveal
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('revealed');
            }
        });
    }, { threshold: 0.1 });
    
    document.querySelectorAll('.scroll-reveal').forEach(el => observer.observe(el));
});
</script>
@endpush