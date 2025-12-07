@extends('layouts.admin')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard')

@section('content')
<div class="space-y-6">
    <!-- Statistics Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        <!-- Total Users -->
        <div class="bg-slate-800 border border-slate-700 rounded-lg p-6 hover:border-cyan-500/50 transition-colors">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-400 mb-1">Total Users</p>
                    <p class="text-3xl font-bold text-white">{{ $stats['total_users'] ?? 0 }}</p>
                </div>
                <div class="w-12 h-12 bg-blue-500/10 rounded-lg flex items-center justify-center">
                    <i class="fas fa-users text-blue-400 text-xl"></i>
                </div>
            </div>
            <div class="mt-4 flex items-center text-sm">
                <span class="text-green-400">
                    <i class="fas fa-arrow-up mr-1"></i>
                    {{ $stats['active_users'] ?? 0 }}
                </span>
                <span class="text-gray-400 ml-2">active users</span>
            </div>
        </div>

        <!-- Total Tutorials -->
        <div class="bg-slate-800 border border-slate-700 rounded-lg p-6 hover:border-cyan-500/50 transition-colors">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-400 mb-1">Total Tutorials</p>
                    <p class="text-3xl font-bold text-white">{{ $stats['total_tutorials'] ?? 0 }}</p>
                </div>
                <div class="w-12 h-12 bg-purple-500/10 rounded-lg flex items-center justify-center">
                    <i class="fas fa-video text-purple-400 text-xl"></i>
                </div>
            </div>
            <div class="mt-4 flex items-center text-sm">
                <span class="text-green-400">
                    <i class="fas fa-check-circle mr-1"></i>
                    {{ $stats['published_tutorials'] ?? 0 }}
                </span>
                <span class="text-gray-400 ml-2">published</span>
            </div>
        </div>

        <!-- Total Library Parts -->
        <div class="bg-slate-800 border border-slate-700 rounded-lg p-6 hover:border-cyan-500/50 transition-colors">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-400 mb-1">Library Parts</p>
                    <p class="text-3xl font-bold text-white">{{ $stats['total_parts'] ?? 0 }}</p>
                </div>
                <div class="w-12 h-12 bg-cyan-500/10 rounded-lg flex items-center justify-center">
                    <i class="fas fa-microchip text-cyan-400 text-xl"></i>
                </div>
            </div>
            <div class="mt-4 flex items-center text-sm">
                <span class="text-yellow-400">
                    <i class="fas fa-star mr-1"></i>
                    {{ $stats['featured_parts'] ?? 0 }}
                </span>
                <span class="text-gray-400 ml-2">featured</span>
            </div>
        </div>

        <!-- Total Views -->
        <div class="bg-slate-800 border border-slate-700 rounded-lg p-6 hover:border-cyan-500/50 transition-colors">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-400 mb-1">Total Views</p>
                    <p class="text-3xl font-bold text-white">{{ number_format($stats['total_views'] ?? 0) }}</p>
                </div>
                <div class="w-12 h-12 bg-green-500/10 rounded-lg flex items-center justify-center">
                    <i class="fas fa-eye text-green-400 text-xl"></i>
                </div>
            </div>
            <div class="mt-4 flex items-center text-sm">
                <span class="text-gray-400">
                    <i class="fas fa-chart-line mr-1"></i>
                    Tutorial views
                </span>
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="bg-slate-800 border border-slate-700 rounded-lg p-6">
        <h2 class="text-lg font-semibold text-white mb-4">Quick Actions</h2>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <a href="{{ route('admin.users.create') }}" 
               class="flex items-center p-4 bg-slate-900 rounded-lg border border-slate-700 hover:border-cyan-500/50 transition-colors group">
                <div class="w-10 h-10 bg-blue-500/10 rounded-lg flex items-center justify-center mr-4">
                    <i class="fas fa-user-plus text-blue-400"></i>
                </div>
                <div>
                    <p class="font-medium text-white group-hover:text-cyan-400 transition-colors">Add New User</p>
                    <p class="text-sm text-gray-400">Create user account</p>
                </div>
            </a>

            <a href="{{ route('admin.tutorials.create') }}" 
               class="flex items-center p-4 bg-slate-900 rounded-lg border border-slate-700 hover:border-cyan-500/50 transition-colors group">
                <div class="w-10 h-10 bg-purple-500/10 rounded-lg flex items-center justify-center mr-4">
                    <i class="fas fa-video text-purple-400"></i>
                </div>
                <div>
                    <p class="font-medium text-white group-hover:text-cyan-400 transition-colors">Create Tutorial</p>
                    <p class="text-sm text-gray-400">Add new tutorial</p>
                </div>
            </a>

            <a href="{{ route('admin.library-parts.create') }}" 
               class="flex items-center p-4 bg-slate-900 rounded-lg border border-slate-700 hover:border-cyan-500/50 transition-colors group">
                <div class="w-10 h-10 bg-cyan-500/10 rounded-lg flex items-center justify-center mr-4">
                    <i class="fas fa-microchip text-cyan-400"></i>
                </div>
                <div>
                    <p class="font-medium text-white group-hover:text-cyan-400 transition-colors">Add Library Part</p>
                    <p class="text-sm text-gray-400">Add new component</p>
                </div>
            </a>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Recent Users -->
        <div class="bg-slate-800 border border-slate-700 rounded-lg p-6">
            <h2 class="text-lg font-semibold text-white mb-4">Recent Users</h2>
            <div class="space-y-3">
                @forelse($recent_users ?? [] as $user)
                    <div class="flex items-center justify-between p-3 bg-slate-900 rounded-lg">
                        <div class="flex items-center space-x-3">
                            <div class="w-10 h-10 bg-gradient-to-br from-cyan-400 to-blue-500 rounded-full flex items-center justify-center">
                                <span class="text-white text-sm font-medium">{{ substr($user->name, 0, 1) }}</span>
                            </div>
                            <div>
                                <p class="text-white font-medium">{{ $user->name }}</p>
                                <p class="text-sm text-gray-400">{{ $user->email }}</p>
                            </div>
                        </div>
                        <div class="text-right">
                            <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full {{ $user->role === 'admin' ? 'bg-purple-500/10 text-purple-400' : 'bg-blue-500/10 text-blue-400' }}">
                                {{ ucfirst($user->role) }}
                            </span>
                        </div>
                    </div>
                @empty
                    <p class="text-gray-400 text-center py-4">No users yet</p>
                @endforelse
            </div>
            <div class="mt-4">
                <a href="{{ route('admin.users.index') }}" class="text-cyan-400 hover:text-cyan-300 text-sm font-medium">
                    View all users <i class="fas fa-arrow-right ml-1"></i>
                </a>
            </div>
        </div>

        <!-- Recent Tutorials -->
        <div class="bg-slate-800 border border-slate-700 rounded-lg p-6">
            <h2 class="text-lg font-semibold text-white mb-4">Recent Tutorials</h2>
            <div class="space-y-3">
                @forelse($recent_tutorials ?? [] as $tutorial)
                    <div class="flex items-start justify-between p-3 bg-slate-900 rounded-lg">
                        <div class="flex-1">
                            <p class="text-white font-medium">{{ $tutorial->title }}</p>
                            <div class="flex items-center mt-2 space-x-3 text-sm text-gray-400">
                                <span><i class="fas fa-tag mr-1"></i>{{ ucfirst($tutorial->category) }}</span>
                                <span><i class="fas fa-signal mr-1"></i>{{ ucfirst($tutorial->difficulty_level) }}</span>
                            </div>
                        </div>
                        <div>
                            <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full {{ $tutorial->is_published ? 'bg-green-500/10 text-green-400' : 'bg-yellow-500/10 text-yellow-400' }}">
                                {{ $tutorial->is_published ? 'Published' : 'Draft' }}
                            </span>
                        </div>
                    </div>
                @empty
                    <p class="text-gray-400 text-center py-4">No tutorials yet</p>
                @endforelse
            </div>
            <div class="mt-4">
                <a href="{{ route('admin.tutorials.index') }}" class="text-cyan-400 hover:text-cyan-300 text-sm font-medium">
                    View all tutorials <i class="fas fa-arrow-right ml-1"></i>
                </a>
            </div>
        </div>
    </div>
</div>
@endsection