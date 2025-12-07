<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class LibraryPartsController extends Controller
{
    /**
     * Get core components data
     */
    private function getCoreComponentsData()
    {
        return [
            [
                'id' => 'cpu',
                'name' => 'CPU',
                'category' => 'Processor',
                'popularity' => 98,
                'search_count' => 18950,
                'image' => '/images/components/cpu.png',
                'short_desc' => 'Central Processing Unit - Brain of the computer',
                'full_description' => 'The CPU is the brain of your computer, executing instructions and performing calculations for all tasks. It processes data, runs programs, and manages all operations. Modern CPUs feature multiple cores for parallel processing, high clock speeds for fast performance, and advanced architectures for efficiency. Popular brands include Intel with their Core series and AMD with their Ryzen lineup.',
                'key_features' => [
                    'Cores: 4-64 cores',
                    'Clock Speed: 2.5GHz - 5.8GHz+',
                    'Brands: Intel, AMD',
                    'Socket: LGA1700, AM5'
                ],
                'use_cases' => [
                    'Gaming performance',
                    'Video editing',
                    'Programming',
                    'Multitasking'
                ]
            ],
            [
                'id' => 'storage',
                'name' => 'Storage Drive',
                'category' => 'Storage',
                'popularity' => 95,
                'search_count' => 16200,
                'image' => '/images/components/storage-drive.png',
                'short_desc' => 'Store your data with speed - SSD and HDD options',
                'full_description' => 'Storage drives hold all your data, from the operating system to personal files. SSDs (Solid State Drives) offer lightning-fast speeds with no moving parts, while HDDs (Hard Disk Drives) provide affordable bulk storage. NVMe SSDs use PCIe connections for maximum performance, ideal for boot drives and frequently accessed data. Consider using an SSD for your OS and applications, paired with an HDD for mass storage.',
                'key_features' => [
                    'Types: NVMe SSD, SATA SSD, HDD',
                    'Capacity: 128GB - 20TB+',
                    'Speed: Up to 7000MB/s (NVMe)',
                    'Interface: M.2, SATA, PCIe'
                ],
                'use_cases' => [
                    'Fast boot times',
                    'Game loading',
                    'File storage',
                    'Video projects'
                ]
            ],
            [
                'id' => 'ram',
                'name' => 'RAM',
                'category' => 'Memory',
                'popularity' => 92,
                'search_count' => 15800,
                'image' => '/images/components/ram.png',
                'short_desc' => 'Random Access Memory - Temporary workspace for active tasks',
                'full_description' => 'RAM provides temporary storage for data your CPU needs quick access to. More RAM allows you to run more programs simultaneously and handle larger files. Modern DDR4 and DDR5 modules offer high speeds and low latency. Capacity typically ranges from 8GB to 64GB+ for consumer systems. Dual-channel configurations improve performance by allowing simultaneous data access.',
                'key_features' => [
                    'Type: DDR4, DDR5',
                    'Capacity: 8GB - 128GB+',
                    'Speed: 2400MHz - 7200MHz+',
                    'Configuration: Dual/Quad Channel'
                ],
                'use_cases' => [
                    'Multitasking',
                    'Content creation',
                    'Gaming',
                    'Virtual machines'
                ]
            ],
            [
                'id' => 'motherboard',
                'name' => 'Motherboard',
                'category' => 'System Board',
                'popularity' => 88,
                'search_count' => 14300,
                'image' => '/images/components/motherboard.png',
                'short_desc' => 'Main circuit board connecting all components',
                'full_description' => 'The motherboard is the central hub connecting all PC components. It determines compatibility with CPU, RAM, and expansion cards through its socket type, chipset, and slots. Form factors like ATX, Micro-ATX, and Mini-ITX affect size and expansion options. Key features include PCIe slots for graphics cards, M.2 slots for SSDs, USB ports, and built-in networking. Choose based on your CPU, desired features, and case size.',
                'key_features' => [
                    'Form Factor: ATX, Micro-ATX, Mini-ITX',
                    'Chipset: Intel Z790, AMD X670',
                    'Slots: PCIe 5.0, M.2, RAM',
                    'Features: WiFi, RGB, USB-C'
                ],
                'use_cases' => [
                    'System foundation',
                    'Component integration',
                    'Expansion options',
                    'Feature connectivity'
                ]
            ],
            [
                'id' => 'psu',
                'name' => 'PSU',
                'category' => 'Power Supply',
                'popularity' => 78,
                'search_count' => 12100,
                'image' => '/images/components/psu.png',
                'short_desc' => 'Power Supply Unit - Delivers stable power to all components',
                'full_description' => 'The PSU converts AC power from your wall outlet to DC power for your PC components. Wattage determines how many components you can power, while efficiency ratings (80+ Bronze to Titanium) indicate how much power is wasted as heat. Modular PSUs allow you to use only the cables you need for cleaner builds. Important features include sufficient PCIe connectors for graphics cards, stable voltage rails, and quality protection circuits.',
                'key_features' => [
                    'Wattage: 450W - 1600W+',
                    'Efficiency: 80+ Bronze to Titanium',
                    'Type: Modular, Semi, Non-modular',
                    'Protection: OVP, UVP, OCP, SCP'
                ],
                'use_cases' => [
                    'Reliable power delivery',
                    'System stability',
                    'Cable management',
                    'Energy efficiency'
                ]
            ]
        ];
    }

    /**
     * Show core components page
     */
    public function coreComponents()
    {
        $components = $this->getCoreComponentsData();
        return view('libraryparts.core-components', compact('components'));
    }

    /**
     * Show graphics page
     */
    public function graphics()
    {
        return view('libraryparts.graphics');
    }

    /**
     * Show peripheral page
     */
    public function peripheral()
    {
        return view('libraryparts.peripheral');
    }

    /**
     * Show network page
     */
    public function network()
    {
        return view('libraryparts.network');
    }

    /**
     * Show external devices page
     */
    public function external()
    {
        return view('libraryparts.external');
    }
}