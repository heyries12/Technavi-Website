@extends('layouts.app-no-nav')

@section('content')
<div class="bg-slate-900 min-h-screen flex items-center justify-center p-4 overflow-hidden relative selection:bg-cyan-500 selection:text-white">

    <!-- Ambient Background Lighting -->
    @include('components.ambient-lights')

    <!-- Main Card -->
    <main class="glass-card w-full max-w-[420px] rounded-3xl p-8 md:p-10 relative overflow-hidden group">
        @yield('page-content')
    </main>

    <!-- Simple credit/footer -->
    @include('components.copyright')
</div>
@endsection