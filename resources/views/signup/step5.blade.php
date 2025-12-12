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
        
        <!-- Top Divider -->
        <div class="w-full flex items-center justify-center gap-4 mb-8">
            <div class="h-px w-16 bg-gradient-to-r from-transparent to-white/40"></div>
            <div class="h-px w-16 bg-gradient-to-l from-transparent to-white/40"></div>
        </div>

        <div class="text-center space-y-2">
            <h2 class="text-3xl font-semibold text-white tracking-tight">Create an account</h2>
            <p class="text-slate-300 text-sm opacity-90 font-mono tracking-tight">Enter your name to sign up for this website</p>
        </div>
    </div>

    <!-- Form Section -->
    <form action="{{ route('signup.process5') }}" method="POST" enctype="multipart/form-data" class="space-y-4 relative z-10">
        @csrf
        
        <!-- Password Input -->
        <div class="relative group/input">
            <input type="password" id="password" name="password" placeholder="Confirm Password"
                class="input-glass w-full rounded-md py-3 px-4 font-medium focus:ring-0 text-sm shadow-sm placeholder:text-slate-400">
        </div>
        @error('password')
            <p class="text-red-400 text-xs ml-1">{{ $message }}</p>
        @enderror

        <!-- Degree/Cert Input -->
        <div class="relative group/input">
            <input type="text" id="degree" name="degree" placeholder="Degree or Certifications"
                value="{{ old('degree') }}" required
                class="input-glass w-full rounded-md py-3 px-4 font-medium focus:ring-0 text-sm shadow-sm placeholder:text-slate-400">
        </div>
        @error('degree')
            <p class="text-red-400 text-xs ml-1">{{ $message }}</p>
        @enderror

        <!-- File Upload Section -->
        <div class="relative group/input">
            <label for="certification_file" class="block text-xs font-medium text-slate-300 ml-1 mb-2 uppercase tracking-wider">
                Upload Certificate/Degree Document
            </label>
            <div class="relative">
                <input type="file" id="certification_file" name="certification_file"
                    accept=".pdf,.jpg,.jpeg,.png,.doc,.docx"
                    class="hidden"
                    onchange="updateFileName(this)">
                <button type="button"
                    onclick="document.getElementById('certification_file').click()"
                    class="input-glass w-full rounded-md py-3 px-4 font-medium text-sm shadow-sm text-left flex items-center justify-between group/upload hover:border-cyan-400 transition-colors">
                    <span id="file-name" class="text-slate-500">Choose file...</span>
                    <svg class="h-5 w-5 text-slate-400 group-hover/upload:text-cyan-500 transition-colors"
                        xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12" />
                    </svg>
                </button>
            </div>
            <p class="text-xs text-slate-400 ml-1 mt-1">Accepted formats: PDF, JPG, PNG, DOC, DOCX (Max 5MB)</p>
        </div>
        @error('certification_file')
            <p class="text-red-400 text-xs ml-1">{{ $message }}</p>
        @enderror

        <!-- Next Button -->
        <button type="submit" 
            class="w-full group relative overflow-hidden rounded-md bg-gradient-to-r from-blue-700 to-cyan-400 p-px focus:outline-none focus:ring-4 focus:ring-cyan-500/30 transition-shadow shadow-lg shadow-blue-500/20 mt-2">
            <div class="relative bg-transparent h-full w-full py-3 transition-all group-hover:bg-white/5">
                <span class="relative flex items-center justify-center gap-2 font-bold text-white tracking-wider text-sm">
                    Next
                </span>
            </div>
        </button>
    </form>

    <!-- Bottom Divider -->
    <div class="mt-8 flex items-center justify-center gap-4 opacity-50">
        <div class="h-px w-16 bg-gradient-to-r from-transparent to-white/40"></div>
        <div class="w-1 h-1 rounded-full bg-white/40"></div>
        <div class="h-px w-16 bg-gradient-to-l from-transparent to-white/40"></div>
    </div>
</main>

@include('components.copyright')
@endsection

@push('scripts')
<script>
    function updateFileName(input) {
        const fileName = input.files[0]?.name || 'Choose file...';
        const fileNameDisplay = document.getElementById('file-name');
        if (input.files[0]) {
            fileNameDisplay.textContent = fileName;
            fileNameDisplay.classList.remove('text-slate-500');
            fileNameDisplay.classList.add('text-slate-700');
        } else {
            fileNameDisplay.textContent = 'Choose file...';
            fileNameDisplay.classList.remove('text-slate-700');
            fileNameDisplay.classList.add('text-slate-500');
        }
    }
</script>
@endpush