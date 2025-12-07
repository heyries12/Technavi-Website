@extends('layouts.app')

@section('content')
<div class="min-h-screen w-full bg-slate-900 relative overflow-hidden flex flex-col font-sans selection:bg-cyan-500 selection:text-white">

    <!-- 1. Ambient Background Lighting -->
    <div class="ambient-light bg-blue-500 w-[500px] h-[500px] -top-24 -left-24" style="animation-delay: 0s;"></div>
    <div class="ambient-light bg-teal-400 w-[600px] h-[600px] -bottom-24 -right-24" style="animation-delay: 2s;"></div>
    <div class="ambient-light bg-indigo-500 w-[800px] h-[400px] top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 opacity-20"></div>

    <!-- 2. Header / Navigation Bar -->
    <x-navbar />

    <!-- 3. Main Content (Center) -->
    <main class="flex-grow relative z-10 overflow-y-auto pt-20" style="scroll-behavior: smooth;">
        @yield('page-content')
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