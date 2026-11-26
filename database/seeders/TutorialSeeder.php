<?php

namespace Database\Seeders;

use App\Models\Tutorial;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class TutorialSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get admin user or create one
        $admin = User::where('role', 'admin')->first();
        if (!$admin) {
            $this->command->error('No admin user found. Please run AdminUserSeeder first.');
            return;
        }

        $tutorials = [
            // First Section (12 videos)
            [
                'title' => 'Motherboard Explained',
                'video_id' => 'b2pd3Y6aBag',
                'description' => 'Dive deep into the backbone of every PC - the motherboard. Learn about chipsets, expansion slots, and how this crucial component connects everything together.',
                'content' => '<p>Dive deep into the backbone of every PC - the motherboard. Learn about chipsets, expansion slots, and how this crucial component connects everything together.</p>',
                'category' => 'CORE COMPONENTS',
                'difficulty_level' => 'beginner',
                'duration_minutes' => 15,
                'is_published' => true,
                'published_at' => now(),
                'author_id' => $admin->id,
            ],
            [
                'title' => 'How a CPU Works in 100 Seconds',
                'video_id' => 'vqs_0W-MSB0',
                'description' => 'A quick and comprehensive overview of how the brain of your computer processes instructions at lightning speed.',
                'content' => '<p>A quick and comprehensive overview of how the brain of your computer processes instructions at lightning speed.</p>',
                'category' => 'CORE COMPONENTS',
                'difficulty_level' => 'beginner',
                'duration_minutes' => 2,
                'is_published' => true,
                'published_at' => now(),
                'author_id' => $admin->id,
            ],
            [
                'title' => 'How Graphics Cards Work',
                'video_id' => 'h9Z4oGN89MU',
                'description' => 'Explore GPU architecture and understand how graphics cards render stunning visuals and accelerate computational tasks.',
                'content' => '<p>Explore GPU architecture and understand how graphics cards render stunning visuals and accelerate computational tasks.</p>',
                'category' => 'GRAPHICS & PERFORMANCE',
                'difficulty_level' => 'intermediate',
                'duration_minutes' => 12,
                'is_published' => true,
                'published_at' => now(),
                'author_id' => $admin->id,
            ],
            [
                'title' => 'What Is RAM and What Does It Do?',
                'video_id' => '-aQOv3T7P8E',
                'description' => 'Discover the role of Random Access Memory in your system and why it\'s essential for smooth multitasking and performance.',
                'content' => '<p>Discover the role of Random Access Memory in your system and why it\'s essential for smooth multitasking and performance.</p>',
                'category' => 'CORE COMPONENTS',
                'difficulty_level' => 'beginner',
                'duration_minutes' => 10,
                'is_published' => true,
                'published_at' => now(),
                'author_id' => $admin->id,
            ],
            [
                'title' => 'Water Cooling Explained',
                'video_id' => 'iTD6Sayd8uw',
                'description' => 'Learn about liquid cooling systems, their components, and how they keep high-performance PCs running cool under pressure.',
                'content' => '<p>Learn about liquid cooling systems, their components, and how they keep high-performance PCs running cool under pressure.</p>',
                'category' => 'CORE COMPONENTS',
                'difficulty_level' => 'intermediate',
                'duration_minutes' => 18,
                'is_published' => true,
                'published_at' => now(),
                'author_id' => $admin->id,
            ],
            [
                'title' => 'Every Type of Data Storage Explained',
                'video_id' => '1vO9l1idWac',
                'description' => 'From HDDs to SSDs and NVMe drives, understand the different storage technologies and which one suits your needs best.',
                'content' => '<p>From HDDs to SSDs and NVMe drives, understand the different storage technologies and which one suits your needs best.</p>',
                'category' => 'CORE COMPONENTS',
                'difficulty_level' => 'intermediate',
                'duration_minutes' => 14,
                'is_published' => true,
                'published_at' => now(),
                'author_id' => $admin->id,
            ],
            [
                'title' => 'The Most Important GPU of 2025',
                'video_id' => 'vZupIBqKHqM',
                'description' => 'Get insights into the latest graphics card innovations and what makes them game-changers for modern computing.',
                'content' => '<p>Get insights into the latest graphics card innovations and what makes them game-changers for modern computing.</p>',
                'category' => 'GRAPHICS & PERFORMANCE',
                'difficulty_level' => 'intermediate',
                'duration_minutes' => 20,
                'is_published' => true,
                'published_at' => now(),
                'author_id' => $admin->id,
            ],
            [
                'title' => 'Watch This BEFORE You Buy a Monitor!',
                'video_id' => 'nEAyY9dzAZ0',
                'description' => 'Essential buying guide covering refresh rates, resolution, panel types, and features to consider for your perfect display.',
                'content' => '<p>Essential buying guide covering refresh rates, resolution, panel types, and features to consider for your perfect display.</p>',
                'category' => 'PERIPHERAL DEVICES',
                'difficulty_level' => 'beginner',
                'duration_minutes' => 16,
                'is_published' => true,
                'published_at' => now(),
                'author_id' => $admin->id,
            ],
            [
                'title' => 'Common Input Devices',
                'video_id' => '0Sl12wbNjj0',
                'description' => 'Overview of keyboards, mice, and other input peripherals that make interacting with your computer seamless.',
                'content' => '<p>Overview of keyboards, mice, and other input peripherals that make interacting with your computer seamless.</p>',
                'category' => 'PERIPHERAL DEVICES',
                'difficulty_level' => 'beginner',
                'duration_minutes' => 8,
                'is_published' => true,
                'published_at' => now(),
                'author_id' => $admin->id,
            ],
            [
                'title' => 'Computer & Technology Basics Course',
                'video_id' => 'y2kg3MOk1sY',
                'description' => 'A comprehensive beginner-friendly course covering fundamental computer concepts and technology principles.',
                'content' => '<p>A comprehensive beginner-friendly course covering fundamental computer concepts and technology principles.</p>',
                'category' => 'CORE COMPONENTS',
                'difficulty_level' => 'beginner',
                'duration_minutes' => 45,
                'is_published' => true,
                'published_at' => now(),
                'author_id' => $admin->id,
            ],
            [
                'title' => 'Computer Components For Dummies',
                'video_id' => 'cZs6kh0WFRY',
                'description' => 'Perfect for beginners - learn about all major PC components in simple, easy-to-understand language.',
                'content' => '<p>Perfect for beginners - learn about all major PC components in simple, easy-to-understand language.</p>',
                'category' => 'CORE COMPONENTS',
                'difficulty_level' => 'beginner',
                'duration_minutes' => 25,
                'is_published' => true,
                'published_at' => now(),
                'author_id' => $admin->id,
            ],
            [
                'title' => 'Computer Hardware Basics Explained',
                'video_id' => '3vSnVvtv_PQ',
                'description' => 'Explore the essential hardware components that make up a modern computer system with hands-on demonstrations.',
                'content' => '<p>Explore the essential hardware components that make up a modern computer system with hands-on demonstrations.</p>',
                'category' => 'CORE COMPONENTS',
                'difficulty_level' => 'beginner',
                'duration_minutes' => 30,
                'is_published' => true,
                'published_at' => now(),
                'author_id' => $admin->id,
            ],
            
            // Second Section (8 videos)
            [
                'title' => 'Power Supplies and 80 Plus Ratings',
                'video_id' => 'ZW1wcoERoDU',
                'description' => 'Understand PSU efficiency ratings, wattage requirements, and how to choose the right power supply for your build.',
                'content' => '<p>Understand PSU efficiency ratings, wattage requirements, and how to choose the right power supply for your build.</p>',
                'category' => 'CORE COMPONENTS',
                'difficulty_level' => 'intermediate',
                'duration_minutes' => 12,
                'is_published' => true,
                'published_at' => now(),
                'author_id' => $admin->id,
            ],
            [
                'title' => 'Routers vs. Switches vs. Access Points',
                'video_id' => 'Vc16CCAAz7Q',
                'description' => 'Demystify network equipment and learn the differences between routers, switches, and wireless access points.',
                'content' => '<p>Demystify network equipment and learn the differences between routers, switches, and wireless access points.</p>',
                'category' => 'NETWORK & CONNECTIVITY',
                'difficulty_level' => 'intermediate',
                'duration_minutes' => 15,
                'thumbnail_path' => '/images/thumbnails/routers-switches-thumbnail.png',
                'is_published' => true,
                'published_at' => now(),
                'author_id' => $admin->id,
            ],
            [
                'title' => 'What is Ethernet?',
                'video_id' => 'HLziLmaYsO0',
                'description' => 'Learn about wired networking technology, cable categories, and why ethernet still matters in the wireless age.',
                'content' => '<p>Learn about wired networking technology, cable categories, and why ethernet still matters in the wireless age.</p>',
                'category' => 'NETWORK & CONNECTIVITY',
                'difficulty_level' => 'beginner',
                'duration_minutes' => 10,
                'is_published' => true,
                'published_at' => now(),
                'author_id' => $admin->id,
            ],
            [
                'title' => 'Installing a Wireless Network Adapter',
                'video_id' => 'VBYYgJBAilQ',
                'description' => 'Step-by-step guide to installing a PCI-e wireless adapter and getting your PC connected to Wi-Fi networks.',
                'content' => '<p>Step-by-step guide to installing a PCI-e wireless adapter and getting your PC connected to Wi-Fi networks.</p>',
                'category' => 'NETWORK & CONNECTIVITY',
                'difficulty_level' => 'beginner',
                'duration_minutes' => 8,
                'is_published' => true,
                'published_at' => now(),
                'author_id' => $admin->id,
            ],
            [
                'title' => 'USB Flash Drives Every PC User Needs',
                'video_id' => 'cVjbmdtmaB8',
                'description' => 'Discover essential USB drives and portable storage solutions that every computer user should have.',
                'content' => '<p>Discover essential USB drives and portable storage solutions that every computer user should have.</p>',
                'category' => 'EXTERNAL DEVICES',
                'difficulty_level' => 'beginner',
                'duration_minutes' => 12,
                'is_published' => true,
                'published_at' => now(),
                'author_id' => $admin->id,
            ],
            [
                'title' => 'Should You Buy a Cheap Projector in 2025?',
                'video_id' => 'Z9KQ2fDDTOA',
                'description' => 'Budget projector buying guide covering brightness, resolution, and value propositions for different use cases.',
                'content' => '<p>Budget projector buying guide covering brightness, resolution, and value propositions for different use cases.</p>',
                'category' => 'EXTERNAL DEVICES',
                'difficulty_level' => 'beginner',
                'duration_minutes' => 14,
                'is_published' => true,
                'published_at' => now(),
                'author_id' => $admin->id,
            ],
            [
                'title' => 'SSD vs Hard Drive vs Hybrid Drive',
                'video_id' => '1cyMTl_QXSc',
                'description' => 'Compare different storage technologies and understand the performance, capacity, and cost trade-offs.',
                'content' => '<p>Compare different storage technologies and understand the performance, capacity, and cost trade-offs.</p>',
                'category' => 'CORE COMPONENTS',
                'difficulty_level' => 'intermediate',
                'duration_minutes' => 11,
                'is_published' => true,
                'published_at' => now(),
                'author_id' => $admin->id,
            ],
            [
                'title' => 'Best Computer Speakers of 2025',
                'video_id' => 'iiTdfcLhxbk',
                'description' => 'Audio setup recommendations and speaker reviews to enhance your PC audio experience.',
                'content' => '<p>Audio setup recommendations and speaker reviews to enhance your PC audio experience.</p>',
                'category' => 'PERIPHERAL DEVICES',
                'difficulty_level' => 'beginner',
                'duration_minutes' => 18,
                'is_published' => true,
                'published_at' => now(),
                'author_id' => $admin->id,
            ],
        ];

        foreach ($tutorials as $tutorialData) {
            // Generate slug from title
            $tutorialData['slug'] = Str::slug($tutorialData['title']);
            Tutorial::updateOrCreate(['slug' => $tutorialData['slug']], $tutorialData);
        }
        
        $this->command->info('Tutorials seeded successfully!');
    }
}
