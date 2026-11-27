@extends('layouts.admin')

@section('title', 'View Tutorial')
@section('page-title', 'Tutorial Details')

@section('content')
<div class="max-w-5xl">
    <!-- Header -->
    <div class="mb-6">
        <a href="{{ route('admin.tutorials.index') }}" class="inline-flex items-center text-cyan-400 hover:text-cyan-300 mb-4">
            <i class="fas fa-arrow-left mr-2"></i> Back to Tutorials
        </a>
        <div class="flex items-center justify-between">
            <div>
                <h2 class="text-2xl font-bold text-white">{{ $tutorial->title }}</h2>
                <p class="text-gray-400 mt-1">Tutorial details and information</p>
            </div>
            <div class="flex items-center gap-2">
                <form action="{{ route('admin.tutorials.toggle-publish', $tutorial->id) }}" 
                      method="POST" 
                      class="inline">
                    @csrf
                    <button type="submit" 
                            class="px-4 py-2 {{ $tutorial->is_published ? 'bg-yellow-500 hover:bg-yellow-600' : 'bg-green-500 hover:bg-green-600' }} text-white font-medium rounded-lg transition-colors">
                        <i class="fas fa-{{ $tutorial->is_published ? 'eye-slash' : 'check' }} mr-2"></i>
                        {{ $tutorial->is_published ? 'Unpublish' : 'Publish' }}
                    </button>
                </form>
                <a href="{{ route('admin.tutorials.edit', $tutorial) }}" 
                   class="px-4 py-2 bg-blue-500 hover:bg-blue-600 text-white font-medium rounded-lg transition-colors">
                    <i class="fas fa-edit mr-2"></i>Edit
                </a>
                <form action="{{ route('admin.tutorials.destroy', $tutorial) }}" 
                      method="POST" 
                      class="inline"
                      onsubmit="return confirm('Are you sure you want to delete this tutorial?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" 
                            class="px-4 py-2 bg-red-500 hover:bg-red-600 text-white font-medium rounded-lg transition-colors">
                        <i class="fas fa-trash mr-2"></i>Delete
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- Tutorial Thumbnail/Video -->
    <div class="bg-slate-800 border border-slate-700 rounded-lg overflow-hidden mb-6">
        <div class="aspect-video bg-slate-900">
            @if($tutorial->video_id)
                <iframe 
                    width="100%" 
                    height="100%" 
                    src="https://www.youtube.com/embed/{{ $tutorial->video_id }}" 
                    title="{{ $tutorial->title }}" 
                    frameborder="0" 
                    allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" 
                    allowfullscreen
                    class="w-full h-full">
                </iframe>
            @elseif($tutorial->thumbnail_path)
                        <img src="{{ $tutorial->thumbnail_url ?: asset('images/tutorial-fallback.png') }}"
                     alt="{{ $tutorial->title }}" 
                     class="w-full h-full object-cover">
            @else
                <div class="w-full h-full flex items-center justify-center">
                    <i class="fas fa-video text-8xl text-slate-700"></i>
                </div>
            @endif
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Main Content -->
        <div class="lg:col-span-2 space-y-6">
            <!-- Tutorial Info -->
            <div class="bg-slate-800 border border-slate-700 rounded-lg p-6">
                <h3 class="text-lg font-semibold text-white mb-4 flex items-center">
                    <i class="fas fa-info-circle mr-2 text-cyan-400"></i>
                    Tutorial Information
                </h3>
                
                @if($tutorial->description)
                    <div class="mb-6">
                        <h4 class="text-sm font-medium text-gray-400 mb-2">Description</h4>
                        <p class="text-white">{{ $tutorial->description }}</p>
                    </div>
                @endif

                <div class="mb-6">
                    <h4 class="text-sm font-medium text-gray-400 mb-2">Content</h4>
                    <div class="prose prose-invert max-w-none text-white whitespace-pre-wrap">{{ $tutorial->content }}</div>
                </div>

                <div class="grid grid-cols-2 gap-4 pt-4 border-t border-slate-700">
                    <div>
                        <p class="text-sm text-gray-400 mb-1">Category</p>
                        <span class="inline-flex px-3 py-1 text-sm font-semibold rounded-full bg-cyan-500/10 text-cyan-400">
                            {{ ucfirst($tutorial->category) }}
                        </span>
                    </div>
                    <div>
                        <p class="text-sm text-gray-400 mb-1">Difficulty</p>
                        <span class="inline-flex px-3 py-1 text-sm font-semibold rounded-full bg-purple-500/10 text-purple-400">
                            {{ ucfirst($tutorial->difficulty_level) }}
                        </span>
                    </div>
                    @if($tutorial->duration_minutes)
                        <div>
                            <p class="text-sm text-gray-400 mb-1">Duration</p>
                            <p class="text-white font-medium">{{ $tutorial->formatted_duration }}</p>
                        </div>
                    @endif
                    <div>
                        <p class="text-sm text-gray-400 mb-1">Status</p>
                        <span class="inline-flex px-3 py-1 text-sm font-semibold rounded-full {{ $tutorial->is_published ? 'bg-green-500/10 text-green-400' : 'bg-yellow-500/10 text-yellow-400' }}">
                            {{ $tutorial->is_published ? 'Published' : 'Draft' }}
                        </span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Sidebar -->
        <div class="lg:col-span-1 space-y-6">
            <!-- Stats -->
            <div class="bg-slate-800 border border-slate-700 rounded-lg p-6">
                <h3 class="text-lg font-semibold text-white mb-4 flex items-center">
                    <i class="fas fa-chart-bar mr-2 text-cyan-400"></i>
                    Statistics
                </h3>
                <div class="space-y-4">
                    <div class="text-center p-4 bg-slate-900 rounded-lg">
                        <p class="text-3xl font-bold text-white">{{ number_format($tutorial->view_count) }}</p>
                        <p class="text-sm text-gray-400 mt-1">Total Views</p>
                    </div>
                </div>
            </div>

            <!-- Video Details -->
            @if($tutorial->video_id)
                <div class="bg-slate-800 border border-slate-700 rounded-lg p-6">
                    <h3 class="text-lg font-semibold text-white mb-4 flex items-center">
                        <i class="fab fa-youtube mr-2 text-red-500"></i>
                        YouTube Video
                    </h3>
                    <div class="space-y-3">
                        <div>
                            <p class="text-sm text-gray-400 mb-1">Video ID</p>
                            <p class="text-white font-mono text-sm">{{ $tutorial->video_id }}</p>
                        </div>
                        <a href="https://www.youtube.com/watch?v={{ $tutorial->video_id }}" 
                           target="_blank"
                           class="block w-full px-4 py-2 bg-red-500 hover:bg-red-600 text-white text-center font-medium rounded-lg transition-colors">
                            <i class="fab fa-youtube mr-2"></i>Watch on YouTube
                        </a>
                    </div>
                </div>
            @endif

            <!-- Metadata -->
            <div class="bg-slate-800 border border-slate-700 rounded-lg p-6">
                <h3 class="text-lg font-semibold text-white mb-4 flex items-center">
                    <i class="fas fa-clock mr-2 text-cyan-400"></i>
                    Metadata
                </h3>
                <div class="space-y-3">
                    <div>
                        <p class="text-sm text-gray-400 mb-1">Created</p>
                        <p class="text-white text-sm">{{ $tutorial->created_at->format('M d, Y h:i A') }}</p>
                    </div>
                    <div class="pt-3 border-t border-slate-700">
                        <p class="text-sm text-gray-400 mb-1">Last Updated</p>
                        <p class="text-white text-sm">{{ $tutorial->updated_at->format('M d, Y h:i A') }}</p>
                    </div>
                    @if($tutorial->is_published && $tutorial->published_at)
                        <div class="pt-3 border-t border-slate-700">
                            <p class="text-sm text-gray-400 mb-1">Published</p>
                            <p class="text-white text-sm">{{ $tutorial->published_at->format('M d, Y h:i A') }}</p>
                        </div>
                    @endif
                    @if($tutorial->author)
                        <div class="pt-3 border-t border-slate-700">
                            <p class="text-sm text-gray-400 mb-1">Author</p>
                            <p class="text-white text-sm">{{ $tutorial->author->name }}</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
