<?php

namespace App\Http\Controllers;

use App\Models\LibraryPart;
use Illuminate\Http\Request;

class CoreComponentsController extends Controller
{
    public function index()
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

        // Fallback to hardcoded data if no database items exist (for development)
        if (empty($components)) {
            $components = [
            // ========== CORE COMPONENTS ==========
            'cpu' => [
                'name' => 'CPU (Central Processing Unit)',
                'image' => 'https://images.unsplash.com/photo-1591488320449-011701bb6704?q=80&w=600&auto=format&fit=crop',
                'description' => 'The Central Processing Unit (CPU) is the primary component of a computer that acts as its "control center." The CPU, also referred to as the "central" or "main" processor, is a complex set of electronic circuitry that runs the machine\'s operating system and apps.',
                'function' => 'The CPU interprets, processes, and executes instructions, most often from the hardware and software programs running on the device. It performs arithmetic, logic, and other operations to transform data input into more usable information output.',
                'category' => 'Core Components'
            ],
            'motherboard' => [
                'name' => 'Motherboard',
                'image' => 'https://images.unsplash.com/photo-1555617981-778dd25a2743?q=80&w=600&auto=format&fit=crop',
                'description' => 'The motherboard is the backbone that ties the computer\'s components together at one spot and allows them to talk to each other. Without it, none of the computer pieces, such as the CPU, GPU, or hard drive, could interact.',
                'function' => 'It distributes power from the power supply to the CPU, RAM, and other components. It also coordinates the data traffic between the various parts of the computer system, ensuring everything runs in sync.',
                'category' => 'Core Components'
            ],
            'ram' => [
                'name' => 'RAM (Random Access Memory)',
                'image' => 'https://images.unsplash.com/photo-1562976540-1502c2145186?q=80&w=600&auto=format&fit=crop',
                'description' => 'RAM is your computer\'s short-term memory. It\'s where data is stored that your computer processor needs to access quickly. Unlike your hard drive, which stores data permanently, RAM resets when the computer is turned off.',
                'function' => 'It allows your computer to perform many everyday tasks, such as loading applications, browsing the internet, reviewing a spreadsheet, or playing a game. More RAM allows you to multitask more effectively.',
                'category' => 'Core Components'
            ],
            'gpu' => [
                'name' => 'Graphics Processing Unit (GPU)',
                'image' => 'https://images.unsplash.com/photo-1591488320449-011701bb6704?q=80&w=600&auto=format&fit=crop',
                'description' => 'The GPU is a specialized electronic circuit designed to manipulate and alter memory to accelerate the creation of images in a frame buffer intended for output to a display device.',
                'function' => 'It renders images, video, and 2D or 3D animations. While CPUs can handle basic graphics, a dedicated GPU is essential for gaming, video editing, and graphic design.',
                'category' => 'Core Components'
            ],
            'storage' => [
                'name' => 'Storage Drive (SSD/HDD)',
                'image' => 'https://images.unsplash.com/photo-1597852074816-d933c7d2b988?q=80&w=600&auto=format&fit=crop',
                'description' => 'Storage drives are the long-term memory of your computer. They hold your operating system, applications, and files (photos, videos, documents) indefinitely, even when power is turned off.',
                'function' => 'They read and write data as requested by the user or the system. SSDs (Solid State Drives) are faster and more reliable than traditional HDDs (Hard Disk Drives), significantly improving boot times and file loading speeds.',
                'category' => 'Core Components'
            ],
            'case' => [
                'name' => 'PC Case',
                'image' => 'https://images.unsplash.com/photo-1587202372634-32705e3bf49c?q=80&w=600&auto=format&fit=crop',
                'description' => 'The PC case houses and protects all internal components while providing cooling through ventilation and fan mounts. Cases come in various sizes and designs to accommodate different builds.',
                'function' => 'Provides physical protection, structural support, and airflow management for all internal components.',
                'category' => 'Core Components'
            ],
            
            // ========== PERIPHERALS ==========
            'monitor' => [
                'name' => 'Monitor',
                'image' => 'https://images.unsplash.com/photo-1527443224154-c4a3942d3acf?q=80&w=600&auto=format&fit=crop',
                'description' => 'The monitor is the primary output device that displays visual information from the computer. Modern monitors come in various sizes and resolutions, from Full HD to 4K and beyond.',
                'function' => 'Displays visual output from the computer, including text, images, videos, and applications.',
                'category' => 'Peripherals'
            ],
            'keyboard' => [
                'name' => 'Keyboard',
                'image' => 'https://images.unsplash.com/photo-1587829741301-dc798b83add3?q=80&w=600&auto=format&fit=crop',
                'description' => 'The keyboard is the primary input device for typing and controlling the computer. It allows users to enter text, commands, and shortcuts efficiently.',
                'function' => 'Enables text input, command execution, and navigation through keyboard shortcuts.',
                'category' => 'Peripherals'
            ],
            'mouse' => [
                'name' => 'Mouse',
                'image' => 'https://images.unsplash.com/photo-1527814050087-3793815479db?q=80&w=600&auto=format&fit=crop',
                'description' => 'The mouse is a pointing device that allows users to interact with graphical user interfaces. It provides precise cursor control and enables clicking, dragging, and scrolling.',
                'function' => 'Provides cursor control and interaction with graphical elements on screen.',
                'category' => 'Peripherals'
            ],
            'speaker' => [
                'name' => 'Speaker',
                'image' => 'https://images.unsplash.com/photo-1608043152269-423dbba4e7e1?q=80&w=600&auto=format&fit=crop',
                'description' => 'Speakers are audio output devices that convert electrical signals into sound waves. They enable users to hear music, videos, games, and system notifications.',
                'function' => 'Outputs audio from the computer, including music, videos, and sound effects.',
                'category' => 'Peripherals'
            ],
            'headset' => [
                'name' => 'Headset',
                'image' => 'https://images.unsplash.com/photo-1546435770-a3e426bf472b?q=80&w=600&auto=format&fit=crop',
                'description' => 'A headset combines headphones and a microphone in one device, ideal for gaming, video conferencing, and multimedia consumption. It provides private audio output and enables voice input.',
                'function' => 'Delivers audio output privately while capturing voice input for communication.',
                'category' => 'Peripherals'
            ],
            
            // ========== EXTERNAL DEVICES ==========
            'webcam' => [
                'name' => 'Webcam',
                'image' => '/images/components/webcam.png',
                'description' => 'A web camera, or webcam, is a video camera that feeds or streams an image or video in real-time to or through a computer network. External units often offer superior resolution (1080p/4K) compared to built-in laptop cameras.',
                'function' => 'Captures video for live streaming, video conferencing, and recording content.',
                'category' => 'External Devices'
            ],
            'external_hdd' => [
                'name' => 'External HDD',
                'image' => '/images/components/external-hdd.png',
                'description' => 'An external hard drive is a portable storage device that connects to a computer via USB, Thunderbolt, or FireWire. It is housed in its own enclosure and can be easily disconnected and moved between different devices.',
                'function' => 'Provides portable, high-capacity storage for backing up system data and transferring large files.',
                'category' => 'External Devices'
            ],
            'projector' => [
                'name' => 'Projector',
                'image' => '/images/components/projector.png',
                'description' => 'A projector is an optical device that projects an image (or moving images) onto a surface, commonly a projection screen. Most projectors create an image by shining a light through a small transparent lens.',
                'function' => 'Displays video output on a large scale for presentations, movies, or classrooms.',
                'category' => 'External Devices'
            ],
            'printer' => [
                'name' => 'Printer',
                'image' => '/images/components/printer.png',
                'description' => 'A printer is an external hardware output device that takes the electronic data stored on a computer or other device and generates a hard copy. Key technologies include Inkjet (for photos) and Laser (for text).',
                'function' => 'Produces physical copies of digital documents, photographs, and graphics.',
                'category' => 'External Devices'
            ],
            'internal_hdd' => [
                'name' => 'Internal HDD',
                'image' => '/images/components/hdd.png',
                'description' => 'A Hard Disk Drive (HDD) is an electro-mechanical data storage device that stores and retrieves digital data using magnetic storage and rotating platters. It serves as a cost-effective solution for mass storage.',
                'function' => 'Stores operating systems and user files magnetically with high capacity at low cost.',
                'category' => 'External Devices'
            ],
            
            // ========== GRAPHICS & PERFORMANCE ==========
            'graphics_card' => [
                'name' => 'Graphics Card',
                'image' => 'https://images.unsplash.com/photo-1591488320449-011701bb6704?q=80&w=600&auto=format&fit=crop',
                'description' => 'A dedicated graphics card is an expansion card which generates a feed of output images to a display device (such as a computer monitor). It contains a Graphics Processing Unit (GPU), its own dedicated video memory (VRAM), and a cooling system. It is the most critical component for gaming, 3D rendering, and video editing performance.',
                'function' => 'Calculates and renders images, video, and 3D graphics independent of the main CPU.',
                'category' => 'Graphics & Performance'
            ],
            'cpu_cooler' => [
                'name' => 'CPU Cooler',
                'image' => '/images/components/cpu-cooler.png',
                'description' => 'An air CPU cooler consists of a metal heatsink (usually aluminum or copper) and a fan. The heatsink absorbs heat from the CPU via direct contact, and the fan blows air through the fins to dissipate that heat into the case. It is essential for preventing the CPU from overheating and throttling performance.',
                'function' => 'Dissipates heat generated by the CPU to maintain optimal operating temperatures and performance.',
                'category' => 'Graphics & Performance'
            ],
            'liquid_cooler' => [
                'name' => 'Liquid Cooler',
                'image' => 'https://images.unsplash.com/photo-1555617766-c94804975da3?q=80&w=600&auto=format&fit=crop',
                'description' => 'An All-In-One (AIO) liquid cooler uses a pump, a radiator, and tubes to circulate liquid coolant over the CPU. Liquid is more efficient at transferring heat than air, making AIOs excellent for high-performance or overclocked CPUs. They also offer a sleek aesthetic and often run quieter than bulky air coolers.',
                'function' => 'Transfers heat away from the processor using circulating liquid coolant for superior thermal management.',
                'category' => 'Graphics & Performance'
            ],
            'case_fan' => [
                'name' => 'Case Fan',
                'image' => '/images/components/case-fan.png',
                'description' => 'Case fans are mounted to the computer chassis to manage airflow. Intake fans pull cool air into the case, while exhaust fans push hot air out. Proper airflow (positive or neutral pressure) is vital for the health of all components, particularly the GPU and motherboard VRMs.',
                'function' => 'Circulates air through the computer case to cool internal components and eject hot air.',
                'category' => 'Graphics & Performance'
            ],
            'thermal_paste' => [
                'name' => 'Thermal Paste',
                'image' => '/images/components/thermal-paste.png',
                'description' => 'Thermal paste (or thermal compound) is a silvery-grey substance applied between the processor and the heatsink. It fills microscopic air gaps to maximize heat transfer efficiency. Without it, the cooler cannot effectively draw heat away from the chip.',
                'function' => 'Ensures efficient heat conduction between the CPU/GPU die and the cooling heatsink.',
                'category' => 'Graphics & Performance'
            ],
            'integrated_graphics' => [
                'name' => 'Integrated Graphics',
                'image' => 'https://images.unsplash.com/photo-1555617778-02518510b9fa?q=80&w=600&auto=format&fit=crop',
                'description' => 'Integrated graphics are built directly into the CPU itself, sharing the system\'s main RAM instead of having dedicated video memory. While less powerful than discrete cards, they are sufficient for general office work, media consumption, and light gaming, offering a cost-effective solution.',
                'function' => 'Provides basic video output and graphics processing without the need for a separate add-on card.',
                'category' => 'Graphics & Performance'
            ],
            'sli_bridge' => [
                'name' => 'SLI Bridge',
                'image' => '/images/components/sli-bridge.png',
                'description' => 'A physical connector used to link two or more compatible graphics cards together to work as a single unit. While less common in modern gaming due to support changes, it remains vital in professional workstations for rendering and AI computations to pool performance.',
                'function' => 'Connects multiple GPUs to scale graphics performance and share data bandwidth.',
                'category' => 'Graphics & Performance'
            ],
            
            // ========== NETWORK & CONNECTIVITY ==========
            'nic' => [
                'name' => 'NIC',
                'image' => '/images/components/nic.png',
                'description' => 'A Network Interface Card (NIC) is a hardware component that connects a computer to a network. It can be integrated into the motherboard or added as an expansion card. Modern NICs support Gigabit or even 10 Gigabit Ethernet speeds and include features like Wake-on-LAN and offload engines to reduce CPU usage.',
                'function' => 'Provides physical connection to network infrastructure and handles data packet transmission and reception.',
                'category' => 'Network & Connectivity'
            ],
            'ethernet_cable' => [
                'name' => 'Ethernet Cable',
                'image' => '/images/components/ethernet-cable.png',
                'description' => 'Ethernet cables are the physical medium for wired network connections. Different categories (Cat5e, Cat6, Cat6a, Cat7) support varying speeds and distances. Cat6 cables support up to 10 Gbps over short distances and are shielded against electromagnetic interference, making them ideal for reliable, high-speed connections.',
                'function' => 'Transmits data signals between network devices using twisted pair copper wires.',
                'category' => 'Network & Connectivity'
            ],
            'wireless_adapter' => [
                'name' => 'Wireless Adapter',
                'image' => '/images/components/wireless-adapter.png',
                'description' => 'A wireless network adapter enables a computer to connect to Wi-Fi networks. It can be internal (PCIe card or M.2 module) or external (USB dongle). Modern adapters support Wi-Fi 6 (802.11ax) or Wi-Fi 6E standards, offering speeds up to several Gbps and improved performance in congested environments.',
                'function' => 'Converts digital data into radio signals for wireless communication with access points and routers.',
                'category' => 'Network & Connectivity'
            ],
            'modem' => [
                'name' => 'Modem',
                'image' => '/images/components/modem.png',
                'description' => 'A modem (modulator-demodulator) is a device that converts digital data from a computer into analog signals for transmission over telephone lines, cable, or fiber optic networks, and vice versa. It serves as the gateway between your local network and your Internet Service Provider (ISP).',
                'function' => 'Establishes and maintains the connection to the Internet Service Provider and converts signals between digital and analog formats.',
                'category' => 'Network & Connectivity'
            ],
            'router' => [
                'name' => 'Router',
                'image' => '/images/components/router.png',
                'description' => 'A router directs data traffic between devices on a local network and the internet. Modern routers combine routing, switching, and wireless access point functionality. They include features like dual-band or tri-band Wi-Fi, Quality of Service (QoS), firewall protection, and parental controls.',
                'function' => 'Routes data packets between networks, assigns IP addresses via DHCP, and provides wireless connectivity.',
                'category' => 'Network & Connectivity'
            ],
            'network_switch' => [
                'name' => 'Network Switch',
                'image' => '/images/components/network-switch.png',
                'description' => 'A network switch is a multi-port device that connects multiple wired devices on a local area network (LAN). Unlike hubs, switches intelligently forward data only to the intended recipient device by learning MAC addresses. Managed switches offer advanced features like VLAN support, port mirroring, and link aggregation.',
                'function' => 'Connects multiple wired devices together and efficiently forwards data packets to the correct destination port.',
                'category' => 'Network & Connectivity'
            ],
            'access_point' => [
                'name' => 'Wireless Access Point',
                'image' => '/images/components/access-point.png',
                'description' => 'A Wireless Access Point (WAP) extends the wireless coverage of an existing wired network. Unlike a router, it doesn\'t assign IP addresses or perform NAT. WAPs are ideal for businesses or large homes needing extensive Wi-Fi coverage. They support features like multiple SSIDs, guest networks, and seamless roaming.',
                'function' => 'Broadcasts wireless signals to extend network coverage and allows wireless devices to connect to a wired network infrastructure.',
                'category' => 'Network & Connectivity'
            ],
            ];
        }

        return view('libraryparts.core-components', compact('components'));
    }
}