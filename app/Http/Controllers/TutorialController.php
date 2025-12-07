<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class TutorialController extends Controller
{
    /**
     * Display the tutorial page with video gallery.
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        $videos = [
            // First Section (12 videos)
            [
                'id' => 'b2pd3Y6aBag',
                'title' => 'Motherboard Explained',
                'description' => 'Dive deep into the backbone of every PC - the motherboard. Learn about chipsets, expansion slots, and how this crucial component connects everything together.',
                'section' => 1
            ],
            [
                'id' => 'vqs_0W-MSB0',
                'title' => 'How a CPU Works in 100 Seconds',
                'description' => 'A quick and comprehensive overview of how the brain of your computer processes instructions at lightning speed.',
                'section' => 1
            ],
            [
                'id' => 'h9Z4oGN89MU',
                'title' => 'How Graphics Cards Work',
                'description' => 'Explore GPU architecture and understand how graphics cards render stunning visuals and accelerate computational tasks.',
                'section' => 1
            ],
            [
                'id' => '-aQOv3T7P8E',
                'title' => 'What Is RAM and What Does It Do?',
                'description' => 'Discover the role of Random Access Memory in your system and why it\'s essential for smooth multitasking and performance.',
                'section' => 1
            ],
            [
                'id' => 'iTD6Sayd8uw',
                'title' => 'Water Cooling Explained',
                'description' => 'Learn about liquid cooling systems, their components, and how they keep high-performance PCs running cool under pressure.',
                'section' => 1
            ],
            [
                'id' => '1vO9l1idWac',
                'title' => 'Every Type of Data Storage Explained',
                'description' => 'From HDDs to SSDs and NVMe drives, understand the different storage technologies and which one suits your needs best.',
                'section' => 1
            ],
            [
                'id' => 'vZupIBqKHqM',
                'title' => 'The Most Important GPU of 2025',
                'description' => 'Get insights into the latest graphics card innovations and what makes them game-changers for modern computing.',
                'section' => 1
            ],
            [
                'id' => 'nEAyY9dzAZ0',
                'title' => 'Watch This BEFORE You Buy a Monitor!',
                'description' => 'Essential buying guide covering refresh rates, resolution, panel types, and features to consider for your perfect display.',
                'section' => 1
            ],
            [
                'id' => '0Sl12wbNjj0',
                'title' => 'Common Input Devices',
                'description' => 'Overview of keyboards, mice, and other input peripherals that make interacting with your computer seamless.',
                'section' => 1
            ],
            [
                'id' => 'y2kg3MOk1sY',
                'title' => 'Computer & Technology Basics Course',
                'description' => 'A comprehensive beginner-friendly course covering fundamental computer concepts and technology principles.',
                'section' => 1
            ],
            [
                'id' => 'cZs6kh0WFRY',
                'title' => 'Computer Components For Dummies',
                'description' => 'Perfect for beginners - learn about all major PC components in simple, easy-to-understand language.',
                'section' => 1
            ],
            [
                'id' => '3vSnVvtv_PQ',
                'title' => 'Computer Hardware Basics Explained',
                'description' => 'Explore the essential hardware components that make up a modern computer system with hands-on demonstrations.',
                'section' => 1
            ],
            
            // Second Section (8 videos)
            [
                'id' => 'ZW1wcoERoDU',
                'title' => 'Power Supplies and 80 Plus Ratings',
                'description' => 'Understand PSU efficiency ratings, wattage requirements, and how to choose the right power supply for your build.',
                'section' => 2
            ],
            [
                'id' => 'Vc16CCAAz7Q',
                'title' => 'Routers vs. Switches vs. Access Points',
                'description' => 'Demystify network equipment and learn the differences between routers, switches, and wireless access points.',
                'custom_thumbnail' => '/images/thumbnails/routers-switches-thumbnail.png',
                'section' => 2
            ],
            [
                'id' => 'HLziLmaYsO0',
                'title' => 'What is Ethernet?',
                'description' => 'Learn about wired networking technology, cable categories, and why ethernet still matters in the wireless age.',
                'section' => 2
            ],
            [
                'id' => 'VBYYgJBAilQ',
                'title' => 'Installing a Wireless Network Adapter',
                'description' => 'Step-by-step guide to installing a PCI-e wireless adapter and getting your PC connected to Wi-Fi networks.',
                'section' => 2
            ],
            [
                'id' => 'cVjbmdtmaB8',
                'title' => 'USB Flash Drives Every PC User Needs',
                'description' => 'Discover essential USB drives and portable storage solutions that every computer user should have.',
                'section' => 2
            ],
            [
                'id' => 'Z9KQ2fDDTOA',
                'title' => 'Should You Buy a Cheap Projector in 2025?',
                'description' => 'Budget projector buying guide covering brightness, resolution, and value propositions for different use cases.',
                'section' => 2
            ],
            [
                'id' => '1cyMTl_QXSc',
                'title' => 'SSD vs Hard Drive vs Hybrid Drive',
                'description' => 'Compare different storage technologies and understand the performance, capacity, and cost trade-offs.',
                'section' => 2
            ],
            [
                'id' => 'iiTdfcLhxbk',
                'title' => 'Best Computer Speakers of 2025',
                'description' => 'Audio setup recommendations and speaker reviews to enhance your PC audio experience.',
                'section' => 2
            ],
        ];

        return view('tutorial.tutorial', compact('videos'));
    }
}