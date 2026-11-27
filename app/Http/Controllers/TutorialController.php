<?php

namespace App\Http\Controllers;

use App\Models\Tutorial;
use Illuminate\Http\Request;

class TutorialController extends Controller
{
    /**
     * Display the tutorial page with video gallery from database.
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        // Fetch only published tutorials from database
        $tutorials = Tutorial::published()
            ->orderBy('published_at', 'desc')
            ->get();
        
        // Hardcode categories to match admin panel dropdown
        $categories = [
            'Hardware',
            'Software',
            'Networking',
            'Troubleshooting',
            'Assembly',
            'Maintenance',
        ];
        
        // Transform tutorials to match the expected format for the view
        // Assign sections dynamically: first half to section 1, second half to section 2
        $totalTutorials = $tutorials->count();
        $section1Count = ceil($totalTutorials / 2);
        
        $videos = $tutorials->values()->map(function ($tutorial, $index) use ($section1Count) {
            return [
                'id' => $tutorial->video_id,
                'title' => $tutorial->title,
                'description' => $tutorial->description,
                'category' => $tutorial->category, // Keep original case from database
                'difficulty_level' => $tutorial->difficulty_level,
                'duration' => $tutorial->formatted_duration,
                'thumbnail' => $tutorial->thumbnail_url
                    ?: "https://img.youtube.com/vi/{$tutorial->video_id}/maxresdefault.jpg",
                'thumbnail_fallbacks' => [
                    "https://img.youtube.com/vi/{$tutorial->video_id}/hqdefault.jpg",
                    asset('images/tutorial-fallback.png'),
                ],
                'section' => ($index < $section1Count) ? 1 : 2,
            ];
        })->values()->toArray();

        return view('tutorial.tutorial', compact('videos', 'categories'));
    }

    /**
     * Display a specific tutorial and increment view count.
     *
     * @param  string  $slug
     * @return \Illuminate\View\View
     */
    public function show($slug)
    {
        $tutorial = Tutorial::published()
            ->where('slug', $slug)
            ->firstOrFail();
        
        // Increment view count
        $tutorial->incrementViews();
        
        return view('tutorial.show', compact('tutorial'));
    }
}
