@extends('layouts.app')

@section('content')
<link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;700;900&display=swap" rel="stylesheet">

<style>
    .font-modern {
        font-family: 'Montserrat', sans-serif;
    }
</style>

<div class="min-h-screen w-full bg-slate-800 relative overflow-hidden flex flex-col font-sans selection:bg-cyan-500 selection:text-white">

    <!-- Ambient Background Lighting -->
    <div class="ambient-light bg-blue-500 w-[500px] h-[500px] -top-24 -left-24" style="animation-delay: 0s;"></div>
    <div class="ambient-light bg-teal-400 w-[600px] h-[600px] -bottom-24 -right-24" style="animation-delay: 2s;"></div>
    <div class="ambient-light bg-indigo-500 w-[800px] h-[400px] top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 opacity-20"></div>

    <!-- Main Content -->
    <main class="flex-grow flex flex-col items-center justify-center relative z-10 p-4 pb-20 pt-24">
        <div class="w-full max-w-4xl animate-slide-up">
            <!-- Page Header -->
            <div class="text-center mb-8">
                <div class="flex items-center justify-center gap-4 mb-4">
                    <div class="w-16 h-16 bg-gradient-to-br from-cyan-400 to-blue-600 rounded-2xl flex items-center justify-center shadow-lg shadow-cyan-500/30 transform -rotate-12">
                        <svg width="40" height="40" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M12 15c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0-6c1.1 0 2 .9 2 2s-.9 2-2 2-2-.9-2-2 .9-2 2-2zm0-6c-4.42 0-8 3.58-8 8 0 1.95.7 3.73 1.87 5.13l-1.42 1.42C3.12 15.97 2 13.63 2 11c0-5.52 4.48-10 10-10s10 4.48 10 10c0 2.63-1.12 4.97-2.87 6.63l-1.42-1.42C18.3 14.73 19 12.95 19 11c0-4.42-3.58-8-8-8z" fill="white"/>
                        </svg>
                    </div>
                    <h1 class="text-4xl md:text-6xl font-semibold text-white tracking-tight font-modern">
                        User Settings
                    </h1>
                </div>
                <p class="text-base md:text-lg text-cyan-400 font-medium tracking-wide font-modern">
                    Manage Your Account and Profile Information
                </p>
            </div>

            <!-- Success/Error Messages -->
            @if(session('success'))
                <div class="mb-6 glass-pill rounded-2xl p-4 bg-green-500/20 border border-green-400/30">
                    <div class="flex items-center gap-3">
                        <svg class="w-6 h-6 text-green-400 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        <p class="text-green-100 font-medium">{{ session('success') }}</p>
                    </div>
                </div>
            @endif

            @if(session('error'))
                <div class="mb-6 glass-pill rounded-2xl p-4 bg-red-500/20 border border-red-400/30">
                    <div class="flex items-center gap-3">
                        <svg class="w-6 h-6 text-red-400 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        <p class="text-red-100 font-medium">{{ session('error') }}</p>
                    </div>
                </div>
            @endif

            <form method="POST" action="{{ route('settings.update') }}" class="space-y-6">
                @csrf

                <!-- Account Settings Section -->
                <div class="glass-pill rounded-3xl p-8 md:p-10 space-y-6">
                    <div class="flex items-center gap-3 mb-6">
                        <svg class="w-6 h-6 text-cyan-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                        </svg>
                        <h2 class="text-2xl font-bold text-white font-modern">Account Settings</h2>
                    </div>

                    <div class="space-y-4">
                        <!-- Name -->
                        <div>
                            <label class="text-xs font-semibold text-slate-300 uppercase block mb-2">Full Name</label>
                            <input type="text" name="name" value="{{ old('name', $user->name) }}" required
                                   class="w-full glass-pill px-4 py-3 rounded-xl text-slate-800 font-medium placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-cyan-500 transition-all @error('name') border-2 border-red-500 @enderror">
                            @error('name')
                                <p class="mt-2 text-sm text-red-400">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Email -->
                        <div>
                            <label class="text-xs font-semibold text-slate-300 uppercase block mb-2">Email Address</label>
                            <input type="email" name="email" value="{{ old('email', $user->email) }}" required
                                   class="w-full glass-pill px-4 py-3 rounded-xl text-slate-800 font-medium placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-cyan-500 transition-all @error('email') border-2 border-red-500 @enderror">
                            @error('email')
                                <p class="mt-2 text-sm text-red-400">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Password Change -->
                        <div class="pt-4 border-t border-slate-600">
                            <label class="text-xs font-semibold text-slate-300 uppercase block mb-2">Change Password (Optional)</label>
                            <div class="space-y-3">
                                <input type="password" name="password" placeholder="New password (leave blank to keep current)"
                                       class="w-full glass-pill px-4 py-3 rounded-xl text-slate-800 font-medium placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-cyan-500 transition-all @error('password') border-2 border-red-500 @enderror">
                                <input type="password" name="password_confirmation" placeholder="Confirm new password"
                                       class="w-full glass-pill px-4 py-3 rounded-xl text-slate-800 font-medium placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-cyan-500 transition-all">
                            </div>
                            @error('password')
                                <p class="mt-2 text-sm text-red-400">{{ $message }}</p>
                            @enderror
                            <p class="mt-2 text-xs text-slate-400">Password must be at least 8 characters long</p>
                        </div>
                    </div>
                </div>

                <!-- Profile Information Section -->
                <div class="glass-pill rounded-3xl p-8 md:p-10 space-y-6">
                    <div class="flex items-center gap-3 mb-6">
                        <svg class="w-6 h-6 text-cyan-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5.121 17.804A13.937 13.937 0 0112 16c2.5 0 4.847.655 6.879 1.804M15 10a3 3 0 11-6 0 3 3 0 016 0zm6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        <h2 class="text-2xl font-bold text-white font-modern">Profile Information</h2>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <!-- Profession -->
                        <div>
                            <label class="text-xs font-semibold text-slate-300 uppercase block mb-2">Profession/Title</label>
                            <input type="text" name="profession" value="{{ old('profession') }}" placeholder="e.g., Tech Enthusiast, PC Builder"
                                   class="w-full glass-pill px-4 py-3 rounded-xl text-slate-800 font-medium placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-cyan-500 transition-all @error('profession') border-2 border-red-500 @enderror">
                            @error('profession')
                                <p class="mt-2 text-sm text-red-400">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Location -->
                        <div>
                            <label class="text-xs font-semibold text-slate-300 uppercase block mb-2">Location</label>
                            <input type="text" name="location" value="{{ old('location', $user->phone) }}" placeholder="City, State/Country"
                                   class="w-full glass-pill px-4 py-3 rounded-xl text-slate-800 font-medium placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-cyan-500 transition-all @error('location') border-2 border-red-500 @enderror">
                            @error('location')
                                <p class="mt-2 text-sm text-red-400">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Role/Specialization -->
                        <div>
                            <label class="text-xs font-semibold text-slate-300 uppercase block mb-2">Role/Specialization</label>
                            <input type="text" name="role" value="{{ old('role', $user->role) }}" placeholder="e.g., IT Professional, Student"
                                   class="w-full glass-pill px-4 py-3 rounded-xl text-slate-800 font-medium placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-cyan-500 transition-all @error('role') border-2 border-red-500 @enderror">
                            @error('role')
                                <p class="mt-2 text-sm text-red-400">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Age -->
                        <div>
                            <label class="text-xs font-semibold text-slate-300 uppercase block mb-2">Age</label>
                            <input type="number" name="age" value="{{ old('age') }}" placeholder="Enter your age" min="13" max="120"
                                   class="w-full glass-pill px-4 py-3 rounded-xl text-slate-800 font-medium placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-cyan-500 transition-all @error('age') border-2 border-red-500 @enderror">
                            @error('age')
                                <p class="mt-2 text-sm text-red-400">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <!-- About Me -->
                    <div class="pt-4">
                        <label class="text-xs font-semibold text-slate-300 uppercase block mb-2">About Me</label>
                        <textarea name="about" rows="4" placeholder="Tell us about yourself, your interests in PC building, experience, or anything you'd like to share..."
                                  class="w-full glass-pill px-4 py-3 rounded-xl text-slate-800 placeholder-slate-400 leading-relaxed resize-none focus:outline-none focus:ring-2 focus:ring-cyan-500 transition-all @error('about') border-2 border-red-500 @enderror">{{ old('about', $user->bio) }}</textarea>
                        @error('about')
                            <p class="mt-2 text-sm text-red-400">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Expertise -->
                    <div>
                        <label class="text-xs font-semibold text-slate-300 uppercase block mb-2">Areas of Expertise</label>
                        <p class="text-xs text-slate-400 mb-2">Enter your areas of expertise separated by commas</p>
                        <input type="text" name="expertise" value="{{ old('expertise') }}" placeholder="Gaming PCs, Graphics Cards, CPU Selection, Cooling Systems"
                               class="w-full glass-pill px-4 py-3 rounded-xl text-slate-800 font-medium placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-cyan-500 transition-all @error('expertise') border-2 border-red-500 @enderror">
                        @error('expertise')
                            <p class="mt-2 text-sm text-red-400">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <!-- Preferences Section (Placeholder) -->
                <div class="glass-pill rounded-3xl p-8 md:p-10 space-y-6">
                    <div class="flex items-center gap-3 mb-6">
                        <svg class="w-6 h-6 text-cyan-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                        </svg>
                        <h2 class="text-2xl font-bold text-white font-modern">Preferences</h2>
                    </div>

                    <div class="text-center py-8">
                        <svg class="w-16 h-16 text-slate-500 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                        </svg>
                        <p class="text-slate-400 text-lg">More preferences coming soon!</p>
                        <p class="text-slate-500 text-sm mt-2">Notifications, Theme, Language, and more...</p>
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="flex gap-4">
                    <button type="submit" class="flex-1 bg-gradient-to-r from-cyan-500 to-blue-600 text-white font-bold py-4 px-6 rounded-xl hover:shadow-lg hover:shadow-cyan-500/50 hover:scale-105 transition-all">
                        Save Changes
                    </button>
                    <a href="{{ route('home.page') }}" class="flex-1 glass-pill text-white font-bold py-4 px-6 rounded-xl hover:bg-white/20 transition-all text-center">
                        Cancel
                    </a>
                </div>
            </form>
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