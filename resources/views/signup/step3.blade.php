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
    <!-- Logo Section -->
    <div class="flex flex-col items-center mb-8 relative z-10">
        <div class="flex items-center gap-3 mb-6">
            <x-logo />
        </div>
        
        <!-- Top Divider -->
        <div class="w-full flex items-center justify-center gap-4 mb-8">
            <div class="h-px w-16 bg-gradient-to-r from-transparent to-white/40"></div>
            <div class="h-px w-16 bg-gradient-to-l from-transparent to-white/40"></div>
        </div>

        <div class="text-center space-y-2">
            <h2 class="text-3xl font-semibold text-white tracking-tight">Create an account</h2>
            <p class="text-slate-300 text-sm opacity-90">Enter your name to sign up for this website</p>
        </div>
    </div>

   
    <form action="{{ route('signup.process3') }}" method="POST" class="space-y-5 relative z-10">
        @csrf

        <div class="relative group/input">
            <input type="text" id="student_name" name="student_name" placeholder="Enter full name here..." 
                value="{{ old('student_name') }}"
                class="input-glass w-full rounded-md py-3 px-4 font-medium focus:ring-0 text-sm shadow-sm">
        </div>
        @error('student_name')
            <p class="text-red-400 text-xs ml-1">{{ $message }}</p>
        @enderror

       
        <button type="submit" 
            class="w-full group relative overflow-hidden rounded-md bg-gradient-to-r from-blue-700 to-cyan-400 p-px focus:outline-none focus:ring-4 focus:ring-cyan-500/30 transition-shadow shadow-lg shadow-blue-500/20">
            <div class="relative bg-transparent h-full w-full py-3 transition-all group-hover:bg-white/5">
                <span class="relative flex items-center justify-center gap-2 font-bold text-white tracking-wider text-sm uppercase">
                    Sign Up
                </span>
            </div>
        </button>
    </form>

   
    <div class="mt-8 flex items-center justify-center gap-4 opacity-50">
        <div class="h-px w-16 bg-gradient-to-r from-transparent to-white/40"></div>
        <div class="w-1 h-1 rounded-full bg-white/40"></div>
        <div class="h-px w-16 bg-gradient-to-l from-transparent to-white/40"></div>
    </div>
</main>

@include('components.copyright')
@endsection