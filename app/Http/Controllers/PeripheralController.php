<?php

namespace App\Http\Controllers;

use App\Models\LibraryPart;
use Illuminate\Http\Request;

class PeripheralController extends Controller
{
    public function index()
    {
        // Fetch available library parts from peripheral category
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
}