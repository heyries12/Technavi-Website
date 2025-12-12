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
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);
        }
        
        .input-glass {
            background: rgba(255, 255, 255, 0.9);
            border: 1px solid rgba(255, 255, 255, 0.1);
            color: #1e293b;
            transition: all 0.3s ease;
        }

        .input-glass::placeholder {
            color: #64748b;
        }

        .input-glass:focus {
            background: #ffffff;
            border-color: rgba(14, 165, 233, 0.5);
            outline: none;
            box-shadow: 0 0 0 4px rgba(14, 165, 233, 0.1);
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
    <!-- Back Arrow -->
    <button onclick="history.back()" class="absolute top-8 left-8 text-slate-300 hover:text-white transition-colors group/back">
        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 transform group-hover/back:-translate-x-1 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
        </svg>
    </button>

    <!-- Logo Section -->
    <div class="flex flex-col items-center mb-8 relative z-10">
        <div class="flex items-center gap-3 mb-6">
            <x-logo />
        </div>
        
        <!-- Divider -->
        <div class="w-full h-px bg-gradient-to-r from-transparent via-white/20 to-transparent mb-8"></div>

        <div class="text-center space-y-2">
            <h2 class="text-3xl font-semibold text-white tracking-tight">Create an account</h2>
            <p class="text-slate-300 text-sm max-w-[280px] mx-auto leading-relaxed">Enter your name and password to sign up for this website</p>
        </div>
    </div>

    <!-- Form Section -->
    <form action="{{ route('signup.process4') }}" method="POST" class="space-y-4 relative z-10">
        @csrf
        
        <!-- Name Input -->
        <div class="relative group/input">
            <input type="text" id="professional_name" name="professional_name" placeholder="Enter your name..."
                value="{{ old('professional_name') }}"
                class="input-glass w-full rounded-lg py-3 px-4 font-medium focus:ring-0 text-sm shadow-sm">
        </div>
        @error('professional_name')
            <p class="text-red-400 text-xs ml-1">{{ $message }}</p>
        @enderror

        <!-- Email Input -->
        <div class="relative group/input">
            <input type="email" id="professional_email" name="professional_email" placeholder="Enter your email..."
                value="{{ old('professional_email') }}"
                class="input-glass w-full rounded-lg py-3 px-4 font-medium focus:ring-0 text-sm shadow-sm">
        </div>
        @error('professional_email')
            <p class="text-red-400 text-xs ml-1">{{ $message }}</p>
        @enderror

        <!-- Password Input -->
        <div class="relative group/input">
            <input type="password" id="professional_password" name="professional_password" placeholder="Enter your password..."
                class="input-glass w-full rounded-lg py-3 px-4 font-medium focus:ring-0 text-sm shadow-sm">
        </div>
        @error('professional_password')
            <p class="text-red-400 text-xs ml-1">{{ $message }}</p>
        @enderror

        <!-- Next Button -->
        <button type="submit" 
            class="w-full group relative overflow-hidden rounded-lg bg-gradient-to-r from-blue-700 to-cyan-500 p-px focus:outline-none focus:ring-4 focus:ring-cyan-500/30 transition-shadow mt-2 shadow-lg shadow-blue-500/20">
            <div class="relative bg-transparent h-full w-full py-3 transition-all group-hover:bg-white/5">
                <span class="relative flex items-center justify-center gap-2 font-semibold text-white tracking-wide text-sm">
                    Next
                </span>
            </div>
        </button>
    </form>

    <!-- Footer Lines -->
    <div class="mt-10 flex items-center justify-center gap-4 opacity-50">
        <div class="h-px w-12 bg-gradient-to-r from-transparent to-white/30"></div>
        <div class="w-1.5 h-1.5 rounded-full bg-white/30"></div>
        <div class="h-px w-12 bg-gradient-to-l from-transparent to-white/30"></div>
    </div>
</main>

@include('components.copyright')
@endsection