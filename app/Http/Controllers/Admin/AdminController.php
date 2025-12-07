<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Tutorial;
use App\Models\LibraryPart;
use Illuminate\Http\Request;

/**
 * Admin Dashboard Controller
 * 
 * Handles the main admin dashboard and statistics display.
 */
class AdminController extends Controller
{
    /**
     * Display the admin dashboard with statistics.
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        try {
            // Get statistics
            $stats = [
                'total_users' => User::count(),
                'active_users' => User::where('is_active', true)->count(),
                'total_tutorials' => Tutorial::count(),
                'published_tutorials' => Tutorial::where('is_published', true)->count(),
                'total_parts' => LibraryPart::count(),
                'featured_parts' => LibraryPart::where('is_featured', true)->count(),
                'total_views' => Tutorial::sum('view_count'),
            ];
            
            // Get recent activities with eager loading to prevent N+1 queries
            $recent_users = User::latest()
                ->take(5)
                ->get(['id', 'name', 'email', 'role', 'created_at']);
            
            $recent_tutorials = Tutorial::with('author:id,name')
                ->latest()
                ->take(5)
                ->get(['id', 'title', 'category', 'difficulty_level', 'is_published', 'author_id', 'created_at']);
            
            return view('admin.dashboard', compact(
                'stats',
                'recent_users',
                'recent_tutorials'
            ));
        } catch (\Exception $e) {
            return back()->with('error', 'Failed to load dashboard. Please try again.');
        }
    }
}