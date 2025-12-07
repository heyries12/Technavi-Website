@extends('layouts.app')

@section('content')
<link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;700;900&display=swap" rel="stylesheet">

<style>
    .font-modern {
        font-family: 'Montserrat', sans-serif;
    }
</style>

<div class="min-h-screen w-full bg-slate-800 relative overflow-hidden flex flex-col font-sans selection:bg-cyan-500 selection:text-white">

    <!-- 1. Ambient Background Lighting -->
    <div class="ambient-light bg-blue-500 w-[500px] h-[500px] -top-24 -left-24" style="animation-delay: 0s;"></div>
    <div class="ambient-light bg-teal-400 w-[600px] h-[600px] -bottom-24 -right-24" style="animation-delay: 2s;"></div>
    <div class="ambient-light bg-indigo-500 w-[800px] h-[400px] top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 opacity-20"></div>

    <!-- Main Content (Profile Card) -->
    <main class="flex-grow flex flex-col items-center justify-center relative z-10 p-4 pb-20 pt-24">
        <div class="w-full max-w-2xl animate-slide-up">
            <!-- Page Header -->
            <div class="text-center mb-8">
                <div class="flex items-center justify-center gap-4 mb-4">
                    <div class="w-16 h-16 bg-gradient-to-br from-cyan-400 to-blue-600 rounded-2xl flex items-center justify-center shadow-lg shadow-cyan-500/30 transform -rotate-12">
                        <svg width="40" height="40" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" fill="white" clip-rule="evenodd"/>
                        </svg>
                    </div>
                    <h1 class="text-4xl md:text-6xl font-semibold text-white tracking-tight font-modern">
                        Set Up Profile
                    </h1>
                </div>
                <p class="text-base md:text-lg text-cyan-400 font-medium tracking-wide font-modern">
                    Complete Your Profile Information
                </p>
                <!-- Current Logged-in User Display -->
                <div class="mt-4 inline-flex items-center gap-2 glass-pill px-6 py-3 rounded-full">
                    <svg class="w-5 h-5 text-cyan-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5.121 17.804A13.937 13.937 0 0112 16c2.5 0 4.847.655 6.879 1.804M15 10a3 3 0 11-6 0 3 3 0 016 0zm6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    <span class="text-sm font-semibold text-slate-700">Logged in as:</span>
                    <span class="text-sm font-bold text-slate-800">{{ auth()->user()->username ?? session('username') ?? 'Guest' }}</span>
                </div>
            </div>

            <!-- Profile Card -->
            <div class="glass-pill rounded-3xl p-8 md:p-12 space-y-6">

                <!-- User Avatar and Name Form -->
                <form method="POST" action="/profile/update" class="space-y-6">
                    @csrf
                    
                    <div class="flex flex-col items-center space-y-4">
                        <div class="relative">
                            <div class="w-32 h-32 bg-gradient-to-br from-cyan-400 to-blue-600 rounded-full flex items-center justify-center shadow-lg shadow-cyan-500/30">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-16 w-16 text-white" viewBox="0 0 20 20" fill="currentColor">
                                    <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd" />
                                </svg>
                            </div>
                            <button type="button" class="absolute bottom-2 right-2 w-8 h-8 bg-white rounded-full shadow-md flex items-center justify-center hover:bg-slate-100 transition-colors">
                                <svg class="w-4 h-4 text-slate-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"></path>
                                </svg>
                            </button>
                        </div>
                        
                        <div class="w-full space-y-3">
                            <div>
                                <label class="text-xs font-semibold text-slate-500 uppercase block mb-2">Full Name</label>
                                <input type="text" name="name" placeholder="Enter your full name"
                                       class="w-full glass-pill px-4 py-3 rounded-xl text-slate-800 font-medium placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-cyan-500 transition-all">
                            </div>
                            <div>
                                <label class="text-xs font-semibold text-slate-500 uppercase block mb-2">Profession/Title</label>
                                <input type="text" name="profession" placeholder="e.g., Tech Enthusiast, PC Builder"
                                       class="w-full glass-pill px-4 py-3 rounded-xl text-slate-800 font-medium placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-cyan-500 transition-all">
                            </div>
                        </div>
                    </div>

                    <!-- User Info Section -->
                    <div class="space-y-4 pt-6 border-t border-slate-200">
                        <div class="flex items-start gap-3">
                            <svg class="w-5 h-5 text-cyan-500 mt-3 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                            </svg>
                            <div class="flex-1">
                                <label class="text-xs font-semibold text-slate-500 uppercase block mb-2">Username</label>
                                <input type="text" name="username" readonly
                                       value="{{ session('username') ?? '' }}"
                                       placeholder="Username from signup"
                                       class="w-full glass-pill px-4 py-3 rounded-xl text-slate-800 font-medium placeholder-slate-400 bg-slate-50 cursor-not-allowed">
                            </div>
                        </div>

                        <div class="flex items-start gap-3">
                            <svg class="w-5 h-5 text-cyan-500 mt-3 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                            </svg>
                            <div class="flex-1">
                                <label class="text-xs font-semibold text-slate-500 uppercase block mb-2">Email</label>
                                <input type="email" name="email" readonly
                                       value="{{ session('email') ?? '' }}"
                                       placeholder="Email from signup"
                                       class="w-full glass-pill px-4 py-3 rounded-xl text-slate-800 font-medium placeholder-slate-400 bg-slate-50 cursor-not-allowed">
                            </div>
                        </div>

                        <div class="flex items-start gap-3">
                            <svg class="w-5 h-5 text-cyan-500 mt-3 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                            </svg>
                            <div class="flex-1">
                                <label class="text-xs font-semibold text-slate-500 uppercase block mb-2">Location</label>
                                <input type="text" name="location" placeholder="Enter your city, state/country"
                                       class="w-full glass-pill px-4 py-3 rounded-xl text-slate-800 font-medium placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-cyan-500 transition-all">
                            </div>
                        </div>

                        <div class="flex items-start gap-3">
                            <svg class="w-5 h-5 text-cyan-500 mt-3 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                            </svg>
                            <div class="flex-1">
                                <label class="text-xs font-semibold text-slate-500 uppercase block mb-2">Role/Specialization</label>
                                <input type="text" name="role" placeholder="e.g., IT Professional, Student"
                                       class="w-full glass-pill px-4 py-3 rounded-xl text-slate-800 font-medium placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-cyan-500 transition-all">
                            </div>
                        </div>

                        <div class="flex items-start gap-3">
                            <svg class="w-5 h-5 text-cyan-500 mt-3 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                            </svg>
                            <div class="flex-1">
                                <label class="text-xs font-semibold text-slate-500 uppercase block mb-2">Age</label>
                                <input type="number" name="age" placeholder="Enter your age" min="13" max="120"
                                       class="w-full glass-pill px-4 py-3 rounded-xl text-slate-800 font-medium placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-cyan-500 transition-all">
                            </div>
                        </div>
                    </div>

                    <!-- Description Section -->
                    <div class="space-y-3 pt-6 border-t border-slate-200">
                        <label class="text-lg font-bold text-slate-800 block">About Me</label>
                        <textarea name="description" rows="4" placeholder="Tell us about yourself, your interests in PC building, experience, or anything you'd like to share..."
                                  class="w-full glass-pill px-4 py-3 rounded-xl text-slate-700 placeholder-slate-400 leading-relaxed resize-none focus:outline-none focus:ring-2 focus:ring-cyan-500 transition-all"></textarea>
                    </div>

                    <!-- Skills/Expertise Section -->
                    <div class="space-y-3 pt-6 border-t border-slate-200">
                        <label class="text-lg font-bold text-slate-800 block">Areas of Expertise</label>
                        <p class="text-xs text-slate-500 mb-3">Enter your areas of expertise separated by commas (e.g., Gaming PCs, Graphics Cards, CPU Selection)</p>
                        <input type="text" name="expertise" placeholder="Gaming PCs, Graphics Cards, CPU Selection, Cooling Systems"
                               class="w-full glass-pill px-4 py-3 rounded-xl text-slate-800 font-medium placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-cyan-500 transition-all">
                    </div>

                    <!-- Action Buttons -->
                    <div class="flex gap-4 pt-6">
                        <button type="submit" class="flex-1 bg-gradient-to-r from-cyan-500 to-blue-600 text-white font-bold py-3 px-6 rounded-xl hover:shadow-lg hover:scale-105 transition-all">
                            Save Profile
                        </button>
                        <button type="button" class="flex-1 glass-pill text-slate-700 font-bold py-3 px-6 rounded-xl hover:bg-white transition-all">
                            Cancel
                        </button>
                    </div>
                </form>

                <!-- Account Switching Section -->
                <div class="mt-8 pt-8 border-t border-slate-200">
                    <div class="flex items-start gap-3 mb-4">
                        <svg class="w-6 h-6 text-slate-600 mt-1 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"></path>
                        </svg>
                        <div class="flex-1">
                            <h3 class="text-lg font-bold text-slate-800 mb-2">Switch Account</h3>
                            <p class="text-sm text-slate-600 mb-4">
                                Need to log in with a different account? Click the button below to log out and return to the login page.
                            </p>
                            <form method="POST" action="{{ route('logout') }}" onsubmit="return confirm('Are you sure you want to switch accounts? Make sure to save any changes first.');">
                                @csrf
                                <button type="submit" class="inline-flex items-center gap-2 bg-gradient-to-r from-slate-600 to-slate-700 text-white font-bold py-3 px-6 rounded-xl hover:shadow-lg hover:scale-105 transition-all">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path>
                                    </svg>
                                    Log in to Another Account
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <!-- Decorative Bottom Lines -->
    <div class="absolute bottom-16 left-0 w-1/3 md:w-1/4 space-y-6 opacity-60 pointer-events-none hidden md:block">
        <div class="tech-line w-1/2 ml-8"></div>
        <div class="tech-line w-3/4 ml-8"></div>
        <div class="tech-line w-full ml-8"></div>
    </div>
    <div class="absolute bottom-16 right-0 w-1/3 md:w-1/4 space-y-6 opacity-60 pointer-events-none flex flex-col items-end hidden md:flex">
        <div class="tech-line w-1/2 mr-8"></div>
        <div class="tech-line w-3/4 mr-8"></div>
        <div class="tech-line w-full mr-8"></div>
    </div>

</div>
@endsection