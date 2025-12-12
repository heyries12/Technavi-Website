<?php

namespace App\Http\Controllers;

use App\Models\LibraryPart;
use Illuminate\Http\Request;

class LibraryPartsController extends Controller
{
    /**
     * Show core components page with database data
     */
    public function coreComponents()
    {
        // Fetch available library parts from core component category
        $components = LibraryPart::available()
            ->where('category', 'CORE COMPONENTS')
            ->orderBy('is_featured', 'desc')
            ->orderBy('name', 'asc')
            ->get()
            ->map(function ($part) {
                return [
                    'id' => $part->slug,
                    'name' => $part->name,
                    'fullName' => $part->name,
                    'category' => $part->category,
                    'image' => $part->image_path ? asset('storage/' . $part->image_path) : '/images/components/' . strtolower(str_replace(' ', '-', $part->name)) . '.png',
                    'description' => $part->description ?? 'No description available.',
                    'function' => $part->description ? substr($part->description, 0, 150) : 'Essential computer component',
                ];
            })
            ->toArray();

        return view('libraryparts.core-components', compact('components'));
    }

    /**
     * Show graphics page with database data
     */
    public function graphics()
    {
        $components = LibraryPart::available()
            ->where('category', 'GRAPHICS & PERFORMANCE')
            ->orderBy('is_featured', 'desc')
            ->orderBy('name', 'asc')
            ->get()
            ->map(function ($part) {
                return [
                    'id' => $part->slug,
                    'name' => $part->name,
                    'fullName' => $part->name,
                    'category' => $part->category,
                    'image' => $part->image_path ? asset('storage/' . $part->image_path) : '/images/components/' . strtolower(str_replace(' ', '-', $part->name)) . '.png',
                    'description' => $part->description ?? 'No description available.',
                    'function' => $part->description ? substr($part->description, 0, 150) : 'High-performance graphics component',
                ];
            })
            ->toArray();

        return view('libraryparts.graphics', compact('components'));
    }

    /**
     * Show peripheral page with database data
     */
    public function peripheral()
    {
        $components = LibraryPart::available()
            ->where('category', 'PERIPHERAL DEVICES')
            ->orderBy('is_featured', 'desc')
            ->orderBy('name', 'asc')
            ->get()
            ->map(function ($part) {
                return [
                    'id' => $part->slug,
                    'name' => $part->name,
                    'fullName' => $part->name,
                    'category' => $part->category,
                    'image' => $part->image_path ? asset('storage/' . $part->image_path) : '/images/components/' . strtolower(str_replace(' ', '-', $part->name)) . '.png',
                    'description' => $part->description ?? 'No description available.',
                    'function' => $part->description ? substr($part->description, 0, 150) : 'Peripheral device for enhanced functionality',
                ];
            })
            ->toArray();

        return view('libraryparts.peripheral', compact('components'));
    }

    /**
     * Show network page with database data
     */
    public function network()
    {
        $components = LibraryPart::available()
            ->where('category', 'NETWORK & CONNECTIVITY')
            ->orderBy('is_featured', 'desc')
            ->orderBy('name', 'asc')
            ->get()
            ->map(function ($part) {
                return [
                    'id' => $part->slug,
                    'name' => $part->name,
                    'fullName' => $part->name,
                    'category' => $part->category,
                    'image' => $part->image_path ? asset('storage/' . $part->image_path) : '/images/components/' . strtolower(str_replace(' ', '-', $part->name)) . '.png',
                    'description' => $part->description ?? 'No description available.',
                    'function' => $part->description ? substr($part->description, 0, 150) : 'Network connectivity component',
                ];
            })
            ->toArray();

        return view('libraryparts.network', compact('components'));
    }

    /**
     * Show external devices page with database data
     */
    public function external()
    {
        $components = LibraryPart::available()
            ->where('category', 'EXTERNAL DEVICES')
            ->orderBy('is_featured', 'desc')
            ->orderBy('name', 'asc')
            ->get()
            ->map(function ($part) {
                return [
                    'id' => $part->slug,
                    'name' => $part->name,
                    'fullName' => $part->name,
                    'category' => $part->category,
                    'image' => $part->image_path ? asset('storage/' . $part->image_path) : '/images/components/' . strtolower(str_replace(' ', '-', $part->name)) . '.png',
                    'description' => $part->description ?? 'No description available.',
                    'function' => $part->description ? substr($part->description, 0, 150) : 'External device component',
                ];
            })
            ->toArray();

        return view('libraryparts.external', compact('components'));
    }

    /**
     * Display a specific library part.
     *
     * @param  string  $slug
     * @return \Illuminate\View\View
     */
    public function show($slug)
    {
        $part = LibraryPart::available()
            ->where('slug', $slug)
            ->firstOrFail();
        
        return view('libraryparts.show', compact('part'));
    }
}