@extends('layouts.app')

@section('wrapper-class', 'bg-slate-900 min-h-screen flex items-center justify-center p-4 overflow-hidden relative selection:bg-cyan-500 selection:text-white')

@section('ambient-lights')
<div class="ambient-light bg-blue-500 w-[500px] h-[500px] -top-24 -left-24" style="animation-delay: 0s;"></div>
<div class="ambient-light bg-teal-400 w-[600px] h-[600px] -bottom-24 -right-24" style="animation-delay: 2s;"></div>
<div class="ambient-light bg-indigo-500 w-[800px] h-[400px] top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 opacity-20"></div>
@endsection

@section('main-class', '')

@section('content')
<main class="glass-card w-full max-w-[420px] rounded-3xl p-8 md:p-10 relative overflow-hidden group">
    <div class="absolute inset-0 bg-gradient-to-tr from-white/5 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-700 pointer-events-none">
    </div>

    <!-- Logo Section -->
    <div class="flex flex-col items-center mb-8 relative z-10">
        <div class="flex items-center gap-3 mb-6">
            <x-logo />
        </div>

        <!-- Subtle Divider with nice spacing -->
        <div class="w-full h-px bg-gradient-to-r from-transparent via-white/20 to-transparent mb-8"></div>

        <div class="text-center space-y-2">
            <h2 class="text-3xl font-semibold text-white tracking-tight">Log in</h2>
            <p class="text-slate-400 text-sm">Welcome back! Enter your credentials to continue</p>
        </div>
    </div>

    <!-- Form Section -->
    <form action="{{ route('login.submit') }}" method="POST" class="space-y-5 relative z-10">
        @csrf

        <div class="space-y-1.5">
            <label for="email" class="block text-xs font-medium text-slate-300 ml-1 uppercase tracking-wider">Username or Email</label>
            <div class="relative group/input">
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                    <svg class="h-5 w-5 text-slate-500 group-focus-within/input:text-cyan-400 transition-colors"
                        xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                        <path d="M2.003 5.884L10 9.882l7.997-3.998A2 2 0 0016 4H4a2 2 0 00-1.997 1.884z" />
                        <path d="M18 8.118l-8 4-8-4V14a2 2 0 002 2h12a2 2 0 002-2V8.118z" />
                    </svg>
                </div>
                <input type="text" id="email" name="email" placeholder="your@email.com" value="{{ old('email') }}"
                    class="input-glass w-full rounded-xl py-3.5 pl-10 pr-4 placeholder-slate-500 text-white focus:ring-0 sm:text-sm">
            </div>
            @error('email')
                <p class="text-red-400 text-xs ml-1 mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div class="space-y-1.5">
            <label for="password" class="block text-xs font-medium text-slate-300 ml-1 uppercase tracking-wider">Password</label>
            <div class="relative group/input">
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                    <svg class="h-5 w-5 text-slate-500 group-focus-within/input:text-cyan-400 transition-colors"
                        xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M5 9V7a5 5 0 0110 0v2a2 2 0 012 2v5a2 2 0 01-2 2H5a2 2 0 01-2-2v-5a2 2 0 012-2zm8-2v2H7V7a3 3 0 016 0z"
                            clip-rule="evenodd" />
                    </svg>
                </div>
                <input type="password" id="password" name="password" placeholder="••••••••" 
                    class="input-glass w-full rounded-xl py-3.5 pl-10 pr-4 placeholder-slate-500 text-white focus:ring-0 sm:text-sm">
            </div>
            @error('password')
                <p class="text-red-400 text-xs ml-1 mt-1">{{ $message }}</p>
            @enderror
        </div>

        <button type="submit"
            class="w-full group relative overflow-hidden rounded-xl bg-gradient-to-r from-blue-600 to-cyan-400 p-px focus:outline-none focus:ring-4 focus:ring-cyan-500/30 transition-shadow">
            <div class="relative bg-transparent h-full w-full rounded-[11px] py-3.5 transition-all group-hover:bg-white/5">
                <span class="relative flex items-center justify-center gap-2 font-semibold text-white tracking-wide">
                    LOG IN
                    <svg class="w-4 h-4 transition-transform group-hover:translate-x-1" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M14 5l7 7m0 0l-7 7m7-7H3" />
                    </svg>
                </span>
            </div>
        </button>
    </form>

    <!-- Sign Up Link -->
    <div class="mt-6 text-center relative z-10">
        <p class="text-slate-400 text-sm">
            Don't have an account?
            <a href="{{ route('signup.step1') }}" class="text-cyan-400 hover:text-cyan-300 font-medium transition-colors duration-200 ml-1">
                Sign up
            </a>
        </p>
    </div>

    <!-- Footer Lines -->
    <div class="mt-8 flex items-center justify-center gap-4 opacity-50">
        <div class="h-px w-12 bg-gradient-to-r from-transparent to-white/30"></div>
        <div class="w-1.5 h-1.5 rounded-full bg-white/30"></div>
        <div class="h-px w-12 bg-gradient-to-l from-transparent to-white/30"></div>
    </div>
</main>

@include('components.copyright')
@endsection