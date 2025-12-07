@extends('layouts.admin')

@section('title', 'View Library Part')
@section('page-title', 'Library Part Details')

@section('content')
<div class="max-w-5xl">
    <!-- Header -->
    <div class="mb-6">
        <a href="{{ route('admin.library-parts.index') }}" class="inline-flex items-center text-cyan-400 hover:text-cyan-300 mb-4">
            <i class="fas fa-arrow-left mr-2"></i> Back to Library Parts
        </a>
        <div class="flex items-center justify-between">
            <div>
                <h2 class="text-2xl font-bold text-white">{{ $part->name }}</h2>
                <p class="text-gray-400 mt-1">Library part details and specifications</p>
            </div>
            <div class="flex items-center gap-2">
                <form action="{{ route('admin.library-parts.toggle-featured', $part->id) }}" 
                      method="POST" 
                      class="inline">
                    @csrf
                    <button type="submit" 
                            class="px-4 py-2 {{ $part->is_featured ? 'bg-gray-500 hover:bg-gray-600' : 'bg-yellow-500 hover:bg-yellow-600' }} text-white font-medium rounded-lg transition-colors">
                        <i class="fas fa-star mr-2"></i>
                        {{ $part->is_featured ? 'Unfeature' : 'Feature' }}
                    </button>
                </form>
                <form action="{{ route('admin.library-parts.toggle-availability', $part->id) }}" 
                      method="POST" 
                      class="inline">
                    @csrf
                    <button type="submit" 
                            class="px-4 py-2 {{ $part->is_available ? 'bg-red-500 hover:bg-red-600' : 'bg-green-500 hover:bg-green-600' }} text-white font-medium rounded-lg transition-colors">
                        <i class="fas fa-{{ $part->is_available ? 'times' : 'check' }} mr-2"></i>
                        {{ $part->is_available ? 'Mark Unavailable' : 'Mark Available' }}
                    </button>
                </form>
                <a href="{{ route('admin.library-parts.edit', $part) }}" 
                   class="px-4 py-2 bg-blue-500 hover:bg-blue-600 text-white font-medium rounded-lg transition-colors">
                    <i class="fas fa-edit mr-2"></i>Edit
                </a>
                <form action="{{ route('admin.library-parts.destroy', $part) }}" 
                      method="POST" 
                      class="inline"
                      onsubmit="return confirm('Are you sure you want to delete this part?');">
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

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Main Content -->
        <div class="lg:col-span-2 space-y-6">
            <!-- Product Image -->
            <div class="bg-slate-800 border border-slate-700 rounded-lg p-6">
                <div class="aspect-square bg-slate-900 rounded-lg overflow-hidden flex items-center justify-center">
                    @if($part->image_path)
                        <img src="{{ Storage::url($part->image_path) }}" 
                             alt="{{ $part->name }}" 
                             class="max-h-full max-w-full object-contain p-8">
                    @else
                        <i class="fas fa-microchip text-8xl text-slate-700"></i>
                    @endif
                </div>
            </div>

            <!-- Description -->
            <div class="bg-slate-800 border border-slate-700 rounded-lg p-6">
                <h3 class="text-lg font-semibold text-white mb-4 flex items-center">
                    <i class="fas fa-info-circle mr-2 text-cyan-400"></i>
                    Description
                </h3>
                <p class="text-white whitespace-pre-wrap">{{ $part->description }}</p>
            </div>

            <!-- Specifications -->
            @if($part->specifications && count($part->specifications) > 0)
                <div class="bg-slate-800 border border-slate-700 rounded-lg p-6">
                    <h3 class="text-lg font-semibold text-white mb-4 flex items-center">
                        <i class="fas fa-list mr-2 text-cyan-400"></i>
                        Technical Specifications
                    </h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        @foreach($part->specifications as $key => $value)
                            <div class="flex justify-between p-3 bg-slate-900 rounded-lg">
                                <span class="text-gray-400">{{ $key }}</span>
                                <span class="text-white font-medium">{{ $value }}</span>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>

        <!-- Sidebar -->
        <div class="lg:col-span-1 space-y-6">
            <!-- Basic Info -->
            <div class="bg-slate-800 border border-slate-700 rounded-lg p-6">
                <h3 class="text-lg font-semibold text-white mb-4 flex items-center">
                    <i class="fas fa-info mr-2 text-cyan-400"></i>
                    Basic Information
                </h3>
                <div class="space-y-3">
                    <div>
                        <p class="text-sm text-gray-400 mb-1">Category</p>
                        <span class="inline-flex px-3 py-1 text-sm font-semibold rounded-full bg-cyan-500/10 text-cyan-400">
                            {{ ucfirst($part->category) }}
                        </span>
                    </div>
                    
                    @if($part->manufacturer)
                        <div class="pt-3 border-t border-slate-700">
                            <p class="text-sm text-gray-400 mb-1">Manufacturer</p>
                            <p class="text-white font-medium">{{ $part->manufacturer }}</p>
                        </div>
                    @endif

                    @if($part->model_number)
                        <div class="pt-3 border-t border-slate-700">
                            <p class="text-sm text-gray-400 mb-1">Model Number</p>
                            <p class="text-white font-mono text-sm">{{ $part->model_number }}</p>
                        </div>
                    @endif

                    <div class="pt-3 border-t border-slate-700">
                        <p class="text-sm text-gray-400 mb-1">Status</p>
                        <div class="flex gap-2">
                            <span class="inline-flex px-3 py-1 text-sm font-semibold rounded-full {{ $part->is_available ? 'bg-green-500/10 text-green-400' : 'bg-red-500/10 text-red-400' }}">
                                {{ $part->is_available ? 'Available' : 'Unavailable' }}
                            </span>
                            @if($part->is_featured)
                                <span class="inline-flex px-3 py-1 text-sm font-semibold rounded-full bg-yellow-500/10 text-yellow-400">
                                    <i class="fas fa-star mr-1"></i>Featured
                                </span>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <!-- Pricing & Stock -->
            <div class="bg-slate-800 border border-slate-700 rounded-lg p-6">
                <h3 class="text-lg font-semibold text-white mb-4 flex items-center">
                    <i class="fas fa-dollar-sign mr-2 text-cyan-400"></i>
                    Pricing & Inventory
                </h3>
                <div class="space-y-3">
                    @if($part->price)
                        <div>
                            <p class="text-sm text-gray-400 mb-1">Price</p>
                            <p class="text-2xl font-bold text-cyan-400">{{ $part->formatted_price }}</p>
                        </div>
                    @endif

                    @if($part->stock_quantity !== null)
                        <div class="pt-3 border-t border-slate-700">
                            <p class="text-sm text-gray-400 mb-1">Stock Quantity</p>
                            <p class="text-xl font-bold text-white">{{ $part->stock_quantity }} units</p>
                            @if($part->stock_quantity > 0)
                                <p class="text-xs text-green-400 mt-1">
                                    <i class="fas fa-check-circle mr-1"></i>In Stock
                                </p>
                            @else
                                <p class="text-xs text-red-400 mt-1">
                                    <i class="fas fa-exclamation-circle mr-1"></i>Out of Stock
                                </p>
                            @endif
                        </div>
                    @endif
                </div>
            </div>

            <!-- Metadata -->
            <div class="bg-slate-800 border border-slate-700 rounded-lg p-6">
                <h3 class="text-lg font-semibold text-white mb-4 flex items-center">
                    <i class="fas fa-clock mr-2 text-cyan-400"></i>
                    Metadata
                </h3>
                <div class="space-y-3">
                    <div>
                        <p class="text-sm text-gray-400 mb-1">Created</p>
                        <p class="text-white text-sm">{{ $part->created_at->format('M d, Y h:i A') }}</p>
                    </div>
                    <div class="pt-3 border-t border-slate-700">
                        <p class="text-sm text-gray-400 mb-1">Last Updated</p>
                        <p class="text-white text-sm">{{ $part->updated_at->format('M d, Y h:i A') }}</p>
                    </div>
                    <div class="pt-3 border-t border-slate-700">
                        <p class="text-sm text-gray-400 mb-1">Slug</p>
                        <p class="text-white text-sm font-mono">{{ $part->slug }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection