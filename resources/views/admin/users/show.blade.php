@extends('layouts.admin')

@section('title', 'View User')
@section('page-title', 'User Details')

@section('content')
<div class="max-w-4xl">
    <!-- Header -->
    <div class="mb-6">
        <a href="{{ route('admin.users.index') }}" class="inline-flex items-center text-cyan-400 hover:text-cyan-300 mb-4">
            <i class="fas fa-arrow-left mr-2"></i> Back to Users
        </a>
        <div class="flex items-center justify-between">
            <div>
                <h2 class="text-2xl font-bold text-white">User Details</h2>
                <p class="text-gray-400 mt-1">View user account information</p>
            </div>
            <div class="flex items-center gap-2">
                <a href="{{ route('admin.users.edit', $user) }}" 
                   class="px-4 py-2 bg-blue-500 hover:bg-blue-600 text-white font-medium rounded-lg transition-colors">
                    <i class="fas fa-edit mr-2"></i>Edit
                </a>
                <form action="{{ route('admin.users.destroy', $user) }}" 
                      method="POST" 
                      class="inline"
                      onsubmit="return confirm('Are you sure you want to delete this user?');">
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
        <!-- User Card -->
        <div class="lg:col-span-1">
            <div class="bg-slate-800 border border-slate-700 rounded-lg p-6">
                <div class="text-center">
                    <div class="w-32 h-32 mx-auto bg-gradient-to-br from-cyan-400 to-blue-500 rounded-full flex items-center justify-center mb-4">
                        @if($user->profile_image_url)
                            <img src="{{ $user->profile_image_url }}"
                                 alt="{{ $user->name }} profile picture"
                                 class="w-full h-full rounded-full object-cover">
                        @else
                            <span class="text-white text-4xl font-bold">{{ substr($user->name, 0, 1) }}</span>
                        @endif
                    </div>
                    <h3 class="text-xl font-bold text-white mb-1">{{ $user->name }}</h3>
                    <p class="text-gray-400 mb-4">{{ $user->email }}</p>
                    
                    <div class="flex items-center justify-center gap-2 mb-4">
                        <span class="inline-flex px-3 py-1 text-sm font-semibold rounded-full {{ $user->role === 'admin' ? 'bg-purple-500/10 text-purple-400' : 'bg-blue-500/10 text-blue-400' }}">
                            {{ ucfirst($user->role) }}
                        </span>
                        <span class="inline-flex px-3 py-1 text-sm font-semibold rounded-full {{ $user->is_active ? 'bg-green-500/10 text-green-400' : 'bg-red-500/10 text-red-400' }}">
                            {{ $user->is_active ? 'Active' : 'Inactive' }}
                        </span>
                    </div>

                    <form action="{{ route('admin.users.toggle-status', $user->id) }}" method="POST" class="mb-2">
                        @csrf
                        <button type="submit" 
                                class="w-full px-4 py-2 {{ $user->is_active ? 'bg-red-500 hover:bg-red-600' : 'bg-green-500 hover:bg-green-600' }} text-white font-medium rounded-lg transition-colors">
                            <i class="fas fa-{{ $user->is_active ? 'ban' : 'check' }} mr-2"></i>
                            {{ $user->is_active ? 'Deactivate Account' : 'Activate Account' }}
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <!-- Details -->
        <div class="lg:col-span-2 space-y-6">
            <!-- Basic Information -->
            <div class="bg-slate-800 border border-slate-700 rounded-lg p-6">
                <h3 class="text-lg font-semibold text-white mb-4 flex items-center">
                    <i class="fas fa-info-circle mr-2 text-cyan-400"></i>
                    Basic Information
                </h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <p class="text-sm text-gray-400 mb-1">Full Name</p>
                        <p class="text-white font-medium">{{ $user->name }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-400 mb-1">Email Address</p>
                        <p class="text-white font-medium">{{ $user->email }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-400 mb-1">Phone Number</p>
                        <p class="text-white font-medium">{{ $user->phone ?? 'Not provided' }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-400 mb-1">Role</p>
                        <p class="text-white font-medium">{{ ucfirst($user->role) }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-400 mb-1">Account Status</p>
                        <p class="text-white font-medium">{{ $user->is_active ? 'Active' : 'Inactive' }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-400 mb-1">Member Since</p>
                        <p class="text-white font-medium">{{ $user->created_at->format('M d, Y') }}</p>
                    </div>
                </div>

                @if($user->bio)
                    <div class="mt-4 pt-4 border-t border-slate-700">
                        <p class="text-sm text-gray-400 mb-2">Bio</p>
                        <p class="text-white">{{ $user->bio }}</p>
                    </div>
                @endif
            </div>

            <!-- Account Activity -->
            <div class="bg-slate-800 border border-slate-700 rounded-lg p-6">
                <h3 class="text-lg font-semibold text-white mb-4 flex items-center">
                    <i class="fas fa-clock mr-2 text-cyan-400"></i>
                    Account Activity
                </h3>
                <div class="space-y-3">
                    <div class="flex items-center justify-between py-2">
                        <span class="text-gray-400">Last Login</span>
                        <span class="text-white font-medium">
                            {{ $user->last_login_at ? $user->last_login_at->diffForHumans() : 'Never' }}
                        </span>
                    </div>
                    <div class="flex items-center justify-between py-2 border-t border-slate-700">
                        <span class="text-gray-400">Account Created</span>
                        <span class="text-white font-medium">{{ $user->created_at->format('M d, Y h:i A') }}</span>
                    </div>
                    <div class="flex items-center justify-between py-2 border-t border-slate-700">
                        <span class="text-gray-400">Last Updated</span>
                        <span class="text-white font-medium">{{ $user->updated_at->diffForHumans() }}</span>
                    </div>
                </div>
            </div>

            <!-- Statistics (if user has created content) -->
            @if($user->role === 'admin')
                <div class="bg-slate-800 border border-slate-700 rounded-lg p-6">
                    <h3 class="text-lg font-semibold text-white mb-4 flex items-center">
                        <i class="fas fa-chart-bar mr-2 text-cyan-400"></i>
                        Content Statistics
                    </h3>
                    <div class="grid grid-cols-2 gap-4">
                        <div class="text-center p-4 bg-slate-900 rounded-lg">
                            <p class="text-2xl font-bold text-white">{{ $user->tutorials()->count() }}</p>
                            <p class="text-sm text-gray-400 mt-1">Tutorials Created</p>
                        </div>
                        <div class="text-center p-4 bg-slate-900 rounded-lg">
                            <p class="text-2xl font-bold text-white">{{ $user->tutorials()->where('is_published', true)->count() }}</p>
                            <p class="text-sm text-gray-400 mt-1">Published Tutorials</p>
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
