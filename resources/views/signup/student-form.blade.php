@extends('layouts.app')

@section('wrapper-class', 'bg-slate-900 min-h-screen flex items-center justify-center p-4 overflow-hidden relative selection:bg-cyan-500 selection:text-white')

@section('ambient-lights')
<div class="ambient-light bg-blue-500 w-[500px] h-[500px] -top-24 -left-24" style="animation-delay: 0s;"></div>
<div class="ambient-light bg-teal-400 w-[600px] h-[600px] -bottom-24 -right-24" style="animation-delay: 2s;"></div>
<div class="ambient-light bg-indigo-500 w-[800px] h-[400px] top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 opacity-20"></div>
@endsection

@section('main-class', '')

@push('styles')
<style>
        .glass-card {
            background: rgba(255, 255, 255, 0.08);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);
        }
        
        .input-glass {
            background: #ffffff;
            border: 1px solid rgba(255, 255, 255, 0.5);
            color: #1e293b;
            transition: all 0.3s ease;
        }

        .input-glass:focus {
            background: #ffffff;
            border-color: #0ea5e9;
            outline: none;
            box-shadow: 0 0 0 4px rgba(14, 165, 233, 0.2);
        }
        
        .input-glass::placeholder {
            color: #94a3b8;
        }

        .ambient-light {
            position: absolute;
            border-radius: 50%;
            filter: blur(80px);
            opacity: 0.6;
            z-index: -1;
        }
</style>
@endpush

@section('content')
<main class="glass-card w-full max-w-[420px] rounded-3xl p-8 md:p-10 relative overflow-hidden group">
    <div class="absolute inset-0 bg-gradient-to-tr from-white/5 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-700 pointer-events-none">
    </div>

    <!-- Back Button -->
    <a href="{{ route('signup.step2') }}" class="absolute top-6 left-6 text-slate-300 hover:text-white transition-colors group/back">
        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 transform group-hover/back:-translate-x-1 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
        </svg>
    </a>

    <!-- Logo Section -->
    <div class="flex flex-col items-center mb-8 relative z-10">
        <div class="flex items-center gap-3 mb-6">
            <x-logo />
        </div>

        <!-- Subtle Divider with nice spacing -->
        <div class="w-full h-px bg-gradient-to-r from-transparent via-white/20 to-transparent mb-8"></div>

        <div class="text-center space-y-2">
            <h2 class="text-3xl font-semibold text-white tracking-tight">Create an account</h2>
            <p class="text-slate-400 text-sm">Student Registration</p>
        </div>
    </div>

    <!-- Form Section -->
    <form action="{{ route('signup.student.submit') }}" method="POST" class="space-y-5 relative z-10">
        @csrf

        <!-- Full Name -->
        <div class="space-y-1.5">
            <label for="name" class="block text-xs font-medium text-slate-300 ml-1 uppercase tracking-wider">Full Name</label>
            <div class="relative group/input">
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                    <svg class="h-5 w-5 text-slate-500 group-focus-within/input:text-cyan-400 transition-colors"
                        xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z"
                            clip-rule="evenodd" />
                    </svg>
                </div>
                <input type="text" id="name" name="name" placeholder="John Doe" value="{{ old('name') }}" required
                    class="input-glass w-full rounded-xl py-3.5 pl-10 pr-4 placeholder-slate-500 focus:ring-0 sm:text-sm">
            </div>
            @error('name')
                <p class="text-red-400 text-xs ml-1 mt-1">{{ $message }}</p>
            @enderror
        </div>

        <!-- Email -->
        <div class="space-y-1.5">
            <label for="email" class="block text-xs font-medium text-slate-300 ml-1 uppercase tracking-wider">Email Address</label>
            <div class="relative group/input">
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                    <svg class="h-5 w-5 text-slate-500 group-focus-within/input:text-cyan-400 transition-colors"
                        xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                        <path d="M2.003 5.884L10 9.882l7.997-3.998A2 2 0 0016 4H4a2 2 0 00-1.997 1.884z" />
                        <path d="M18 8.118l-8 4-8-4V14a2 2 0 002 2h12a2 2 0 002-2V8.118z" />
                    </svg>
                </div>
                <input type="email" id="email" name="email" placeholder="student@example.com" value="{{ old('email') }}" required
                    class="input-glass w-full rounded-xl py-3.5 pl-10 pr-4 placeholder-slate-500 focus:ring-0 sm:text-sm">
            </div>
            @error('email')
                <p class="text-red-400 text-xs ml-1 mt-1">{{ $message }}</p>
            @enderror
        </div>

        <!-- Course and Year -->
        <div class="space-y-1.5">
            <label for="course_year" class="block text-xs font-medium text-slate-300 ml-1 uppercase tracking-wider">Course and Year</label>
            <div class="relative group/input">
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                    <svg class="h-5 w-5 text-slate-500 group-focus-within/input:text-cyan-400 transition-colors"
                        xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                        <path d="M10.394 2.08a1 1 0 00-.788 0l-7 3a1 1 0 000 1.84L5.25 8.051a.999.999 0 01.356-.257l4-1.714a1 1 0 11.788 1.838L7.667 9.088l1.94.831a1 1 0 00.787 0l7-3a1 1 0 000-1.838l-7-3zM3.31 9.397L5 10.12v4.102a8.969 8.969 0 00-1.05-.174 1 1 0 01-.89-.89 11.115 11.115 0 01.25-3.762zM9.3 16.573A9.026 9.026 0 007 14.935v-3.957l1.818.78a3 3 0 002.364 0l5.508-2.361a11.026 11.026 0 01.25 3.762 1 1 0 01-.89.89 8.968 8.968 0 00-5.35 2.524 1 1 0 01-1.4 0zM6 18a1 1 0 001-1v-2.065a8.935 8.935 0 00-2-.712V17a1 1 0 001 1z" />
                    </svg>
                </div>
                <input type="text" id="course_year" name="course_year" placeholder="BS Computer Science - 3rd Year" value="{{ old('course_year') }}" required
                    class="input-glass w-full rounded-xl py-3.5 pl-10 pr-4 placeholder-slate-500 focus:ring-0 sm:text-sm">
            </div>
            @error('course_year')
                <p class="text-red-400 text-xs ml-1 mt-1">{{ $message }}</p>
            @enderror
        </div>

        <!-- Password -->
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
                <input type="password" id="password" name="password" placeholder="Min. 8 characters" required minlength="8"
                    class="input-glass w-full rounded-xl py-3.5 pl-10 pr-4 placeholder-slate-500 focus:ring-0 sm:text-sm">
            </div>
            @error('password')
                <p class="text-red-400 text-xs ml-1 mt-1">{{ $message }}</p>
            @enderror
        </div>

        <!-- Confirm Password -->
        <div class="space-y-1.5">
            <label for="password_confirmation" class="block text-xs font-medium text-slate-300 ml-1 uppercase tracking-wider">Confirm Password</label>
            <div class="relative group/input">
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                    <svg class="h-5 w-5 text-slate-500 group-focus-within/input:text-cyan-400 transition-colors"
                        xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M5 9V7a5 5 0 0110 0v2a2 2 0 012 2v5a2 2 0 01-2 2H5a2 2 0 01-2-2v-5a2 2 0 012-2zm8-2v2H7V7a3 3 0 016 0z"
                            clip-rule="evenodd" />
                    </svg>
                </div>
                <input type="password" id="password_confirmation" name="password_confirmation" placeholder="Re-enter your password" required minlength="8"
                    class="input-glass w-full rounded-xl py-3.5 pl-10 pr-4 placeholder-slate-500 focus:ring-0 sm:text-sm">
            </div>
            @error('password_confirmation')
                <p class="text-red-400 text-xs ml-1 mt-1">{{ $message }}</p>
            @enderror
        </div>

        <!-- Submit Button -->
        <button type="submit"
            class="w-full group relative overflow-hidden rounded-xl bg-gradient-to-r from-blue-600 to-cyan-400 p-px focus:outline-none focus:ring-4 focus:ring-cyan-500/30 transition-shadow">
            <div class="relative bg-transparent h-full w-full rounded-[11px] py-3.5 transition-all group-hover:bg-white/5">
                <span class="relative flex items-center justify-center gap-2 font-semibold text-white tracking-wide">
                    CREATE ACCOUNT
                    <svg class="w-4 h-4 transition-transform group-hover:translate-x-1" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M14 5l7 7m0 0l-7 7m7-7H3" />
                    </svg>
                </span>
            </div>
        </button>
    </form>

    <!-- Login Link -->
    <div class="mt-6 text-center relative z-10">
        <p class="text-slate-400 text-sm">
            Already have an account?
            <a href="{{ route('login') }}" class="text-cyan-400 hover:text-cyan-300 font-medium transition-colors duration-200 ml-1">
                Log in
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