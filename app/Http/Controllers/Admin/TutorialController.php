<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Tutorial;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

/**
 * Tutorial Management Controller
 * 
 * Handles all CRUD operations for tutorial management in the admin panel.
 */
class TutorialController extends Controller
{
    /**
     * Display a listing of tutorials with search and filter options.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\View\View
     */
    public function index(Request $request)
    {
        try {
            $query = Tutorial::with('author:id,name');
            
            // Search by title or description
            if ($request->filled('search')) {
                $search = $request->search;
                $query->where(function($q) use ($search) {
                    $q->where('title', 'like', "%{$search}%")
                      ->orWhere('description', 'like', "%{$search}%");
                });
            }
            
            // Filter by category
            if ($request->filled('category')) {
                $query->where('category', $request->category);
            }
            
            // Filter by difficulty level
            if ($request->filled('difficulty')) {
                $query->where('difficulty_level', $request->difficulty);
            }
            
            // Filter by publish status
            if ($request->filled('status')) {
                $query->where('is_published', $request->status === 'published');
            }
            
            // Apply sorting
            $sortField = $request->get('sort', 'created_at');
            $sortDirection = $request->get('direction', 'desc');
            $query->orderBy($sortField, $sortDirection);
            
            $tutorials = $query->paginate(15)->withQueryString();
            
            return view('admin.tutorials.index', compact('tutorials'));
        } catch (\Exception $e) {
            return back()->with('error', 'Failed to load tutorials. Please try again.');
        }
    }

    /**
     * Show the form for creating a new tutorial.
     *
     * @return \Illuminate\View\View
     */
    public function create()
    {
        $categories = ['Hardware', 'Software', 'Networking', 'General'];
        $difficultyLevels = ['beginner', 'intermediate', 'advanced'];
        
        return view('admin.tutorials.create', compact('categories', 'difficultyLevels'));
    }

    /**
     * Store a newly created tutorial in the database.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                'title' => ['required', 'string', 'max:255'],
                'description' => ['required', 'string'],
                'content' => ['required', 'string'],
                'category' => ['required', 'string', 'max:100'],
                'difficulty_level' => ['required', 'in:beginner,intermediate,advanced'],
                'duration_minutes' => ['nullable', 'integer', 'min:1'],
                'video_id' => ['nullable', 'string', 'max:100'],
                'thumbnail' => ['nullable', 'image', 'max:2048'],
                'is_published' => ['boolean'],
            ]);
            
            // Handle thumbnail upload
            if ($request->hasFile('thumbnail')) {
                $validated['thumbnail_path'] = $request->file('thumbnail')
                    ->store('tutorials', 'public');
            }
            
            // Set author_id to current authenticated user
            $validated['author_id'] = auth()->id();
            
            // Set published_at if being published
            if ($request->boolean('is_published')) {
                $validated['published_at'] = now();
            }
            
            // Generate slug from title
            $validated['slug'] = Str::slug($validated['title']);
            
            Tutorial::create($validated);
            
            return redirect()
                ->route('admin.tutorials.index')
                ->with('success', 'Tutorial created successfully!');
        } catch (\Exception $e) {
            return back()
                ->withInput()
                ->with('error', 'Failed to create tutorial. Please try again.');
        }
    }

    /**
     * Display the specified tutorial.
     *
     * @param  int  $id
     * @return \Illuminate\View\View
     */
    public function show($id)
    {
        try {
            $tutorial = Tutorial::with('author')->findOrFail($id);
            
            return view('admin.tutorials.show', compact('tutorial'));
        } catch (\Exception $e) {
            return redirect()
                ->route('admin.tutorials.index')
                ->with('error', 'Tutorial not found.');
        }
    }

    /**
     * Show the form for editing the specified tutorial.
     *
     * @param  int  $id
     * @return \Illuminate\View\View
     */
    public function edit($id)
    {
        try {
            $tutorial = Tutorial::findOrFail($id);
            $categories = ['Hardware', 'Software', 'Networking', 'General'];
            $difficultyLevels = ['beginner', 'intermediate', 'advanced'];
            
            return view('admin.tutorials.edit', compact('tutorial', 'categories', 'difficultyLevels'));
        } catch (\Exception $e) {
            return redirect()
                ->route('admin.tutorials.index')
                ->with('error', 'Tutorial not found.');
        }
    }

    /**
     * Update the specified tutorial in the database.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(Request $request, $id)
    {
        try {
            $tutorial = Tutorial::findOrFail($id);
            
            $validated = $request->validate([
                'title' => ['required', 'string', 'max:255'],
                'description' => ['required', 'string'],
                'content' => ['required', 'string'],
                'category' => ['required', 'string', 'max:100'],
                'difficulty_level' => ['required', 'in:beginner,intermediate,advanced'],
                'duration_minutes' => ['nullable', 'integer', 'min:1'],
                'video_id' => ['nullable', 'string', 'max:100'],
                'thumbnail' => ['nullable', 'image', 'max:2048'],
                'is_published' => ['boolean'],
            ]);
            
            // Handle thumbnail upload
            if ($request->hasFile('thumbnail')) {
                // Delete old thumbnail if exists
                if ($tutorial->thumbnail_path) {
                    \Storage::disk('public')->delete($tutorial->thumbnail_path);
                }
                
                $validated['thumbnail_path'] = $request->file('thumbnail')
                    ->store('tutorials', 'public');
            }
            
            // Update published_at timestamp
            if ($request->boolean('is_published') && !$tutorial->is_published) {
                $validated['published_at'] = now();
            } elseif (!$request->boolean('is_published')) {
                $validated['published_at'] = null;
            }
            
            // Update slug if title changed
            if ($validated['title'] !== $tutorial->title) {
                $validated['slug'] = Str::slug($validated['title']);
            }
            
            $tutorial->update($validated);
            
            return redirect()
                ->route('admin.tutorials.index')
                ->with('success', 'Tutorial updated successfully!');
        } catch (\Exception $e) {
            return back()
                ->withInput()
                ->with('error', 'Failed to update tutorial. Please try again.');
        }
    }

    /**
     * Soft delete the specified tutorial.
     *
     * @param  int  $id
     * @return \Illuminate\Http\RedirectResponse
     */
    public function destroy($id)
    {
        try {
            $tutorial = Tutorial::findOrFail($id);
            
            // Delete thumbnail if exists
            if ($tutorial->thumbnail_path) {
                \Storage::disk('public')->delete($tutorial->thumbnail_path);
            }
            
            $tutorial->delete();
            
            return redirect()
                ->route('admin.tutorials.index')
                ->with('success', 'Tutorial deleted successfully!');
        } catch (\Exception $e) {
            return back()->with('error', 'Failed to delete tutorial. Please try again.');
        }
    }

    /**
     * Toggle tutorial publish status.
     *
     * @param  int  $id
     * @return \Illuminate\Http\RedirectResponse
     */
    public function togglePublish($id)
    {
        try {
            $tutorial = Tutorial::findOrFail($id);
            
            $tutorial->update([
                'is_published' => !$tutorial->is_published,
                'published_at' => !$tutorial->is_published ? now() : null,
            ]);
            
            $status = $tutorial->is_published ? 'published' : 'unpublished';
            
            return back()->with('success', "Tutorial {$status} successfully!");
        } catch (\Exception $e) {
            return back()->with('error', 'Failed to toggle publish status. Please try again.');
        }
    }
}