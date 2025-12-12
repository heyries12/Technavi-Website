@extends('layouts.app')

@php $hideNavbar = true; @endphp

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
        
        .ambient-light {
            position: absolute;
            border-radius: 50%;
            filter: blur(80px);
            opacity: 0.6;
            z-index: -1;
        }

        .home-btn {
            background: #ffffff;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
            transition: all 0.3s ease;
        }
        
        .home-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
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
    <div class="flex flex-col items-center mb-8 relative z-10 w-full mt-2">
        <div class="flex items-center gap-3 mb-8">
            <x-logo />
        </div>
        
        <!-- Top Divider -->
        <div class="w-full flex items-center justify-center gap-4 mb-8">
            <div class="h-px w-full bg-gradient-to-r from-transparent via-white/30 to-transparent"></div>
        </div>

        <!-- Success Content -->
        <div class="flex flex-col items-center justify-center space-y-6 w-full py-2 animate-pop-in">
            
            <!-- Verified Status Line -->
            <div class="flex items-center justify-center gap-3">
                <!-- Green Check Icon -->
                <div class="bg-green-500 rounded-full p-1 shadow-lg shadow-green-500/30">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-white" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd" />
                    </svg>
                </div>
                <h2 class="text-xl font-bold text-white tracking-wide italic">You are now verified</h2>
            </div>

            <!-- Thank you message -->
            <p class="text-white text-lg font-bold italic tracking-wide drop-shadow-md">
                Thanks For Choosing us!
            </p>

        </div>
    </div>

    <!-- Bottom Section (Divider + Home Icon) -->
    <div class="w-full relative flex flex-col items-center mt-auto">
        <!-- Bottom Divider -->
        <div class="h-px w-full bg-gradient-to-r from-transparent via-white/30 to-transparent mb-6"></div>
        
        <a href="{{ route('home.page') }}" class="home-btn group p-3 rounded-2xl cursor-pointer absolute -bottom-2">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-slate-700 group-hover:text-blue-600 transition-colors" viewBox="0 0 20 20" fill="currentColor">
                <path d="M10.707 2.293a1 1 0 00-1.414 0l-7 7a1 1 0 001.414 1.414L4 10.414V17a1 1 0 001 1h2a1 1 0 001-1v-2a1 1 0 011-1h2a1 1 0 011 1v2a1 1 0 001 1h2a1 1 0 001-1v-6.586l.293.293a1 1 0 001.414-1.414l-7-7z" />
            </svg>
        </a>
    </div>
</main>

@include('components.copyright')
@endsection