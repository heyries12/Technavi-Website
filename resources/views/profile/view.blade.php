@extends('layouts.app')

@section('wrapper-class', 'min-h-screen w-full bg-slate-900 relative overflow-hidden flex flex-col font-sans selection:bg-cyan-500 selection:text-white')

@section('ambient-lights')
<div class="ambient-light bg-blue-500 w-[500px] h-[500px] -top-24 -left-24" style="animation-delay: 0s;"></div>
<div class="ambient-light bg-teal-400 w-[600px] h-[600px] -bottom-24 -right-24" style="animation-delay: 2s;"></div>
<div class="ambient-light bg-indigo-500 w-[800px] h-[400px] top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 opacity-20"></div>
@endsection

@section('main-class', 'flex-grow flex flex-col items-center justify-center relative z-10 p-4 pt-28 pb-20')

@push('styles')
<link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;700;900&display=swap" rel="stylesheet">
<style>
    .font-modern {
        font-family: 'Montserrat', sans-serif;
    }
    
    .profile-card {
        background: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(16px);
    }
    
    .info-item {
        background: rgba(241, 245, 249, 0.7);
        border: 1px solid rgba(148, 163, 184, 0.2);
    }
</style>
@endpush

@section('content')
        <div class="w-full max-w-6xl animate-slide-up">
            <!-- Page Header -->
            <div class="text-center mb-8">
                <div class="flex items-center justify-center gap-4 mb-4">
                    <div class="w-20 h-20 bg-gradient-to-br from-cyan-400 to-blue-600 rounded-2xl flex items-center justify-center shadow-lg shadow-cyan-500/30 transform -rotate-12">
                        <svg width="48" height="48" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" fill="white" clip-rule="evenodd"/>
                        </svg>
                    </div>
                    <h1 class="text-5xl md:text-7xl font-extrabold text-white tracking-tight font-modern">
                        Profile
                    </h1>
                </div>
                <p class="text-lg md:text-xl text-cyan-400 font-bold tracking-wider font-modern">
                    Your Personal Information
                </p>
            </div>

            <!-- Profile Card -->
            <div class="profile-card rounded-3xl p-8 md:p-12 space-y-8 shadow-2xl">
                
                <!-- Profile Header with Avatar -->
                <div class="flex flex-col md:flex-row items-center gap-6 pb-6 border-b-2 border-slate-200">
                    <div class="relative">
                        <div class="w-48 h-48 bg-gradient-to-br from-cyan-400 to-blue-600 rounded-full flex items-center justify-center shadow-lg shadow-cyan-500/30 overflow-hidden">
                            @if(auth()->user()->profile_image_url)
                                <img src="{{ auth()->user()->profile_image_url }}"
                                     alt="{{ auth()->user()->name }} profile picture"
                                     class="w-full h-full object-cover">
                            @else
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-24 w-24 text-white" viewBox="0 0 20 20" fill="currentColor">
                                    <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd" />
                                </svg>
                            @endif
                        </div>
                    </div>
                    <div class="flex-1 text-center md:text-left">
                        <h2 class="text-3xl font-bold text-slate-800 mb-2 font-modern">
                            {{ auth()->user()->name ?? 'User' }}
                        </h2>
                        <p class="text-lg text-cyan-600 font-semibold">
                            {{ auth()->user()->email ?? session('email') ?? 'No email set' }}
                        </p>
                    </div>
                    <div>
                        <a href="{{ route('profile.edit') }}" 
                           class="inline-flex items-center gap-2 bg-gradient-to-r from-cyan-500 to-blue-600 text-white font-bold py-3 px-6 rounded-xl hover:shadow-lg hover:scale-105 transition-all">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"></path>
                            </svg>
                            Edit Profile
                        </a>
                    </div>
                </div>

                <!-- Personal Information Section -->
                <div class="space-y-6">
                    <div class="flex items-center gap-3 mb-4">
                        <svg class="w-6 h-6 text-cyan-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                        </svg>
                        <h3 class="text-2xl font-bold text-slate-800 font-modern">Personal Information</h3>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <!-- Profession -->
                        <div class="info-item p-4 rounded-xl">
                            <div class="flex items-start gap-3">
                                <svg class="w-5 h-5 text-cyan-500 mt-1 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                                </svg>
                                <div class="flex-1">
                                    <p class="text-xs font-semibold text-slate-500 uppercase mb-1">Profession/Title</p>
                                    <p class="text-slate-800 font-semibold">
                                        {{ auth()->user()->profession ?? 'Not specified' }}
                                    </p>
                                </div>
                            </div>
                        </div>

                        <!-- Location -->
                        <div class="info-item p-4 rounded-xl">
                            <div class="flex items-start gap-3">
                                <svg class="w-5 h-5 text-cyan-500 mt-1 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                </svg>
                                <div class="flex-1">
                                    <p class="text-xs font-semibold text-slate-500 uppercase mb-1">Location</p>
                                    <p class="text-slate-800 font-semibold">
                                        {{ auth()->user()->phone ?? 'Not specified' }}
                                    </p>
                                </div>
                            </div>
                        </div>

                        <!-- Role -->
                        <div class="info-item p-4 rounded-xl">
                            <div class="flex items-start gap-3">
                                <svg class="w-5 h-5 text-cyan-500 mt-1 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                                </svg>
                                <div class="flex-1">
                                    <p class="text-xs font-semibold text-slate-500 uppercase mb-1">Role/Specialization</p>
                                    <p class="text-slate-800 font-semibold">
                                        {{ auth()->user()->role ?? 'Not specified' }}
                                    </p>
                                </div>
                            </div>
                        </div>

                        <!-- Age -->
                        <div class="info-item p-4 rounded-xl">
                            <div class="flex items-start gap-3">
                                <svg class="w-5 h-5 text-cyan-500 mt-1 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                </svg>
                                <div class="flex-1">
                                    <p class="text-xs font-semibold text-slate-500 uppercase mb-1">Age</p>
                                    <p class="text-slate-800 font-semibold">
                                        {{ auth()->user()->age ?? 'Not specified' }}
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- About Me Section -->
                @if(auth()->user()->bio)
                <div class="space-y-4 pt-6 border-t-2 border-slate-200">
                    <div class="flex items-center gap-3 mb-3">
                        <svg class="w-6 h-6 text-cyan-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                        </svg>
                        <h3 class="text-2xl font-bold text-slate-800 font-modern">About Me</h3>
                    </div>
                    <div class="info-item p-6 rounded-xl">
                        <p class="text-slate-700 leading-relaxed">
                            {{ auth()->user()->bio }}
                        </p>
                    </div>
                </div>
                @endif

                <!-- Areas of Expertise Section -->
                @if(auth()->user()->expertise)
                <div class="space-y-4 pt-6 border-t-2 border-slate-200">
                    <div class="flex items-center gap-3 mb-3">
                        <svg class="w-6 h-6 text-cyan-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z"></path>
                        </svg>
                        <h3 class="text-2xl font-bold text-slate-800 font-modern">Areas of Expertise</h3>
                    </div>
                    <div class="flex flex-wrap gap-2">
                        @foreach(explode(',', auth()->user()->expertise) as $skill)
                            <span class="px-4 py-2 bg-gradient-to-r from-cyan-500/20 to-blue-600/20 border border-cyan-500/30 text-cyan-700 font-semibold rounded-full text-sm">
                                {{ trim($skill) }}
                            </span>
                        @endforeach
                    </div>
                </div>
                @endif

                <!-- Quick Actions -->
                <div class="pt-6 border-t-2 border-slate-200 flex gap-4">
                    <a href="{{ route('settings') }}" 
                       class="flex-1 text-center bg-slate-200 hover:bg-slate-300 text-slate-800 font-bold py-3 px-6 rounded-xl transition-all">
                        Go to Settings
                    </a>
                    <a href="{{ route('home.page') }}" 
                       class="flex-1 text-center bg-slate-200 hover:bg-slate-300 text-slate-800 font-bold py-3 px-6 rounded-xl transition-all">
                        Back to Home
                    </a>
                </div>
            </div>
        </div>
@endsection

@section('decorative-elements')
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
@endsection
