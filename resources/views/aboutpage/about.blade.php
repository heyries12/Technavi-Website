@extends('layouts.app')

@section('wrapper-class', 'min-h-screen w-full bg-slate-900 relative overflow-hidden flex flex-col font-sans selection:bg-cyan-500 selection:text-white')

@section('ambient-lights')
<div class="ambient-light bg-blue-500 w-[500px] h-[500px] -top-24 -left-24" style="animation-delay: 0s;"></div>
<div class="ambient-light bg-teal-400 w-[600px] h-[600px] -bottom-24 -right-24" style="animation-delay: 2s;"></div>
<div class="ambient-light bg-indigo-500 w-[800px] h-[400px] top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 opacity-20"></div>
@endsection

@section('main-class', 'relative z-10 w-full max-w-5xl mx-auto px-4 pt-20 py-8 pb-20')

@push('styles')
<style>
    .font-modern {
        font-family: 'Montserrat', sans-serif;
    }

    .glass-card {
        background: rgba(30, 41, 59, 0.6);
        backdrop-filter: blur(12px);
        -webkit-backdrop-filter: blur(12px);
        border: 1px solid rgba(255, 255, 255, 0.05);
        box-shadow: 0 20px 40px rgba(0, 0, 0, 0.4);
    }

    .glass-sub-card {
        background: rgba(30, 41, 59, 0.4);
        backdrop-filter: blur(8px);
        -webkit-backdrop-filter: blur(8px);
        border: 1px solid rgba(255, 255, 255, 0.05);
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
    }

    .ambient-light {
        position: fixed;
        border-radius: 50%;
        filter: blur(120px);
        opacity: 0.3;
        pointer-events: none;
        z-index: 0;
        animation: float 8s ease-in-out infinite;
    }

    @keyframes float {
        0%, 100% { transform: translate(0, 0) scale(1); }
        33% { transform: translate(30px, -30px) scale(1.1); }
        66% { transform: translate(-20px, 20px) scale(0.9); }
    }

    @keyframes slide-up {
        from {
            opacity: 0;
            transform: translateY(30px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .animate-slide-up {
        animation: slide-up 0.8s ease-out forwards;
    }

    @keyframes bounce {
        0%, 100% {
            transform: translateY(0);
        }
        50% {
            transform: translateY(-10px);
        }
    }

    .animate-bounce {
        animation: bounce 2s infinite;
    }
</style>
@endpush

@section('content')
        
        <!-- Page Header -->
        <div class="text-center mt-12 mb-8 animate-slide-up" style="animation-delay: 0.1s;">
            <div class="flex items-center justify-center gap-3 mb-3">
                <div class="w-10 h-10 bg-gradient-to-br from-cyan-400 to-blue-600 rounded-xl flex items-center justify-center shadow-lg shadow-cyan-500/30 transform -rotate-12">
                    <i class="fa-solid fa-info-circle text-white text-xl"></i>
                </div>
                <h1 class="text-3xl md:text-4xl font-bold text-white tracking-tight font-modern">
                    ABOUT TECHNAVI
                </h1>
            </div>
            <p class="text-sm md:text-base text-cyan-400 font-medium tracking-wide font-modern">
                Navigate Your PC Parts Journey
            </p>
        </div>

        <!-- Our Mission Section -->
        <div class="glass-card rounded-3xl p-8 md:p-10 mb-12 animate-slide-up hover:shadow-2xl hover:shadow-cyan-500/20 transition-all duration-500" style="animation-delay: 0.3s;">
            <div class="flex items-center gap-3 mb-6">
                <div class="w-12 h-12 bg-gradient-to-br from-cyan-400 to-blue-600 rounded-xl flex items-center justify-center">
                    <i class="fa-solid fa-bullseye text-white text-xl"></i>
                </div>
                <h2 class="text-3xl md:text-4xl font-extrabold text-white tracking-wide font-modern uppercase">
                    Our Mission
                </h2>
            </div>
            
            <div class="h-1 w-full bg-gradient-to-r from-cyan-500/50 via-blue-500/50 to-transparent mb-8 rounded-full"></div>
            
            <p class="text-gray-300 text-lg leading-relaxed mb-8">
                We provide all-in-one guides that helps you navigate the maze:
            </p>

            <div class="grid md:grid-cols-2 gap-6">
                <!-- Beginners-Friendly -->
                <div class="bg-slate-800/40 rounded-2xl p-6 border border-cyan-500/20 hover:border-cyan-500/40 transition-all duration-300 hover:transform hover:scale-105">
                    <div class="flex items-start gap-4">
                        <div class="w-12 h-12 bg-cyan-500/20 rounded-xl flex items-center justify-center flex-shrink-0">
                            <i class="fa-solid fa-user-graduate text-cyan-400 text-xl"></i>
                        </div>
                        <div>
                            <h3 class="text-xl font-bold text-white mb-2 font-modern">Beginners-Friendly</h3>
                            <p class="text-gray-400 text-sm leading-relaxed">Clear guides and visuals to simplify complex tech for everyone starting their journey.</p>
                        </div>
                    </div>
                </div>

                <!-- Clarify Compatibility -->
                <div class="bg-slate-800/40 rounded-2xl p-6 border border-blue-500/20 hover:border-blue-500/40 transition-all duration-300 hover:transform hover:scale-105">
                    <div class="flex items-start gap-4">
                        <div class="w-12 h-12 bg-blue-500/20 rounded-xl flex items-center justify-center flex-shrink-0">
                            <i class="fa-solid fa-check-double text-blue-400 text-xl"></i>
                        </div>
                        <div>
                            <h3 class="text-xl font-bold text-white mb-2 font-modern">Clarify Compatibility</h3>
                            <p class="text-gray-400 text-sm leading-relaxed">Ensure all components work together seamlessly to avoid incompatibility issues.</p>
                        </div>
                    </div>
                </div>

                <!-- Visual Guidance -->
                <div class="bg-slate-800/40 rounded-2xl p-6 border border-purple-500/20 hover:border-purple-500/40 transition-all duration-300 hover:transform hover:scale-105">
                    <div class="flex items-start gap-4">
                        <div class="w-12 h-12 bg-purple-500/20 rounded-xl flex items-center justify-center flex-shrink-0">
                            <i class="fa-solid fa-eye text-purple-400 text-xl"></i>
                        </div>
                        <div>
                            <h3 class="text-xl font-bold text-white mb-2 font-modern">Visual Guidance</h3>
                            <p class="text-gray-400 text-sm leading-relaxed">Step-by-step visual instructions make complex builds easy to understand and follow.</p>
                        </div>
                    </div>
                </div>

                <!-- Flexible -->
                <div class="bg-slate-800/40 rounded-2xl p-6 border border-teal-500/20 hover:border-teal-500/40 transition-all duration-300 hover:transform hover:scale-105">
                    <div class="flex items-start gap-4">
                        <div class="w-12 h-12 bg-teal-500/20 rounded-xl flex items-center justify-center flex-shrink-0">
                            <i class="fa-solid fa-sliders text-teal-400 text-xl"></i>
                        </div>
                        <div>
                            <h3 class="text-xl font-bold text-white mb-2 font-modern">Flexible</h3>
                            <p class="text-gray-400 text-sm leading-relaxed">Adaptable solutions for various budgets, needs, and performance requirements.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Scroll Indicator -->
        <div class="flex flex-col items-center gap-3 mb-12 animate-bounce">
            <div class="w-12 h-12 bg-gradient-to-br from-cyan-400 to-blue-600 rounded-full flex items-center justify-center shadow-lg">
                <i class="fa-solid fa-chevron-down text-white text-xl"></i>
            </div>
            <span class="text-sm text-cyan-400 font-bold tracking-wider font-modern">MORE BELOW</span>
        </div>

        <!-- What We Do Section -->
        <div class="glass-card rounded-3xl p-8 md:p-10 mb-12 animate-slide-up hover:shadow-2xl hover:shadow-blue-500/20 transition-all duration-500" style="animation-delay: 0.5s;">
            <div class="flex items-center gap-3 mb-6">
                <div class="w-12 h-12 bg-gradient-to-br from-blue-400 to-purple-600 rounded-xl flex items-center justify-center">
                    <i class="fa-solid fa-laptop-code text-white text-xl"></i>
                </div>
                <h2 class="text-3xl md:text-4xl font-extrabold text-white tracking-wide font-modern uppercase">
                    What We Do
                </h2>
            </div>
            
            <div class="h-1 w-full bg-gradient-to-r from-blue-500/50 via-purple-500/50 to-transparent mb-8 rounded-full"></div>
            
            <p class="text-gray-300 text-lg leading-relaxed mb-8">
                We provide all-in-one guides that helps you navigate the maze
            </p>

            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
                <!-- Learn & Build -->
                <div class="glass-sub-card rounded-2xl p-6 hover:transform hover:scale-105 transition-all duration-300">
                    <div class="w-14 h-14 bg-gradient-to-br from-cyan-400 to-blue-600 rounded-xl flex items-center justify-center mb-4">
                        <i class="fa-solid fa-book-open text-white text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-bold text-white mb-3 font-modern">Learn & Build</h3>
                    <p class="text-gray-400 text-sm leading-relaxed">Clear guides and visuals to simplify complex tech and empower your building journey.</p>
                </div>

                <!-- Stay Updated -->
                <div class="glass-sub-card rounded-2xl p-6 hover:transform hover:scale-105 transition-all duration-300">
                    <div class="w-14 h-14 bg-gradient-to-br from-blue-400 to-purple-600 rounded-xl flex items-center justify-center mb-4">
                        <i class="fa-solid fa-rocket text-white text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-bold text-white mb-3 font-modern">Stay Updated</h3>
                    <p class="text-gray-400 text-sm leading-relaxed">We break down the latest out of new shiny tech to keep you informed and ahead.</p>
                </div>

                <!-- Clarify Compatibility -->
                <div class="glass-sub-card rounded-2xl p-6 hover:transform hover:scale-105 transition-all duration-300">
                    <div class="w-14 h-14 bg-gradient-to-br from-purple-400 to-pink-600 rounded-xl flex items-center justify-center mb-4">
                        <i class="fa-solid fa-puzzle-piece text-white text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-bold text-white mb-3 font-modern">Clarify Compatibility</h3>
                    <p class="text-gray-400 text-sm leading-relaxed">Aware unmatched hardware that avoid incompatibility issues in your builds.</p>
                </div>

                <!-- Simplify Upgrades -->
                <div class="glass-sub-card rounded-2xl p-6 hover:transform hover:scale-105 transition-all duration-300">
                    <div class="w-14 h-14 bg-gradient-to-br from-pink-400 to-red-600 rounded-xl flex items-center justify-center mb-4">
                        <i class="fa-solid fa-arrow-up text-white text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-bold text-white mb-3 font-modern">Simplify Upgrades</h3>
                    <p class="text-gray-400 text-sm leading-relaxed">Straightforward boundaries guides making specs less confusing for your upgrade path.</p>
                </div>

                <!-- Ensure Quality -->
                <div class="glass-sub-card rounded-2xl p-6 hover:transform hover:scale-105 transition-all duration-300 md:col-span-2 lg:col-span-1">
                    <div class="w-14 h-14 bg-gradient-to-br from-teal-400 to-cyan-600 rounded-xl flex items-center justify-center mb-4">
                        <i class="fa-solid fa-shield-halved text-white text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-bold text-white mb-3 font-modern">Ensure Quality</h3>
                    <p class="text-gray-400 text-sm leading-relaxed">Confident and reliable resource showing real-world tech knowledge with great experience.</p>
                </div>
            </div>
        </div>

        <!-- Why Choose TechNavi Section -->
        <div class="glass-card rounded-3xl p-8 md:p-10 mb-12 animate-slide-up hover:shadow-2xl hover:shadow-purple-500/20 transition-all duration-500" style="animation-delay: 0.7s;">
            <div class="flex items-center gap-3 mb-6">
                <div class="w-12 h-12 bg-gradient-to-br from-purple-400 to-pink-600 rounded-xl flex items-center justify-center">
                    <i class="fa-solid fa-star text-white text-xl"></i>
                </div>
                <h2 class="text-3xl md:text-4xl font-extrabold text-white tracking-wide font-modern uppercase">
                    Why Choose TechNavi
                </h2>
            </div>
            
            <div class="h-1 w-full bg-gradient-to-r from-purple-500/50 via-pink-500/50 to-transparent mb-8 rounded-full"></div>

            <div class="grid md:grid-cols-2 gap-6">
                <!-- Beginner-Friendly -->
                <div class="bg-slate-800/40 rounded-2xl p-6 border border-cyan-500/20 hover:border-cyan-500/50 transition-all duration-300 group">
                    <div class="flex items-start gap-4">
                        <div class="w-12 h-12 bg-cyan-500/20 rounded-xl flex items-center justify-center flex-shrink-0 group-hover:scale-110 transition-transform">
                            <i class="fa-solid fa-graduation-cap text-cyan-400 text-xl"></i>
                        </div>
                        <div>
                            <h3 class="text-xl font-bold text-white mb-2 font-modern">Beginner-Friendly</h3>
                            <p class="text-gray-400 text-sm leading-relaxed">Clear guides and visuals to simplify complex tech for newcomers.</p>
                        </div>
                    </div>
                </div>

                <!-- Stay Updated -->
                <div class="bg-slate-800/40 rounded-2xl p-6 border border-blue-500/20 hover:border-blue-500/50 transition-all duration-300 group">
                    <div class="flex items-start gap-4">
                        <div class="w-12 h-12 bg-blue-500/20 rounded-xl flex items-center justify-center flex-shrink-0 group-hover:scale-110 transition-transform">
                            <i class="fa-solid fa-newspaper text-blue-400 text-xl"></i>
                        </div>
                        <div>
                            <h3 class="text-xl font-bold text-white mb-2 font-modern">Stay Updated</h3>
                            <p class="text-gray-400 text-sm leading-relaxed">We break down the latest out of new shiny tech for you.</p>
                        </div>
                    </div>
                </div>

                <!-- Simplify Upgrades -->
                <div class="bg-slate-800/40 rounded-2xl p-6 border border-purple-500/20 hover:border-purple-500/50 transition-all duration-300 group">
                    <div class="flex items-start gap-4">
                        <div class="w-12 h-12 bg-purple-500/20 rounded-xl flex items-center justify-center flex-shrink-0 group-hover:scale-110 transition-transform">
                            <i class="fa-solid fa-wrench text-purple-400 text-xl"></i>
                        </div>
                        <div>
                            <h3 class="text-xl font-bold text-white mb-2 font-modern">Simplify Upgrades</h3>
                            <p class="text-gray-400 text-sm leading-relaxed">We make upgrading your system less confusing with straightforward boundaries guides.</p>
                        </div>
                    </div>
                </div>

                <!-- Ensure Quality -->
                <div class="bg-slate-800/40 rounded-2xl p-6 border border-teal-500/20 hover:border-teal-500/50 transition-all duration-300 group">
                    <div class="flex items-start gap-4">
                        <div class="w-12 h-12 bg-teal-500/20 rounded-xl flex items-center justify-center flex-shrink-0 group-hover:scale-110 transition-transform">
                            <i class="fa-solid fa-certificate text-teal-400 text-xl"></i>
                        </div>
                        <div>
                            <h3 class="text-xl font-bold text-white mb-2 font-modern">Ensure Quality</h3>
                            <p class="text-gray-400 text-sm leading-relaxed">Confident and reliable resource showing real-world tech knowledge with great experience.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Closing Section -->
        <div class="text-center mb-12 animate-slide-up" style="animation-delay: 0.9s;">
            <div class="glass-card rounded-3xl p-10 md:p-12 hover:shadow-2xl hover:shadow-cyan-500/30 transition-all duration-500">
                <div class="flex justify-center mb-6">
                    <div class="w-20 h-20 bg-gradient-to-br from-cyan-400 to-blue-600 rounded-2xl flex items-center justify-center shadow-lg shadow-cyan-500/50 transform rotate-6">
                        <i class="fa-solid fa-compass text-white text-4xl"></i>
                    </div>
                </div>
                
                <h2 class="text-3xl md:text-4xl font-extrabold text-white mb-6 font-modern tracking-wide">
                    With TechNavi, you're never alone in your IT journey.
                </h2>
                
                <div class="h-1 w-32 mx-auto bg-gradient-to-r from-transparent via-cyan-400 to-transparent mb-6 rounded-full"></div>
                
                <div class="flex flex-col md:flex-row items-center justify-center gap-4 md:gap-8">
                    <div class="flex items-center gap-3 px-6 py-3 bg-gradient-to-r from-cyan-500/20 to-blue-500/20 rounded-full border border-cyan-500/30">
                        <i class="fa-solid fa-users text-cyan-400 text-xl"></i>
                        <span class="text-xl font-bold text-white font-modern">Join Us!</span>
                    </div>
                    
                    <div class="flex items-center gap-3 px-6 py-3 bg-gradient-to-r from-blue-500/20 to-purple-500/20 rounded-full border border-blue-500/30">
                        <i class="fa-solid fa-mountain text-blue-400 text-xl"></i>
                        <span class="text-xl font-bold text-white font-modern">Reach New Heights.</span>
                    </div>
                    
                    <div class="flex items-center gap-3 px-6 py-3 bg-gradient-to-r from-purple-500/20 to-pink-500/20 rounded-full border border-purple-500/30">
                        <i class="fa-solid fa-bolt text-purple-400 text-xl"></i>
                        <span class="text-xl font-bold text-white font-modern">Upgrade Fearlessly.</span>
                    </div>
                </div>
            </div>
        </div>
@endsection

@push('scripts')
<script>
    // Scroll animation observer
    const observerOptions = {
        threshold: 0.1,
        rootMargin: '0px 0px -50px 0px'
    };

    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.style.opacity = '1';
                entry.target.style.transform = 'translateY(0)';
            }
        });
    }, observerOptions);

    // Observe all sections
    document.addEventListener('DOMContentLoaded', () => {
        const sections = document.querySelectorAll('.glass-card, .glass-sub-card');
        sections.forEach(section => {
            section.style.opacity = '0';
            section.style.transform = 'translateY(30px)';
            section.style.transition = 'opacity 0.6s ease-out, transform 0.6s ease-out';
            observer.observe(section);
        });
    });
</script>
@endpush
