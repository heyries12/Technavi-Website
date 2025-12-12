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
        
        .role-btn {
            background: rgba(255, 255, 255, 0.9);
            color: #0f172a;
            transition: all 0.2s ease;
            border: 1px solid rgba(255, 255, 255, 1);
        }

        .role-btn:hover {
            background: white;
            transform: translateY(-2px);
            box-shadow: 0 10px 20px -5px rgba(0, 0, 0, 0.2);
        }

        .role-btn:active {
            transform: translateY(0);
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
    <!-- Back Arrow (Absolute Position) -->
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
        
        <!-- Subtle Divider -->
        <div class="w-full h-px bg-gradient-to-r from-transparent via-white/20 to-transparent mb-8"></div>

        <div class="text-center space-y-2">
            <h2 class="text-3xl font-semibold text-white tracking-tight">Create an account</h2>
            <p class="text-slate-400 text-sm">Select your role to continue registration</p>
        </div>
    </div>

    <!-- Role Selection Buttons -->
    <form method="POST" class="space-y-4 relative z-10 w-full px-4">
        @csrf
        
        <button type="submit" name="role" value="student"
            class="role-btn w-full rounded-lg py-3.5 font-semibold text-sm tracking-wide shadow-lg flex items-center justify-center gap-2 group">
            Student
            <svg class="w-4 h-4 text-slate-400 group-hover:text-blue-600 transition-colors opacity-0 group-hover:opacity-100 absolute right-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
            </svg>
        </button>

        <button type="submit" name="role" value="professional"
            class="role-btn w-full rounded-lg py-3.5 font-semibold text-sm tracking-wide shadow-lg flex items-center justify-center gap-2 group">
            IT Professional
            <svg class="w-4 h-4 text-slate-400 group-hover:text-blue-600 transition-colors opacity-0 group-hover:opacity-100 absolute right-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
            </svg>
        </button>
        
        @error('role')
            <p class="text-red-400 text-xs text-center mt-2">{{ $message }}</p>
        @enderror
    </form>

    <!-- Footer Lines -->
    <div class="mt-12 flex items-center justify-center gap-4 opacity-50">
        <div class="h-px w-12 bg-gradient-to-r from-transparent to-white/30"></div>
        <div class="w-1.5 h-1.5 rounded-full bg-white/30"></div>
        <div class="h-px w-12 bg-gradient-to-l from-transparent to-white/30"></div>
    </div>
</main>

@include('components.copyright')
@endsection