<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\LibraryPart;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * Library Part Management Controller
 * 
 * Handles all CRUD operations for library parts management in the admin panel.
 */
class LibraryPartController extends Controller
{
    /**
     * Display a listing of library parts with search and filter options.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\View\View
     */
    public function index(Request $request)
    {
        try {
            $query = LibraryPart::query();
            
            // Search by name or description
            if ($request->filled('search')) {
                $search = $request->search;
                $query->where(function($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                      ->orWhere('description', 'like', "%{$search}%");
                });
            }
            
            // Filter by category
            if ($request->filled('category')) {
                $query->where('category', $request->category);
            }
            
            // Filter by featured status
            if ($request->filled('featured')) {
                $query->where('is_featured', $request->featured === 'yes');
            }
            
            // Filter by availability
            if ($request->filled('available')) {
                $query->where('is_available', $request->available === 'yes');
            }
            
            // Apply sorting
            $sortField = $request->get('sort', 'created_at');
            $sortDirection = $request->get('direction', 'desc');
            $query->orderBy($sortField, $sortDirection);
            
            $parts = $query->paginate(15)->withQueryString();
            
            return view('admin.library-parts.index', compact('parts'));
        } catch (\Exception $e) {
            return back()->with('error', 'Failed to load library parts. Please try again.');
        }
    }

    /**
     * Show the form for creating a new library part.
     *
     * @return \Illuminate\View\View
     */
    public function create()
    {
        return view('admin.library-parts.create');
    }

    /**
     * Store a newly created library part in the database.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                'name' => ['required', 'string', 'max:255'],
                'category' => ['required', 'string', 'max:100'],
                'description' => ['required', 'string'],
                'image' => ['nullable', 'image', 'max:2048'],
                'is_featured' => ['boolean'],
                'is_available' => ['boolean'],
            ]);
            
            // Handle image upload
            if ($request->hasFile('image')) {
                $validated['image_path'] = $request->file('image')
                    ->store('library-parts', 'public');
            }
            
            // Generate slug from name
            $validated['slug'] = Str::slug($validated['name']);
            
            LibraryPart::create($validated);
            
            return redirect()
                ->route('admin.library-parts.index')
                ->with('success', 'Library part created successfully!');
        } catch (\Exception $e) {
            return back()
                ->withInput()
                ->with('error', 'Failed to create library part. Please try again.');
        }
    }

    /**
     * Display the specified library part.
     *
     * @param  int  $id
     * @return \Illuminate\View\View
     */
    public function show($id)
    {
        try {
            $part = LibraryPart::findOrFail($id);
            
            return view('admin.library-parts.show', compact('part'));
        } catch (\Exception $e) {
            return redirect()
                ->route('admin.library-parts.index')
                ->with('error', 'Library part not found.');
        }
    }

    /**
     * Show the form for editing the specified library part.
     *
     * @param  int  $id
     * @return \Illuminate\View\View
     */
    public function edit($id)
    {
        try {
            $part = LibraryPart::findOrFail($id);
            
            return view('admin.library-parts.edit', compact('part'));
        } catch (\Exception $e) {
            return redirect()
                ->route('admin.library-parts.index')
                ->with('error', 'Library part not found.');
        }
    }

    /**
     * Update the specified library part in the database.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(Request $request, $id)
    {
        try {
            $part = LibraryPart::findOrFail($id);
            
            $validated = $request->validate([
                'name' => ['required', 'string', 'max:255'],
                'category' => ['required', 'string', 'max:100'],
                'description' => ['required', 'string'],
                'image' => ['nullable', 'image', 'max:2048'],
                'is_featured' => ['boolean'],
                'is_available' => ['boolean'],
            ]);
            
            // Handle image upload
            if ($request->hasFile('image')) {
                // Delete old image if exists
                if ($part->image_path) {
                    Storage::disk('public')->delete($part->image_path);
                }
                
                $validated['image_path'] = $request->file('image')
                    ->store('library-parts', 'public');
            }
            
            // Update slug if name changed
            if ($validated['name'] !== $part->name) {
                $validated['slug'] = Str::slug($validated['name']);
            }
            
            $part->update($validated);
            
            return redirect()
                ->route('admin.library-parts.index')
                ->with('success', 'Library part updated successfully!');
        } catch (\Exception $e) {
            return back()
                ->withInput()
                ->with('error', 'Failed to update library part. Please try again.');
        }
    }

    /**
     * Soft delete the specified library part.
     *
     * @param  int  $id
     * @return \Illuminate\Http\RedirectResponse
     */
    public function destroy($id)
    {
        try {
            $part = LibraryPart::findOrFail($id);
            
            // Delete image if exists
            if ($part->image_path) {
                Storage::disk('public')->delete($part->image_path);
            }
            
            $part->delete();
            
            return redirect()
                ->route('admin.library-parts.index')
                ->with('success', 'Library part deleted successfully!');
        } catch (\Exception $e) {
            return back()->with('error', 'Failed to delete library part. Please try again.');
        }
    }

    /**
     * Toggle library part featured status.
     *
     * @param  int  $id
     * @return \Illuminate\Http\RedirectResponse
     */
    public function toggleFeatured($id)
    {
        try {
            $part = LibraryPart::findOrFail($id);
            
            $part->update(['is_featured' => !$part->is_featured]);
            
            $status = $part->is_featured ? 'featured' : 'unfeatured';
            
            return back()->with('success', "Library part marked as {$status} successfully!");
        } catch (\Exception $e) {
            return back()->with('error', 'Failed to toggle featured status. Please try again.');
        }
    }

    /**
     * Toggle library part availability status.
     *
     * @param  int  $id
     * @return \Illuminate\Http\RedirectResponse
     */
    public function toggleAvailability($id)
    {
        try {
            $part = LibraryPart::findOrFail($id);
            
            $part->update(['is_available' => !$part->is_available]);
            
            $status = $part->is_available ? 'available' : 'unavailable';
            
            return back()->with('success', "Library part marked as {$status} successfully!");
        } catch (\Exception $e) {
            return back()->with('error', 'Failed to toggle availability status. Please try again.');
        }
    }
}