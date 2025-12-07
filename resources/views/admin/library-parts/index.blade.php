@extends('layouts.admin')

@section('title', 'Library Parts')
@section('page-title', 'Library Parts Management')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h2 class="text-2xl font-bold text-white">Library Parts</h2>
            <p class="text-gray-400 mt-1">Manage computer parts and components</p>
        </div>
        <a href="{{ route('admin.library-parts.create') }}" 
           class="inline-flex items-center px-4 py-2 bg-cyan-500 hover:bg-cyan-600 text-white font-medium rounded-lg transition-colors">
            <i class="fas fa-plus mr-2"></i>
            Add New Part
        </a>
    </div>

    <!-- Search and Filters -->
    <div class="bg-slate-800 border border-slate-700 rounded-lg p-6">
        <form method="GET" action="{{ route('admin.library-parts.index') }}" class="grid grid-cols-1 md:grid-cols-5 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-300 mb-2">Search</label>
                <input type="text" 
                       name="search" 
                       value="{{ request('search') }}"
                       placeholder="Name or description..." 
                       class="w-full px-4 py-2 bg-slate-900 border border-slate-700 rounded-lg text-white placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-cyan-500">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-300 mb-2">Category</label>
                <select name="category" 
                        class="w-full px-4 py-2 bg-slate-900 border border-slate-700 rounded-lg text-white focus:outline-none focus:ring-2 focus:ring-cyan-500">
                    <option value="">All Categories</option>
                    <option value="cpu" {{ request('category') === 'cpu' ? 'selected' : '' }}>CPU</option>
                    <option value="gpu" {{ request('category') === 'gpu' ? 'selected' : '' }}>GPU</option>
                    <option value="motherboard" {{ request('category') === 'motherboard' ? 'selected' : '' }}>Motherboard</option>
                    <option value="ram" {{ request('category') === 'ram' ? 'selected' : '' }}>RAM</option>
                    <option value="storage" {{ request('category') === 'storage' ? 'selected' : '' }}>Storage</option>
                    <option value="psu" {{ request('category') === 'psu' ? 'selected' : '' }}>PSU</option>
                    <option value="cooling" {{ request('category') === 'cooling' ? 'selected' : '' }}>Cooling</option>
                    <option value="case" {{ request('category') === 'case' ? 'selected' : '' }}>Case</option>
                </select>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-300 mb-2">Manufacturer</label>
                <input type="text" 
                       name="manufacturer" 
                       value="{{ request('manufacturer') }}"
                       placeholder="e.g., Intel, AMD..." 
                       class="w-full px-4 py-2 bg-slate-900 border border-slate-700 rounded-lg text-white placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-cyan-500">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-300 mb-2">Status</label>
                <select name="status" 
                        class="w-full px-4 py-2 bg-slate-900 border border-slate-700 rounded-lg text-white focus:outline-none focus:ring-2 focus:ring-cyan-500">
                    <option value="">All Status</option>
                    <option value="featured" {{ request('status') === 'featured' ? 'selected' : '' }}>Featured</option>
                    <option value="available" {{ request('status') === 'available' ? 'selected' : '' }}>Available</option>
                    <option value="unavailable" {{ request('status') === 'unavailable' ? 'selected' : '' }}>Unavailable</option>
                </select>
            </div>

            <div class="flex items-end gap-2">
                <button type="submit" 
                        class="flex-1 px-4 py-2 bg-cyan-500 hover:bg-cyan-600 text-white font-medium rounded-lg transition-colors">
                    <i class="fas fa-search mr-2"></i>Filter
                </button>
                <a href="{{ route('admin.library-parts.index') }}" 
                   class="px-4 py-2 bg-slate-700 hover:bg-slate-600 text-white font-medium rounded-lg transition-colors">
                    <i class="fas fa-redo"></i>
                </a>
            </div>
        </form>
    </div>

    <!-- Parts Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($parts as $part)
            <div class="bg-slate-800 border border-slate-700 rounded-lg overflow-hidden hover:border-cyan-500/50 transition-all group">
                <!-- Image -->
                <div class="relative h-48 bg-slate-900 overflow-hidden flex items-center justify-center">
                    @if($part->image_path)
                        <img src="{{ Storage::url($part->image_path) }}" 
                             alt="{{ $part->name }}" 
                             class="max-h-full max-w-full object-contain p-4 group-hover:scale-105 transition-transform duration-300">
                    @else
                        <i class="fas fa-microchip text-6xl text-slate-700"></i>
                    @endif
                    
                    <!-- Badges -->
                    <div class="absolute top-3 right-3 flex flex-col gap-2">
                        @if($part->is_featured)
                            <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full bg-yellow-500/90 text-white">
                                <i class="fas fa-star mr-1"></i>Featured
                            </span>
                        @endif
                        <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full {{ $part->is_available ? 'bg-green-500/90 text-white' : 'bg-red-500/90 text-white' }}">
                            {{ $part->is_available ? 'Available' : 'Unavailable' }}
                        </span>
                    </div>
                </div>

                <!-- Content -->
                <div class="p-5">
                    <h3 class="text-lg font-semibold text-white mb-1 line-clamp-1 group-hover:text-cyan-400 transition-colors">
                        {{ $part->name }}
                    </h3>
                    
                    @if($part->manufacturer)
                        <p class="text-sm text-gray-400 mb-2">{{ $part->manufacturer }}</p>
                    @endif

                    @if($part->description)
                        <p class="text-sm text-gray-400 mb-3 line-clamp-2">{{ $part->description }}</p>
                    @endif

                    <div class="flex items-center gap-3 text-xs text-gray-400 mb-3">
                        <span class="flex items-center">
                            <i class="fas fa-tag mr-1"></i>
                            {{ ucfirst($part->category) }}
                        </span>
                        @if($part->price)
                            <span class="flex items-center text-cyan-400 font-semibold">
                                {{ $part->formatted_price }}
                            </span>
                        @endif
                    </div>

                    @if($part->stock_quantity !== null)
                        <div class="text-xs text-gray-500 mb-4">
                            <i class="fas fa-box mr-1"></i>
                            Stock: {{ $part->stock_quantity }}
                        </div>
                    @endif

                    <!-- Actions -->
                    <div class="flex items-center gap-2 pt-4 border-t border-slate-700">
                        <a href="{{ route('admin.library-parts.show', $part) }}" 
                           class="flex-1 px-3 py-2 bg-slate-900 hover:bg-slate-700 text-white text-sm font-medium rounded-lg transition-colors text-center">
                            <i class="fas fa-eye mr-1"></i>View
                        </a>
                        <a href="{{ route('admin.library-parts.edit', $part) }}" 
                           class="flex-1 px-3 py-2 bg-blue-500 hover:bg-blue-600 text-white text-sm font-medium rounded-lg transition-colors text-center">
                            <i class="fas fa-edit mr-1"></i>Edit
                        </a>
                        <form action="{{ route('admin.library-parts.toggle-featured', $part->id) }}" 
                              method="POST">
                            @csrf
                            <button type="submit" 
                                    class="px-3 py-2 {{ $part->is_featured ? 'bg-gray-500 hover:bg-gray-600' : 'bg-yellow-500 hover:bg-yellow-600' }} text-white text-sm font-medium rounded-lg transition-colors"
                                    title="{{ $part->is_featured ? 'Unfeature' : 'Feature' }}">
                                <i class="fas fa-star"></i>
                            </button>
                        </form>
                        <form action="{{ route('admin.library-parts.destroy', $part) }}" 
                              method="POST" 
                              onsubmit="return confirm('Are you sure you want to delete this part?');">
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
                <i class="fas fa-microchip text-6xl text-gray-600 mb-4"></i>
                <p class="text-lg text-gray-400 mb-4">No library parts found</p>
                <a href="{{ route('admin.library-parts.create') }}" class="text-cyan-400 hover:text-cyan-300">
                    Add your first part
                </a>
            </div>
        @endforelse
    </div>

    <!-- Pagination -->
    @if($parts->hasPages())
        <div class="bg-slate-800 border border-slate-700 rounded-lg p-6">
            {{ $parts->links() }}
        </div>
    @endif
</div>
@endsection