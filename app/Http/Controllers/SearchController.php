<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class SearchController extends Controller
{
    /**
     * Handle search queries and redirect to appropriate pages
     */
    public function search(Request $request)
    {
        $query = strtolower(trim($request->input('q', '')));
        
        if (empty($query)) {
            return redirect()->route('home.page');
        }
        
        // Define keyword mappings to routes
        $mappings = [
            // Home page
            'home' => ['home', 'main', 'index', 'start'],
            
            // About page
            'about' => ['about', 'info', 'information', 'team', 'contact'],
            
            // Tutorial page
            'tutorial' => ['tutorial', 'guide', 'help', 'learn', 'learning', 'howto', 'how-to', 'instruction'],
            
            // Login page
            'login' => ['login', 'signin', 'sign-in', 'log-in'],
            
            // Signup page
            'signup.step1' => ['signup', 'register', 'sign-up', 'registration', 'create account', 'join'],
            
            // Profile page
            'profile' => ['profile', 'account', 'user', 'settings'],
            
            // Library Parts - Core Components
            'parts.parts.core' => [
                'core', 'core components', 'cpu', 'processor', 'motherboard', 'mobo', 
                'ram', 'memory', 'psu', 'power supply', 'storage', 'ssd', 'hdd',
                'hard drive', 'case', 'chassis', 'cooler', 'cooling'
            ],
            
            // Library Parts - Graphics
            'parts.graphics' => [
                'graphics', 'graphics card', 'gpu', 'video card', 'vga', 
                'display adapter', 'performance', 'gaming'
            ],
            
            // Library Parts - Peripheral
            'parts.peripheral' => [
                'peripheral', 'peripherals', 'keyboard', 'mouse', 'monitor', 
                'display', 'screen', 'headset', 'headphone', 'speaker', 
                'microphone', 'mic', 'webcam', 'camera'
            ],
            
            // Library Parts - Network
            'parts.network' => [
                'network', 'networking', 'router', 'switch', 'ethernet', 
                'wifi', 'wi-fi', 'wireless', 'modem', 'nic', 'network card',
                'lan', 'internet', 'connectivity', 'cable', 'access point'
            ],
            
            // Library Parts - External
            'parts.external' => [
                'external', 'external devices', 'printer', 'scanner', 
                'projector', 'external drive', 'usb', 'backup'
            ]
        ];
        
        // Search for matching route
        $matchedRoute = $this->findMatchingRoute($query, $mappings);
        
        if ($matchedRoute) {
            return redirect()->route($matchedRoute);
        }
        
        // If no match found, redirect to home page
        return redirect()->route('home.page');
    }
    
    /**
     * Find the best matching route based on query and keyword mappings
     */
    private function findMatchingRoute(string $query, array $mappings): ?string
    {
        // First, try exact match
        foreach ($mappings as $route => $keywords) {
            if (in_array($query, $keywords)) {
                return $route;
            }
        }
        
        // Then, try partial match (query contains keyword or keyword contains query)
        foreach ($mappings as $route => $keywords) {
            foreach ($keywords as $keyword) {
                if (str_contains($query, $keyword) || str_contains($keyword, $query)) {
                    return $route;
                }
            }
        }
        
        return null;
    }
}