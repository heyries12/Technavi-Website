@extends('layouts.admin')

@section('title', 'Tutorials')
@section('page-title', 'Tutorial Management')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h2 class="text-2xl font-bold text-white">Tutorials</h2>
            <p class="text-gray-400 mt-1">Manage tutorial content and videos</p>
        </div>
        <a href="{{ route('admin.tutorials.create') }}" 
           class="inline-flex items-center px-4 py-2 bg-cyan-500 hover:bg-cyan-600 text-white font-medium rounded-lg transition-colors">
            <i class="fas fa-plus mr-2"></i>
            Add New Tutorial
        </a>
    </div>

    <!-- Search and Filters -->
    <div class="bg-slate-800 border border-slate-700 rounded-lg p-6">
        <form method="GET" action="{{ route('admin.tutorials.index') }}" class="grid grid-cols-1 md:grid-cols-4 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-300 mb-2">Search</label>
                <input type="text" 
                       name="search" 
                       value="{{ request('search') }}"
                       placeholder="Title or description..." 
                       class="w-full px-4 py-2 bg-slate-900 border border-slate-700 rounded-lg text-white placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-cyan-500">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-300 mb-2">Category</label>
                <select name="category" 
                        class="w-full px-4 py-2 bg-slate-900 border border-slate-700 rounded-lg text-white focus:outline-none focus:ring-2 focus:ring-cyan-500">
                    <option value="">All Categories</option>
                    <option value="hardware" {{ request('category') === 'hardware' ? 'selected' : '' }}>Hardware</option>
                    <option value="software" {{ request('category') === 'software' ? 'selected' : '' }}>Software</option>
                    <option value="networking" {{ request('category') === 'networking' ? 'selected' : '' }}>Networking</option>
                    <option value="troubleshooting" {{ request('category') === 'troubleshooting' ? 'selected' : '' }}>Troubleshooting</option>
                </select>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-300 mb-2">Difficulty</label>
                <select name="difficulty" 
                        class="w-full px-4 py-2 bg-slate-900 border border-slate-700 rounded-lg text-white focus:outline-none focus:ring-2 focus:ring-cyan-500">
                    <option value="">All Levels</option>
                    <option value="beginner" {{ request('difficulty') === 'beginner' ? 'selected' : '' }}>Beginner</option>
                    <option value="intermediate" {{ request('difficulty') === 'intermediate' ? 'selected' : '' }}>Intermediate</option>
                    <option value="advanced" {{ request('difficulty') === 'advanced' ? 'selected' : '' }}>Advanced</option>
                </select>
            </div>

            <div class="flex items-end gap-2">
                <button type="submit" 
                        class="flex-1 px-4 py-2 bg-cyan-500 hover:bg-cyan-600 text-white font-medium rounded-lg transition-colors">
                    <i class="fas fa-search mr-2"></i>Filter
                </button>
                <a href="{{ route('admin.tutorials.index') }}" 
                   class="px-4 py-2 bg-slate-700 hover:bg-slate-600 text-white font-medium rounded-lg transition-colors">
                    <i class="fas fa-redo"></i>
                </a>
            </div>
        </form>
    </div>

    <!-- Tutorials Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($tutorials as $tutorial)
            <div class="bg-slate-800 border border-slate-700 rounded-lg overflow-hidden hover:border-cyan-500/50 transition-all group">
                <!-- Thumbnail -->
                <div class="relative h-48 bg-slate-900 overflow-hidden">
                    @if($tutorial->thumbnail_path)
                                    <img src="{{ $tutorial->thumbnail_url ?: asset('images/tutorial-fallback.png') }}"
                             alt="{{ $tutorial->title }}" 
                             class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                    @elseif($tutorial->video_id)
                        <img src="https://img.youtube.com/vi/{{ $tutorial->video_id }}/maxresdefault.jpg" 
                             alt="{{ $tutorial->title }}" 
                             class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                    @else
                        <div class="w-full h-full flex items-center justify-center">
                            <i class="fas fa-video text-6xl text-slate-700"></i>
                        </div>
                    @endif
                    
                    <!-- Status Badge -->
                    <div class="absolute top-3 right-3">
                        <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full {{ $tutorial->is_published ? 'bg-green-500/90 text-white' : 'bg-yellow-500/90 text-white' }}">
                            {{ $tutorial->is_published ? 'Published' : 'Draft' }}
                        </span>
                    </div>
                </div>

                <!-- Content -->
                <div class="p-5">
                    <h3 class="text-lg font-semibold text-white mb-2 line-clamp-2 group-hover:text-cyan-400 transition-colors">
                        {{ $tutorial->title }}
                    </h3>
                    
                    @if($tutorial->description)
                        <p class="text-sm text-gray-400 mb-3 line-clamp-2">{{ $tutorial->description }}</p>
                    @endif

                    <div class="flex items-center gap-3 text-xs text-gray-400 mb-4">
                        <span class="flex items-center">
                            <i class="fas fa-tag mr-1"></i>
                            {{ ucfirst($tutorial->category) }}
                        </span>
                        <span class="flex items-center">
                            <i class="fas fa-signal mr-1"></i>
                            {{ ucfirst($tutorial->difficulty_level) }}
                        </span>
                        @if($tutorial->duration_minutes)
                            <span class="flex items-center">
                                <i class="fas fa-clock mr-1"></i>
                                {{ $tutorial->formatted_duration }}
                            </span>
                        @endif
                    </div>

                    <div class="flex items-center gap-2 text-xs text-gray-500 mb-4">
                        <i class="fas fa-eye"></i>
                        <span>{{ number_format($tutorial->view_count) }} views</span>
                    </div>

                    <!-- Actions -->
                    <div class="flex items-center gap-2 pt-4 border-t border-slate-700">
                        <a href="{{ route('admin.tutorials.show', $tutorial) }}" 
                           class="flex-1 px-3 py-2 bg-slate-900 hover:bg-slate-700 text-white text-sm font-medium rounded-lg transition-colors text-center">
                            <i class="fas fa-eye mr-1"></i>View
                        </a>
                        <a href="{{ route('admin.tutorials.edit', $tutorial) }}" 
                           class="flex-1 px-3 py-2 bg-blue-500 hover:bg-blue-600 text-white text-sm font-medium rounded-lg transition-colors text-center">
                            <i class="fas fa-edit mr-1"></i>Edit
                        </a>
                        <form action="{{ route('admin.tutorials.toggle-publish', $tutorial->id) }}" 
                              method="POST" 
                              class="flex-1">
                            @csrf
                            <button type="submit" 
                                    class="w-full px-3 py-2 {{ $tutorial->is_published ? 'bg-yellow-500 hover:bg-yellow-600' : 'bg-green-500 hover:bg-green-600' }} text-white text-sm font-medium rounded-lg transition-colors">
                                <i class="fas fa-{{ $tutorial->is_published ? 'eye-slash' : 'check' }} mr-1"></i>
                                {{ $tutorial->is_published ? 'Unpublish' : 'Publish' }}
                            </button>
                        </form>
                        <form action="{{ route('admin.tutorials.destroy', $tutorial) }}" 
                              method="POST" 
                              onsubmit="return confirm('Are you sure you want to delete this tutorial?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" 
                                    class="px-3 py-2 bg-red-500 hover:bg-red-600 text-white text-sm font-medium rounded-lg transition-colors">
                                <i class="fas fa-trash"></i>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-span-full bg-slate-800 border border-slate-700 rounded-lg p-12 text-center">
                <i class="fas fa-video text-6xl text-gray-600 mb-4"></i>
                <p class="text-lg text-gray-400 mb-4">No tutorials found</p>
                <a href="{{ route('admin.tutorials.create') }}" class="text-cyan-400 hover:text-cyan-300">
                    Create your first tutorial
                </a>
            </div>
        @endforelse
    </div>

    <!-- Pagination -->
    @if($tutorials->hasPages())
        <div class="bg-slate-800 border border-slate-700 rounded-lg p-6">
            {{ $tutorials->links() }}
        </div>
    @endif
</div>
@endsection
