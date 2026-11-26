@extends('layouts.app')

@php $hideNavbar = true; @endphp
@section('title', 'Verify your professional profile | Technavi')
@section('body-class', 'signup-page')
@section('wrapper-class', 'signup-page min-h-screen')
@section('main-class', 'signup-main')

@section('content')
<x-signup-shell
    title="Add your professional details"
    description="Confirm your password and add a degree or certification. Document upload is optional."
    :step="4"
    :total="4"
    :back-url="route('signup.step4')"
    :wide="true"
>
    <form action="{{ route('signup.process5') }}" method="POST" enctype="multipart/form-data" class="signup-form" x-data="{ fileName: '' }">
        @csrf

        <div class="signup-form-grid">
            <div class="field-group">
                <label for="password" class="field-label">Confirm password</label>
                <div class="field-control">
                    <i class="fa-solid fa-lock"></i>
                    <input type="password" id="password" name="password" class="field-input"
                           placeholder="Re-enter your password" autocomplete="current-password" minlength="8" required>
                </div>
                @error('password')<p class="field-error">{{ $message }}</p>@enderror
            </div>

            <div class="field-group">
                <label for="degree" class="field-label">Degree or certification</label>
                <div class="field-control">
                    <i class="fa-solid fa-award"></i>
                    <input type="text" id="degree" name="degree" value="{{ old('degree') }}" class="field-input"
                           placeholder="Example: BSIT, CompTIA A+" required>
                </div>
                @error('degree')<p class="field-error">{{ $message }}</p>@enderror
            </div>
        </div>

        <div class="field-group">
            <label for="certification_file" class="field-label">Supporting document <span class="text-slate-600">Optional</span></label>
            <input type="file" id="certification_file" name="certification_file" class="sr-only"
                   accept=".pdf,.jpg,.jpeg,.png,.doc,.docx"
                   @change="fileName = $event.target.files[0]?.name || ''">
            <label for="certification_file" class="file-picker cursor-pointer">
                <span class="flex min-w-0 items-center gap-3">
                    <i class="fa-solid fa-arrow-up-from-bracket text-cyan-300"></i>
                    <span class="truncate" x-text="fileName || 'Choose a certificate or degree file'"></span>
                </span>
                <span class="font-mono-tech shrink-0 text-[9px] text-slate-600">MAX 5 MB</span>
            </label>
            <p class="field-hint">PDF, JPG, PNG, DOC, or DOCX. Your document is stored privately with your profile.</p>
            @error('certification_file')<p class="field-error">{{ $message }}</p>@enderror
        </div>

        <button type="submit" class="signup-submit">Complete registration <i class="fa-solid fa-check text-[10px]"></i></button>
    </form>

    <div class="mt-8 flex justify-center"><x-copyright /></div>
</x-signup-shell>
@endsection
