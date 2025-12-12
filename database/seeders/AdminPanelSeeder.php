<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Tutorial;
use App\Models\LibraryPart;

class AdminPanelSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create or get Admin User
        $admin = User::firstOrCreate(
            ['email' => 'admin@technavi.com'],
            [
                'name' => 'Admin User',
                'password' => Hash::make('admin123'),
                'role' => 'admin',
                'phone' => '+1234567890',
                'bio' => 'System Administrator - Managing Technavi PC Building Platform',
                'is_active' => true,
                'email_verified_at' => now(),
            ]
        );

        echo "✓ Admin user ready: admin@technavi.com\n";

        // Clear existing data to avoid duplicates
        Tutorial::truncate();
        LibraryPart::truncate();

        // Create Sample Tutorials
        $tutorials = [
            [
                'title' => 'Complete PC Building Guide for Beginners',
                'description' => 'Learn how to build your first gaming PC from scratch with this comprehensive beginner-friendly guide.',
                'content' => "# Introduction\n\nBuilding your first PC can seem daunting, but with the right guidance, it's easier than you think!\n\n## What You'll Need\n\n1. All your PC components\n2. A Phillips head screwdriver\n3. Cable ties for management\n4. Thermal paste (usually pre-applied)\n\n## Step-by-Step Process\n\n### 1. Prepare Your Workspace\nEnsure you have a clean, well-lit area to work.\n\n### 2. Install the CPU\nCarefully align the CPU with the socket on your motherboard.\n\n### 3. Install RAM\nPress firmly until you hear a click on both sides.\n\n### 4. Mount the Motherboard\nScrew in all standoffs and secure the motherboard.\n\n### 5. Install Storage\nConnect your SSD or HDD to the appropriate slots.\n\n### 6. Install Graphics Card\nAlign with the PCIe slot and press down firmly.\n\n### 7. Connect Power Supply\nConnect all necessary power cables.\n\n### 8. Cable Management\nOrganize cables neatly for better airflow.\n\n## Conclusion\n\nCongratulations! You've built your first PC.",
                'category' => 'PC Building',
                'difficulty_level' => 'beginner',
                'duration_minutes' => 120,
                'video_id' => 'dQw4w9WgXcQ',
                'is_published' => true,
                'published_at' => now()->subDays(10),
                'view_count' => 1523,
                'author_id' => $admin->id,
            ],
            [
                'title' => 'Advanced CPU Cooling Solutions',
                'description' => 'Explore advanced cooling techniques including custom water cooling loops and high-performance air coolers.',
                'content' => "# Advanced CPU Cooling\n\n## Why Advanced Cooling Matters\n\nFor overclocking and high-performance systems, proper cooling is essential.\n\n## Air Cooling Options\n\n### Tower Coolers\n- Noctua NH-D15\n- be quiet! Dark Rock Pro 4\n- Scythe Fuma 2\n\n### Low-Profile Coolers\n- Noctua NH-L12S\n- Cryorig C7\n\n## Liquid Cooling\n\n### AIO (All-in-One) Coolers\n- Easy installation\n- Pre-filled and sealed\n- Various radiator sizes (120mm, 240mm, 360mm)\n\n### Custom Water Cooling\n- Maximum cooling performance\n- Aesthetic customization\n- Requires maintenance\n\n## Installation Tips\n\n1. Clean the CPU surface thoroughly\n2. Apply thermal paste correctly (pea-sized dot)\n3. Ensure proper fan orientation\n4. Check clearance with RAM and case\n\n## Monitoring Temperatures\n\nUse software like HWMonitor or Core Temp to track temperatures.",
                'category' => 'Cooling',
                'difficulty_level' => 'advanced',
                'duration_minutes' => 45,
                'video_id' => 'abc123xyz',
                'is_published' => true,
                'published_at' => now()->subDays(5),
                'view_count' => 892,
                'author_id' => $admin->id,
            ],
            [
                'title' => 'Choosing the Right Graphics Card',
                'description' => 'Understand GPU specifications, performance tiers, and how to choose the perfect graphics card for your needs.',
                'content' => "# Graphics Card Selection Guide\n\n## Understanding GPU Specifications\n\n### Key Specifications\n- VRAM (Video Memory)\n- Core Clock Speed\n- Memory Bandwidth\n- TDP (Power Consumption)\n\n## Performance Tiers\n\n### Budget (Under $300)\n- GTX 1660 Super\n- RX 6600\n\n### Mid-Range ($300-$600)\n- RTX 4060 Ti\n- RX 7700 XT\n\n### High-End ($600+)\n- RTX 4080\n- RX 7900 XTX\n\n## Resolution Considerations\n\n- **1080p Gaming**: Mid-range cards work great\n- **1440p Gaming**: High-end recommended\n- **4K Gaming**: Top-tier cards needed\n\n## Power Supply Requirements\n\nEnsure your PSU can handle the GPU's power draw.\n\n## Physical Dimensions\n\nCheck that your case can accommodate the card's length.",
                'category' => 'Graphics',
                'difficulty_level' => 'intermediate',
                'duration_minutes' => 30,
                'video_id' => 'gpu456def',
                'is_published' => true,
                'published_at' => now()->subDays(3),
                'view_count' => 2341,
                'author_id' => $admin->id,
            ],
            [
                'title' => 'Motherboard Selection and Features',
                'description' => 'Learn about chipsets, form factors, and essential motherboard features for your PC build.',
                'content' => "# Motherboard Guide\n\n## Form Factors\n\n### ATX\n- Standard size (12\" x 9.6\")\n- Most expansion slots\n- Best for full-sized builds\n\n### Micro-ATX\n- Smaller (9.6\" x 9.6\")\n- Good balance of size and features\n- Budget-friendly options\n\n### Mini-ITX\n- Compact (6.7\" x 6.7\")\n- Limited expansion\n- Perfect for small builds\n\n## Chipsets\n\n### Intel\n- Z790: Overclocking support, high-end\n- B760: Mid-range, no overclocking\n- H610: Budget, basic features\n\n### AMD\n- X670: High-end, PCIe 5.0\n- B650: Mid-range, great value\n- A620: Budget option\n\n## Key Features to Consider\n\n1. VRM Quality (for overclocking)\n2. Memory Support (speed and capacity)\n3. PCIe Slots\n4. M.2 Slots for NVMe drives\n5. USB Ports (USB-C, USB 3.2)\n6. Networking (2.5G Ethernet, Wi-Fi 6E)\n7. Audio Codec Quality",
                'category' => 'Components',
                'difficulty_level' => 'intermediate',
                'duration_minutes' => 40,
                'is_published' => false,
                'published_at' => null,
                'view_count' => 0,
                'author_id' => $admin->id,
            ],
            [
                'title' => 'RGB Lighting and Cable Management',
                'description' => 'Master the art of cable management and RGB lighting setup for a professional-looking build.',
                'content' => "# Build Aesthetics Guide\n\n## Cable Management Basics\n\n### Essential Tools\n- Velcro cable ties\n- Zip ties\n- Cable combs\n\n### Best Practices\n1. Route cables behind the motherboard tray\n2. Use cable routing holes\n3. Group similar cables together\n4. Hide excess cable length in PSU shroud\n5. Use extension cables for cleaner runs\n\n## RGB Lighting Setup\n\n### RGB Standards\n- **ARGB (Addressable RGB)**: Individual LED control, 3-pin connector\n- **RGB**: Uniform colors, 4-pin connector\n\n### RGB Ecosystems\n- ASUS Aura Sync\n- MSI Mystic Light\n- Gigabyte RGB Fusion\n- Corsair iCUE\n- NZXT CAM\n\n### Lighting Zones\n1. Case fans\n2. RAM modules\n3. Graphics card\n4. Motherboard\n5. LED strips\n6. AIO pump/radiator fans\n\n## Creating Themes\n- **Monochrome**: Single color throughout\n- **Gradient**: Smooth color transitions\n- **Reactive**: Responds to system activity\n- **Static**: Fixed color scheme",
                'category' => 'Aesthetics',
                'difficulty_level' => 'beginner',
                'duration_minutes' => 25,
                'is_published' => true,
                'published_at' => now()->subDay(),
                'view_count' => 567,
                'author_id' => $admin->id,
            ],
        ];

        foreach ($tutorials as $tutorialData) {
            Tutorial::create($tutorialData);
        }

        echo "✓ Created " . count($tutorials) . " sample tutorials\n";

        // Create Sample Library Parts
        $libraryParts = [
            // CPUs
            [
                'name' => 'Intel Core i9-14900K',
                'category' => 'CORE COMPONENTS',
                'description' => 'Flagship processor with 24 cores (8P+16E), 32 threads, up to 6.0 GHz boost clock. Ideal for high-end gaming and content creation.',
                'specifications' => [
                    'Cores' => '24 (8P+16E)',
                    'Threads' => '32',
                    'Base Clock' => '3.2 GHz',
                    'Boost Clock' => '6.0 GHz',
                    'Cache' => '36 MB',
                    'TDP' => '125W',
                    'Socket' => 'LGA 1700',
                ],
                'manufacturer' => 'Intel',
                'model_number' => 'BX8071514900K',
                'price' => 589.99,
                'currency' => 'USD',
                'is_featured' => true,
                'is_available' => true,
                'stock_quantity' => 45,
            ],
            [
                'name' => 'AMD Ryzen 9 7950X',
                'category' => 'CORE COMPONENTS',
                'description' => '16-core, 32-thread processor with Zen 4 architecture. Excellent for productivity and gaming with 5.7 GHz boost.',
                'specifications' => [
                    'Cores' => '16',
                    'Threads' => '32',
                    'Base Clock' => '4.5 GHz',
                    'Boost Clock' => '5.7 GHz',
                    'Cache' => '64 MB L3',
                    'TDP' => '170W',
                    'Socket' => 'AM5',
                ],
                'manufacturer' => 'AMD',
                'model_number' => '100-100000514WOF',
                'price' => 549.99,
                'currency' => 'USD',
                'is_featured' => true,
                'is_available' => true,
                'stock_quantity' => 32,
            ],
            // Graphics Cards
            [
                'name' => 'NVIDIA GeForce RTX 4080',
                'category' => 'GRAPHICS & PERFORMANCE',
                'description' => 'High-performance GPU with 16GB GDDR6X memory. Perfect for 4K gaming and ray tracing.',
                'specifications' => [
                    'VRAM' => '16 GB GDDR6X',
                    'Memory Bus' => '256-bit',
                    'Boost Clock' => '2505 MHz',
                    'CUDA Cores' => '9728',
                    'TDP' => '320W',
                    'Outputs' => '3x DisplayPort 1.4a, 1x HDMI 2.1',
                ],
                'manufacturer' => 'NVIDIA',
                'model_number' => 'RTX4080-16G',
                'price' => 1199.99,
                'currency' => 'USD',
                'is_featured' => true,
                'is_available' => true,
                'stock_quantity' => 18,
            ],
            [
                'name' => 'AMD Radeon RX 7900 XTX',
                'category' => 'GRAPHICS & PERFORMANCE',
                'description' => 'Flagship RDNA 3 GPU with 24GB memory. Exceptional 4K performance with FSR support.',
                'specifications' => [
                    'VRAM' => '24 GB GDDR6',
                    'Memory Bus' => '384-bit',
                    'Game Clock' => '2300 MHz',
                    'Stream Processors' => '6144',
                    'TDP' => '355W',
                    'Outputs' => '2x DisplayPort 2.1, 1x HDMI 2.1',
                ],
                'manufacturer' => 'AMD',
                'model_number' => 'RX-79XTXMFD9',
                'price' => 999.99,
                'currency' => 'USD',
                'is_featured' => true,
                'is_available' => true,
                'stock_quantity' => 25,
            ],
            // Motherboards
            [
                'name' => 'ASUS ROG Strix Z790-E Gaming',
                'category' => 'CORE COMPONENTS',
                'description' => 'Premium ATX motherboard with robust VRM, PCIe 5.0 support, DDR5 memory, and WiFi 6E.',
                'specifications' => [
                    'Form Factor' => 'ATX',
                    'Socket' => 'LGA 1700',
                    'Chipset' => 'Intel Z790',
                    'Memory' => 'DDR5 up to 7800 MHz, 4 slots (128GB max)',
                    'PCIe' => '1x PCIe 5.0 x16, 2x PCIe 4.0 x16',
                    'M.2 Slots' => '5x M.2 (PCIe 5.0 + 4.0)',
                    'Networking' => '2.5G LAN + WiFi 6E',
                ],
                'manufacturer' => 'ASUS',
                'model_number' => 'ROG-STRIX-Z790-E-GAMING',
                'price' => 449.99,
                'currency' => 'USD',
                'is_featured' => false,
                'is_available' => true,
                'stock_quantity' => 15,
            ],
            [
                'name' => 'MSI MAG B650 Tomahawk',
                'category' => 'CORE COMPONENTS',
                'description' => 'Mid-range AM5 motherboard with excellent VRM cooling and comprehensive feature set.',
                'specifications' => [
                    'Form Factor' => 'ATX',
                    'Socket' => 'AM5',
                    'Chipset' => 'AMD B650',
                    'Memory' => 'DDR5 up to 6400 MHz, 4 slots (128GB max)',
                    'PCIe' => '1x PCIe 4.0 x16, 1x PCIe 3.0 x16',
                    'M.2 Slots' => '3x M.2 (PCIe 4.0)',
                    'Networking' => '2.5G LAN',
                ],
                'manufacturer' => 'MSI',
                'model_number' => 'MAG-B650-TOMAHAWK',
                'price' => 229.99,
                'currency' => 'USD',
                'is_featured' => false,
                'is_available' => true,
                'stock_quantity' => 28,
            ],
            // RAM
            [
                'name' => 'Corsair Vengeance DDR5 32GB (2x16GB)',
                'category' => 'CORE COMPONENTS',
                'description' => 'High-performance DDR5 RAM at 6000MHz with low latency. Optimized for Intel and AMD platforms.',
                'specifications' => [
                    'Capacity' => '32GB (2x16GB)',
                    'Type' => 'DDR5',
                    'Speed' => '6000 MHz',
                    'Latency' => 'CL30',
                    'Voltage' => '1.35V',
                    'Heat Spreader' => 'Aluminum',
                ],
                'manufacturer' => 'Corsair',
                'model_number' => 'CMK32GX5M2D6000C30',
                'price' => 149.99,
                'currency' => 'USD',
                'is_featured' => false,
                'is_available' => true,
                'stock_quantity' => 67,
            ],
            [
                'name' => 'G.Skill Trident Z5 RGB 64GB (2x32GB)',
                'category' => 'CORE COMPONENTS',
                'description' => 'Premium DDR5 memory with customizable RGB lighting and high speeds for enthusiast builds.',
                'specifications' => [
                    'Capacity' => '64GB (2x32GB)',
                    'Type' => 'DDR5',
                    'Speed' => '6400 MHz',
                    'Latency' => 'CL32',
                    'Voltage' => '1.4V',
                    'RGB' => 'Yes',
                ],
                'manufacturer' => 'G.Skill',
                'model_number' => 'F5-6400J3239G32GX2-TZ5RK',
                'price' => 289.99,
                'currency' => 'USD',
                'is_featured' => false,
                'is_available' => true,
                'stock_quantity' => 41,
            ],
            // Storage
            [
                'name' => 'Samsung 990 PRO 2TB NVMe SSD',
                'category' => 'CORE COMPONENTS',
                'description' => 'Top-tier PCIe 4.0 NVMe SSD with exceptional read/write speeds. Perfect for gaming and professional work.',
                'specifications' => [
                    'Capacity' => '2TB',
                    'Interface' => 'PCIe 4.0 x4, NVMe 2.0',
                    'Form Factor' => 'M.2 2280',
                    'Sequential Read' => '7450 MB/s',
                    'Sequential Write' => '6900 MB/s',
                    'TBW' => '1200 TB',
                ],
                'manufacturer' => 'Samsung',
                'model_number' => 'MZ-V9P2T0B/AM',
                'price' => 179.99,
                'currency' => 'USD',
                'is_featured' => true,
                'is_available' => true,
                'stock_quantity' => 53,
            ],
            [
                'name' => 'WD Black SN850X 1TB NVMe SSD',
                'category' => 'CORE COMPONENTS',
                'description' => 'Gaming-focused PCIe 4.0 SSD with Game Mode 2.0 for optimized performance.',
                'specifications' => [
                    'Capacity' => '1TB',
                    'Interface' => 'PCIe 4.0 x4, NVMe 1.4',
                    'Form Factor' => 'M.2 2280',
                    'Sequential Read' => '7300 MB/s',
                    'Sequential Write' => '6300 MB/s',
                    'TBW' => '600 TB',
                ],
                'manufacturer' => 'Western Digital',
                'model_number' => 'WDS100T2X0E',
                'price' => 99.99,
                'currency' => 'USD',
                'is_featured' => false,
                'is_available' => true,
                'stock_quantity' => 72,
            ],
            // Power Supplies
            [
                'name' => 'Corsair RM850x 850W 80+ Gold',
                'category' => 'CORE COMPONENTS',
                'description' => 'Fully modular PSU with 80+ Gold efficiency, quiet operation, and 10-year warranty.',
                'specifications' => [
                    'Wattage' => '850W',
                    'Efficiency' => '80+ Gold',
                    'Modular' => 'Fully Modular',
                    'Fan Size' => '135mm',
                    'Rails' => 'Single +12V Rail',
                    'Connectors' => '10x SATA, 6x PCIe 8-pin',
                ],
                'manufacturer' => 'Corsair',
                'model_number' => 'CP-9020200-NA',
                'price' => 139.99,
                'currency' => 'USD',
                'is_featured' => false,
                'is_available' => true,
                'stock_quantity' => 38,
            ],
            [
                'name' => 'Seasonic FOCUS GX-1000 1000W 80+ Gold',
                'category' => 'CORE COMPONENTS',
                'description' => 'High-wattage fully modular PSU ideal for high-end multi-GPU systems.',
                'specifications' => [
                    'Wattage' => '1000W',
                    'Efficiency' => '80+ Gold',
                    'Modular' => 'Fully Modular',
                    'Fan Size' => '135mm Fluid Dynamic Bearing',
                    'Rails' => 'Single +12V Rail',
                    'Warranty' => '10 Years',
                ],
                'manufacturer' => 'Seasonic',
                'model_number' => 'FOCUS-GX-1000',
                'price' => 189.99,
                'currency' => 'USD',
                'is_featured' => false,
                'is_available' => true,
                'stock_quantity' => 22,
            ],
            // Peripherals
            [
                'name' => 'Logitech G Pro X Superlight',
                'category' => 'PERIPHERAL DEVICES',
                'description' => 'Ultra-lightweight wireless gaming mouse with HERO 25K sensor. Only 63 grams with up to 70 hours of battery life.',
                'specifications' => [
                    'Weight' => '63g',
                    'Sensor' => 'HERO 25K',
                    'DPI' => 'Up to 25,600',
                    'Battery Life' => 'Up to 70 hours',
                    'Connection' => 'LIGHTSPEED Wireless',
                    'Buttons' => '5 programmable',
                ],
                'manufacturer' => 'Logitech',
                'model_number' => 'G-PPD-003-WL',
                'price' => 149.99,
                'currency' => 'USD',
                'is_featured' => true,
                'is_available' => true,
                'stock_quantity' => 42,
            ],
            [
                'name' => 'Keychron Q1 Pro',
                'category' => 'PERIPHERAL DEVICES',
                'description' => 'Premium wireless mechanical keyboard with QMK/VIA support, hot-swappable switches, and RGB backlighting.',
                'specifications' => [
                    'Layout' => '75% (84 keys)',
                    'Connectivity' => 'Wireless/Wired',
                    'Battery' => '4000mAh',
                    'Hot-swap' => 'Yes',
                    'Backlighting' => 'RGB',
                    'Frame' => 'Aluminum CNC',
                ],
                'manufacturer' => 'Keychron',
                'model_number' => 'Q1-PRO-A',
                'price' => 199.99,
                'currency' => 'USD',
                'is_featured' => false,
                'is_available' => true,
                'stock_quantity' => 28,
            ],
            // Networking
            [
                'name' => 'TP-Link AX6000 WiFi 6 Router',
                'category' => 'NETWORK & CONNECTIVITY',
                'description' => 'Next-gen WiFi 6 router with 8 streams for ultra-fast connectivity. Supports up to 200+ devices simultaneously.',
                'specifications' => [
                    'WiFi Standard' => 'WiFi 6 (802.11ax)',
                    'Speed' => 'AX6000 (4804 + 1148 Mbps)',
                    'Antennas' => '8 High-Gain',
                    'Ports' => '1x 2.5G WAN, 8x Gigabit LAN',
                    'USB' => '1x USB 3.0, 1x USB 2.0',
                    'Coverage' => 'Up to 3,500 sq ft',
                ],
                'manufacturer' => 'TP-Link',
                'model_number' => 'Archer AX6000',
                'price' => 249.99,
                'currency' => 'USD',
                'is_featured' => true,
                'is_available' => true,
                'stock_quantity' => 31,
            ],
            [
                'name' => 'NETGEAR Nighthawk 8-Port Switch',
                'category' => 'NETWORK & CONNECTIVITY',
                'description' => 'Unmanaged network switch with 8 Gigabit Ethernet ports for reliable wired connections.',
                'specifications' => [
                    'Ports' => '8x Gigabit Ethernet',
                    'Speed' => '10/100/1000 Mbps',
                    'Switching Capacity' => '16 Gbps',
                    'Power' => 'External',
                    'Fanless' => 'Yes (Silent)',
                    'Metal Case' => 'Yes',
                ],
                'manufacturer' => 'NETGEAR',
                'model_number' => 'GS308',
                'price' => 29.99,
                'currency' => 'USD',
                'is_featured' => false,
                'is_available' => true,
                'stock_quantity' => 67,
            ],
            // CPU Coolers
            [
                'name' => 'Noctua NH-D15 chromax.black',
                'category' => 'EXTERNAL DEVICES',
                'description' => 'Premium dual-tower air cooler with exceptional cooling performance and low noise.',
                'specifications' => [
                    'Type' => 'Air Cooler',
                    'Height' => '165mm',
                    'Fan Size' => '2x 140mm',
                    'TDP' => 'Up to 250W',
                    'Noise Level' => '24.6 dBA',
                    'Socket Support' => 'AM5, AM4, LGA1700, LGA1200',
                ],
                'manufacturer' => 'Noctua',
                'model_number' => 'NH-D15-CHROMAX-BLACK',
                'price' => 109.95,
                'currency' => 'USD',
                'is_featured' => false,
                'is_available' => true,
                'stock_quantity' => 29,
            ],
            [
                'name' => 'NZXT Kraken X63 280mm AIO',
                'category' => 'EXTERNAL DEVICES',
                'description' => 'All-in-one liquid cooler with RGB infinity mirror pump design and CAM software control.',
                'specifications' => [
                    'Type' => 'AIO Liquid Cooler',
                    'Radiator Size' => '280mm',
                    'Fan Size' => '2x 140mm',
                    'Pump Speed' => '800-2800 RPM',
                    'RGB' => 'Yes',
                    'Socket Support' => 'AM5, AM4, LGA1700, LGA1200',
                ],
                'manufacturer' => 'NZXT',
                'model_number' => 'RL-KRX63-01',
                'price' => 149.99,
                'currency' => 'USD',
                'is_featured' => false,
                'is_available' => true,
                'stock_quantity' => 34,
            ],
            // PC Case
            [
                'name' => 'Lian Li O11 Dynamic EVO',
                'category' => 'EXTERNAL DEVICES',
                'description' => 'Premium mid-tower case with dual-chamber design, excellent airflow, and tempered glass panels.',
                'specifications' => [
                    'Form Factor' => 'Mid Tower',
                    'Motherboard Support' => 'E-ATX, ATX, Micro-ATX, Mini-ITX',
                    'Dimensions' => '465mm x 285mm x 465mm',
                    'GPU Clearance' => '420mm',
                    'CPU Cooler Clearance' => '176mm',
                    'Fan Support' => 'Up to 10x 120mm or 3x 140mm',
                ],
                'manufacturer' => 'Lian Li',
                'model_number' => 'O11D-EVO-X',
                'price' => 169.99,
                'currency' => 'USD',
                'is_featured' => true,
                'is_available' => true,
                'stock_quantity' => 19,
            ],
        ];

        foreach ($libraryParts as $partData) {
            LibraryPart::create($partData);
        }

        echo "✓ Created " . count($libraryParts) . " sample library parts\n";

        echo "\n=== Seeding Complete ===\n";
        echo "Admin Email: admin@technavi.com\n";
        echo "Admin Password: admin123\n";
        echo "Total Tutorials: " . count($tutorials) . "\n";
        echo "Total Library Parts: " . count($libraryParts) . "\n";
    }
}