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
        
        $categories = $tutorials
            ->pluck('category')
            ->filter()
            ->unique()
            ->sort()
            ->values()
            ->toArray();

        $videos = $tutorials->values()->map(function ($tutorial) {
            return [
                'id' => $tutorial->video_id,
                'url' => route('tutorial.show', $tutorial->slug),
                'title' => $tutorial->title,
                'description' => $tutorial->description,
                'category' => $tutorial->category,
                'difficulty_level' => $tutorial->difficulty_level,
                'duration' => $tutorial->formatted_duration,
                'views' => $tutorial->view_count,
                'thumbnail' => $tutorial->thumbnail_url
                    ?: "https://img.youtube.com/vi/{$tutorial->video_id}/maxresdefault.jpg",
                'thumbnail_fallbacks' => [
                    "https://img.youtube.com/vi/{$tutorial->video_id}/hqdefault.jpg",
                    asset('images/tutorial-fallback.png'),
                ],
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
