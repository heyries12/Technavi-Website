@extends('layouts.admin')

@section('title', 'Edit Tutorial')
@section('page-title', 'Edit Tutorial')

@section('content')
<div class="max-w-4xl">
    <!-- Header -->
    <div class="mb-6">
        <a href="{{ route('admin.tutorials.index') }}" class="inline-flex items-center text-cyan-400 hover:text-cyan-300 mb-4">
            <i class="fas fa-arrow-left mr-2"></i> Back to Tutorials
        </a>
        <h2 class="text-2xl font-bold text-white">Edit Tutorial</h2>
        <p class="text-gray-400 mt-1">Update tutorial information</p>
    </div>

    <!-- Form -->
    <div class="bg-slate-800 border border-slate-700 rounded-lg p-6">
        <form action="{{ route('admin.tutorials.update', $tutorial) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf
            @method('PUT')

            <!-- Title -->
            <div>
                <label for="title" class="block text-sm font-medium text-gray-300 mb-2">
                    Title <span class="text-red-400">*</span>
                </label>
                <input type="text" 
                       id="title" 
                       name="title" 
                       value="{{ old('title', $tutorial->title) }}"
                       class="w-full px-4 py-2 bg-slate-900 border border-slate-700 rounded-lg text-white placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-cyan-500 @error('title') border-red-500 @enderror"
                       required>
                @error('title')
                    <p class="mt-1 text-sm text-red-400">{{ $message }}</p>
                @enderror
            </div>

            <!-- Description -->
            <div>
                <label for="description" class="block text-sm font-medium text-gray-300 mb-2">
                    Description
                </label>
                <textarea id="description" 
                          name="description" 
                          rows="3" 
                          class="w-full px-4 py-2 bg-slate-900 border border-slate-700 rounded-lg text-white placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-cyan-500 @error('description') border-red-500 @enderror"
                          placeholder="Brief description of the tutorial...">{{ old('description', $tutorial->description) }}</textarea>
                @error('description')
                    <p class="mt-1 text-sm text-red-400">{{ $message }}</p>
                @enderror
            </div>

            <!-- Content -->
            <div>
                <label for="content" class="block text-sm font-medium text-gray-300 mb-2">
                    Content <span class="text-red-400">*</span>
                </label>
                <textarea id="content" 
                          name="content" 
                          rows="8" 
                          class="w-full px-4 py-2 bg-slate-900 border border-slate-700 rounded-lg text-white placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-cyan-500 @error('content') border-red-500 @enderror"
                          required>{{ old('content', $tutorial->content) }}</textarea>
                @error('content')
                    <p class="mt-1 text-sm text-red-400">{{ $message }}</p>
                @enderror
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Category -->
                <div>
                    <label for="category" class="block text-sm font-medium text-gray-300 mb-2">
                        Category <span class="text-red-400">*</span>
                    </label>
                    <select id="category"
                            name="category"
                            class="w-full px-4 py-2 bg-slate-900 border border-slate-700 rounded-lg text-white focus:outline-none focus:ring-2 focus:ring-cyan-500 @error('category') border-red-500 @enderror"
                            required>
                        <option value="">Select Category</option>
                        <option value="Hardware" {{ old('category', $tutorial->category) === 'Hardware' ? 'selected' : '' }}>Hardware</option>
                        <option value="Software" {{ old('category', $tutorial->category) === 'Software' ? 'selected' : '' }}>Software</option>
                        <option value="Networking" {{ old('category', $tutorial->category) === 'Networking' ? 'selected' : '' }}>Networking</option>
                        <option value="Troubleshooting" {{ old('category', $tutorial->category) === 'Troubleshooting' ? 'selected' : '' }}>Troubleshooting</option>
                        <option value="Assembly" {{ old('category', $tutorial->category) === 'Assembly' ? 'selected' : '' }}>Assembly</option>
                        <option value="Maintenance" {{ old('category', $tutorial->category) === 'Maintenance' ? 'selected' : '' }}>Maintenance</option>
                    </select>
                    @error('category')
                        <p class="mt-1 text-sm text-red-400">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Difficulty Level -->
                <div>
                    <label for="difficulty_level" class="block text-sm font-medium text-gray-300 mb-2">
                        Difficulty Level <span class="text-red-400">*</span>
                    </label>
                    <select id="difficulty_level" 
                            name="difficulty_level" 
                            class="w-full px-4 py-2 bg-slate-900 border border-slate-700 rounded-lg text-white focus:outline-none focus:ring-2 focus:ring-cyan-500 @error('difficulty_level') border-red-500 @enderror"
                            required>
                        <option value="">Select Difficulty</option>
                        <option value="beginner" {{ old('difficulty_level', $tutorial->difficulty_level) === 'beginner' ? 'selected' : '' }}>Beginner</option>
                        <option value="intermediate" {{ old('difficulty_level', $tutorial->difficulty_level) === 'intermediate' ? 'selected' : '' }}>Intermediate</option>
                        <option value="advanced" {{ old('difficulty_level', $tutorial->difficulty_level) === 'advanced' ? 'selected' : '' }}>Advanced</option>
                    </select>
                    @error('difficulty_level')
                        <p class="mt-1 text-sm text-red-400">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Duration -->
                <div>
                    <label for="duration_minutes" class="block text-sm font-medium text-gray-300 mb-2">
                        Duration (minutes)
                    </label>
                    <input type="number" 
                           id="duration_minutes" 
                           name="duration_minutes" 
                           value="{{ old('duration_minutes', $tutorial->duration_minutes) }}"
                           min="1"
                           class="w-full px-4 py-2 bg-slate-900 border border-slate-700 rounded-lg text-white placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-cyan-500 @error('duration_minutes') border-red-500 @enderror">
                    @error('duration_minutes')
                        <p class="mt-1 text-sm text-red-400">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Video ID -->
                <div>
                    <label for="video_id" class="block text-sm font-medium text-gray-300 mb-2">
                        YouTube Video ID
                    </label>
                    <input type="text" 
                           id="video_id" 
                           name="video_id" 
                           value="{{ old('video_id', $tutorial->video_id) }}"
                           class="w-full px-4 py-2 bg-slate-900 border border-slate-700 rounded-lg text-white placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-cyan-500 @error('video_id') border-red-500 @enderror"
                           placeholder="e.g., dQw4w9WgXcQ">
                    <p class="mt-1 text-xs text-gray-400">The ID from youtube.com/watch?v=<strong>ID</strong></p>
                    @error('video_id')
                        <p class="mt-1 text-sm text-red-400">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <!-- Thumbnail -->
            <div>
                <label for="thumbnail" class="block text-sm font-medium text-gray-300 mb-2">
                    Thumbnail Image
                </label>
                @if($tutorial->thumbnail_path)
                    <div class="mb-3">
                            <img src="{{ $tutorial->thumbnail_url ?: asset('images/tutorial-fallback.png') }}"
                             alt="{{ $tutorial->title }}" 
                             class="w-48 h-auto rounded-lg border-2 border-slate-700">
                        <p class="text-sm text-gray-400 mt-2">Current thumbnail</p>
                    </div>
                @elseif($tutorial->video_id)
                    <div class="mb-3">
                        <img src="https://img.youtube.com/vi/{{ $tutorial->video_id }}/maxresdefault.jpg" 
                             alt="{{ $tutorial->title }}" 
                             class="w-48 h-auto rounded-lg border-2 border-slate-700">
                        <p class="text-sm text-gray-400 mt-2">YouTube thumbnail</p>
                    </div>
                @endif
                <input type="file" 
                       id="thumbnail" 
                       name="thumbnail" 
                       accept="image/*"
                       class="w-full px-4 py-2 bg-slate-900 border border-slate-700 rounded-lg text-white file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:bg-cyan-500 file:text-white file:cursor-pointer hover:file:bg-cyan-600 @error('thumbnail') border-red-500 @enderror">
                <p class="mt-1 text-sm text-gray-400">Upload new thumbnail to replace current one (JPG, PNG, WebP - Max: 2MB)</p>
                @error('thumbnail')
                    <p class="mt-1 text-sm text-red-400">{{ $message }}</p>
                @enderror
            </div>

            <!-- Is Published -->
            <div class="flex items-center">
                <input type="checkbox" 
                       id="is_published" 
                       name="is_published" 
                       value="1"
                       {{ old('is_published', $tutorial->is_published) ? 'checked' : '' }}
                       class="w-4 h-4 bg-slate-900 border-slate-700 rounded text-cyan-500 focus:ring-2 focus:ring-cyan-500">
                <label for="is_published" class="ml-2 text-sm font-medium text-gray-300">
                    Published
                </label>
            </div>

            <!-- Action Buttons -->
            <div class="flex items-center gap-4 pt-4 border-t border-slate-700">
                <button type="submit" 
                        class="px-6 py-2 bg-cyan-500 hover:bg-cyan-600 text-white font-medium rounded-lg transition-colors">
                    <i class="fas fa-save mr-2"></i>Update Tutorial
                </button>
                <a href="{{ route('admin.tutorials.index') }}" 
                   class="px-6 py-2 bg-slate-700 hover:bg-slate-600 text-white font-medium rounded-lg transition-colors">
                    Cancel
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
