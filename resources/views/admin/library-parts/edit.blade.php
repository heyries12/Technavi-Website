@extends('layouts.admin')

@section('title', 'Edit Library Part')
@section('page-title', 'Edit Library Part')

@section('content')
<div class="max-w-4xl">
    <!-- Header -->
    <div class="mb-6">
        <a href="{{ route('admin.library-parts.index') }}" class="inline-flex items-center text-cyan-400 hover:text-cyan-300 mb-4">
            <i class="fas fa-arrow-left mr-2"></i> Back to Library Parts
        </a>
        <h2 class="text-2xl font-bold text-white">Edit Library Part</h2>
        <p class="text-gray-400 mt-1">Update part information</p>
    </div>

    <!-- Form -->
    <div class="bg-slate-800 border border-slate-700 rounded-lg p-6">
        <form action="{{ route('admin.library-parts.update', $part) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf
            @method('PUT')

            <!-- Name -->
            <div>
                <label for="name" class="block text-sm font-medium text-gray-300 mb-2">
                    Part Name <span class="text-red-400">*</span>
                </label>
                <input type="text"
                       id="name"
                       name="name"
                       value="{{ old('name', $part->name) }}"
                       class="w-full px-4 py-2 bg-slate-900 border border-slate-700 rounded-lg text-white placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-cyan-500 @error('name') border-red-500 @enderror"
                       required>
                @error('name')
                    <p class="mt-1 text-sm text-red-400">{{ $message }}</p>
                @enderror
            </div>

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
                    <option value="CORE COMPONENTS" {{ old('category', $part->category) === 'CORE COMPONENTS' ? 'selected' : '' }}>CORE COMPONENTS</option>
                    <option value="GRAPHICS & PERFORMANCE" {{ old('category', $part->category) === 'GRAPHICS & PERFORMANCE' ? 'selected' : '' }}>GRAPHICS & PERFORMANCE</option>
                    <option value="PERIPHERAL DEVICES" {{ old('category', $part->category) === 'PERIPHERAL DEVICES' ? 'selected' : '' }}>PERIPHERAL DEVICES</option>
                    <option value="NETWORK & CONNECTIVITY" {{ old('category', $part->category) === 'NETWORK & CONNECTIVITY' ? 'selected' : '' }}>NETWORK & CONNECTIVITY</option>
                    <option value="EXTERNAL DEVICES" {{ old('category', $part->category) === 'EXTERNAL DEVICES' ? 'selected' : '' }}>EXTERNAL DEVICES</option>
                </select>
                @error('category')
                    <p class="mt-1 text-sm text-red-400">{{ $message }}</p>
                @enderror
            </div>

            <!-- Description -->
            <div>
                <label for="description" class="block text-sm font-medium text-gray-300 mb-2">
                    Description <span class="text-red-400">*</span>
                </label>
                <textarea id="description"
                          name="description"
                          rows="4"
                          class="w-full px-4 py-2 bg-slate-900 border border-slate-700 rounded-lg text-white placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-cyan-500 @error('description') border-red-500 @enderror"
                          required>{{ old('description', $part->description) }}</textarea>
                @error('description')
                    <p class="mt-1 text-sm text-red-400">{{ $message }}</p>
                @enderror
            </div>

            <!-- Image -->
            <div>
                <label for="image" class="block text-sm font-medium text-gray-300 mb-2">
                    Product Image
                </label>
                @if($part->image_path)
                    <div class="mb-3">
                        <img src="{{ Storage::url($part->image_path) }}" 
                             alt="{{ $part->name }}" 
                             class="h-32 w-auto rounded-lg border-2 border-slate-700 object-contain bg-slate-900 p-2">
                        <p class="text-sm text-gray-400 mt-2">Current image</p>
                    </div>
                @endif
                <input type="file" 
                       id="image" 
                       name="image" 
                       accept="image/*"
                       class="w-full px-4 py-2 bg-slate-900 border border-slate-700 rounded-lg text-white file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:bg-cyan-500 file:text-white file:cursor-pointer hover:file:bg-cyan-600 @error('image') border-red-500 @enderror">
                <p class="mt-1 text-sm text-gray-400">Upload new image to replace current one (JPG, PNG, WebP - Max: 2MB)</p>
                @error('image')
                    <p class="mt-1 text-sm text-red-400">{{ $message }}</p>
                @enderror
            </div>

            <!-- Checkboxes -->
            <div class="space-y-3">
                <div class="flex items-center">
                    <input type="checkbox" 
                           id="is_featured" 
                           name="is_featured" 
                           value="1"
                           {{ old('is_featured', $part->is_featured) ? 'checked' : '' }}
                           class="w-4 h-4 bg-slate-900 border-slate-700 rounded text-cyan-500 focus:ring-2 focus:ring-cyan-500">
                    <label for="is_featured" class="ml-2 text-sm font-medium text-gray-300">
                        Featured Item
                    </label>
                </div>

                <div class="flex items-center">
                    <input type="checkbox" 
                           id="is_available" 
                           name="is_available" 
                           value="1"
                           {{ old('is_available', $part->is_available) ? 'checked' : '' }}
                           class="w-4 h-4 bg-slate-900 border-slate-700 rounded text-cyan-500 focus:ring-2 focus:ring-cyan-500">
                    <label for="is_available" class="ml-2 text-sm font-medium text-gray-300">
                        Available for Purchase/Display
                    </label>
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="flex items-center gap-4 pt-4 border-t border-slate-700">
                <button type="submit" 
                        class="px-6 py-2 bg-cyan-500 hover:bg-cyan-600 text-white font-medium rounded-lg transition-colors">
                    <i class="fas fa-save mr-2"></i>Update Part
                </button>
                <a href="{{ route('admin.library-parts.index') }}" 
                   class="px-6 py-2 bg-slate-700 hover:bg-slate-600 text-white font-medium rounded-lg transition-colors">
                    Cancel
                </a>
            </div>
        </form>
    </div>
</div>
@endsection