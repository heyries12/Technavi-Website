<?php

namespace Database\Seeders;

use App\Models\LibraryPart;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class LibraryPartSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $libraryParts = [
            // CORE COMPONENTS
            [
                'name' => 'Central Processing Unit (CPU)',
                'category' => 'CORE COMPONENTS',
                'image_path' => '/images/components/cpu.png',
                'description' => 'The Central Processing Unit (CPU) is the primary component of a computer that acts as its "control center." It is a complex set of electronic circuitry that executes stored program instructions. Modern CPUs contain multiple "cores" allowing them to process several tasks simultaneously.',
                'specifications' => json_encode([
                    'function' => 'Interprets, processes, and executes instructions from hardware and software, acting as the brain of the computer.',
                    'short_name' => 'CPU',
                ]),
                'is_featured' => true,
                'is_available' => true,
            ],
            [
                'name' => 'Motherboard',
                'category' => 'CORE COMPONENTS',
                'image_path' => '/images/components/motherboard.png',
                'description' => 'The motherboard is the main printed circuit board (PCB) that acts as the backbone of the computer. It provides the electrical connections by which the other components of the system communicate. It houses the CPU socket, RAM slots, and various connectors for drives and peripherals.',
                'specifications' => json_encode([
                    'function' => 'Connects and distributes power to the CPU, RAM, storage, and other hardware, ensuring they communicate synchronously.',
                ]),
                'is_featured' => true,
                'is_available' => true,
            ],
            [
                'name' => 'Random Access Memory (RAM)',
                'category' => 'CORE COMPONENTS',
                'image_path' => '/images/components/ram.png',
                'description' => 'RAM is the computer\'s short-term, volatile memory. It stores data that the processor is currently using or needs immediate access to. Unlike storage drives, RAM is incredibly fast but loses its data when the power is turned off.',
                'specifications' => json_encode([
                    'function' => 'Provides high-speed, temporary storage for active data and running applications to allow for smooth multitasking.',
                    'short_name' => 'RAM',
                ]),
                'is_featured' => true,
                'is_available' => true,
            ],
            [
                'name' => 'Power Supply Unit (PSU)',
                'category' => 'CORE COMPONENTS',
                'image_path' => '/images/components/psu.png',
                'description' => 'The power supply unit (PSU) converts AC power from your wall outlet into DC power that your computer components can use. It distributes this power through various cables to the motherboard, drives, and other peripherals.',
                'specifications' => json_encode([
                    'function' => 'Converts and distributes electrical power to all computer components safely and efficiently.',
                    'short_name' => 'PSU',
                ]),
                'is_featured' => true,
                'is_available' => true,
            ],
            [
                'name' => 'Storage Drive (SSD/HDD)',
                'category' => 'CORE COMPONENTS',
                'image_path' => '/images/components/storage-drive.png',
                'description' => 'Storage drives are the non-volatile memory of the computer, meaning they retain data even without power. Modern builds typically use Solid State Drives (SSDs) for the operating system due to their blistering speeds.',
                'specifications' => json_encode([
                    'function' => 'Stores the operating system, software programs, and user files (documents, photos, videos) permanently.',
                ]),
                'is_featured' => true,
                'is_available' => true,
            ],

            // PERIPHERAL DEVICES
            [
                'name' => 'Monitor (Display)',
                'category' => 'PERIPHERAL DEVICES',
                'image_path' => '/images/components/motherboard.png',
                'description' => 'The monitor is the primary output device that displays visual information from the computer. Modern monitors come in various sizes and resolutions, from Full HD to 4K and beyond.',
                'specifications' => json_encode([
                    'function' => 'Displays visual output from the computer, including text, images, videos, and applications.',
                ]),
                'is_featured' => false,
                'is_available' => true,
            ],
            [
                'name' => 'Keyboard',
                'category' => 'PERIPHERAL DEVICES',
                'image_path' => '/images/components/motherboard.png',
                'description' => 'The keyboard is the primary input device for typing and controlling the computer. It allows users to enter text, commands, and shortcuts efficiently.',
                'specifications' => json_encode([
                    'function' => 'Enables text input, command execution, and navigation through keyboard shortcuts.',
                ]),
                'is_featured' => false,
                'is_available' => true,
            ],
            [
                'name' => 'Mouse (Pointing Device)',
                'category' => 'PERIPHERAL DEVICES',
                'image_path' => '/images/components/motherboard.png',
                'description' => 'The mouse is a pointing device that allows users to interact with graphical user interfaces. It provides precise cursor control and enables clicking, dragging, and scrolling.',
                'specifications' => json_encode([
                    'function' => 'Provides cursor control and interaction with graphical elements on screen.',
                ]),
                'is_featured' => false,
                'is_available' => true,
            ],
            [
                'name' => 'Speaker (Audio Output)',
                'category' => 'PERIPHERAL DEVICES',
                'image_path' => '/images/components/motherboard.png',
                'description' => 'Speakers are audio output devices that convert electrical signals into sound waves. They enable users to hear music, videos, games, and system notifications.',
                'specifications' => json_encode([
                    'function' => 'Outputs audio from the computer, including music, videos, and sound effects.',
                ]),
                'is_featured' => false,
                'is_available' => true,
            ],
            [
                'name' => 'USB Flash Drive',
                'category' => 'PERIPHERAL DEVICES',
                'image_path' => '/images/components/motherboard.png',
                'description' => 'USB flash drives are portable storage devices that connect via USB ports. They provide convenient data transfer and backup solutions with varying storage capacities.',
                'specifications' => json_encode([
                    'function' => 'Portable data storage and transfer between different computers and devices.',
                ]),
                'is_featured' => false,
                'is_available' => true,
            ],

            // NETWORK & CONNECTIVITY
            [
                'name' => 'Network Interface Card',
                'category' => 'NETWORK & CONNECTIVITY',
                'image_path' => '/images/components/nic.png',
                'description' => 'A Network Interface Card (NIC) is a hardware component that connects a computer to a network. It can be integrated into the motherboard or added as an expansion card. Modern NICs support Gigabit or even 10 Gigabit Ethernet speeds and include features like Wake-on-LAN and offload engines to reduce CPU usage.',
                'specifications' => json_encode([
                    'function' => 'Provides physical connection to network infrastructure and handles data packet transmission and reception.',
                    'short_name' => 'NIC',
                ]),
                'is_featured' => false,
                'is_available' => true,
            ],
            [
                'name' => 'Ethernet Cable (Cat5e/Cat6/Cat7)',
                'category' => 'NETWORK & CONNECTIVITY',
                'image_path' => '/images/components/ethernet-cable.png',
                'description' => 'Ethernet cables are the physical medium for wired network connections. Different categories (Cat5e, Cat6, Cat6a, Cat7) support varying speeds and distances. Cat6 cables support up to 10 Gbps over short distances and are shielded against electromagnetic interference, making them ideal for reliable, high-speed connections.',
                'specifications' => json_encode([
                    'function' => 'Transmits data signals between network devices using twisted pair copper wires.',
                ]),
                'is_featured' => false,
                'is_available' => true,
            ],
            [
                'name' => 'Wireless Network Adapter',
                'category' => 'NETWORK & CONNECTIVITY',
                'image_path' => '/images/components/wireless-adapter.png',
                'description' => 'A wireless network adapter enables a computer to connect to Wi-Fi networks. It can be internal (PCIe card or M.2 module) or external (USB dongle). Modern adapters support Wi-Fi 6 (802.11ax) or Wi-Fi 6E standards, offering speeds up to several Gbps and improved performance in congested environments.',
                'specifications' => json_encode([
                    'function' => 'Converts digital data into radio signals for wireless communication with access points and routers.',
                ]),
                'is_featured' => false,
                'is_available' => true,
            ],
            [
                'name' => 'Modem',
                'category' => 'NETWORK & CONNECTIVITY',
                'image_path' => '/images/components/modem.png',
                'description' => 'A modem (modulator-demodulator) is a device that converts digital data from a computer into analog signals for transmission over telephone lines, cable, or fiber optic networks, and vice versa. It serves as the gateway between your local network and your Internet Service Provider (ISP).',
                'specifications' => json_encode([
                    'function' => 'Establishes and maintains the connection to the Internet Service Provider and converts signals between digital and analog formats.',
                ]),
                'is_featured' => false,
                'is_available' => true,
            ],
            [
                'name' => 'Wireless Router',
                'category' => 'NETWORK & CONNECTIVITY',
                'image_path' => '/images/components/router.png',
                'description' => 'A router directs data traffic between devices on a local network and the internet. Modern routers combine routing, switching, and wireless access point functionality. They include features like dual-band or tri-band Wi-Fi, Quality of Service (QoS), firewall protection, and parental controls.',
                'specifications' => json_encode([
                    'function' => 'Routes data packets between networks, assigns IP addresses via DHCP, and provides wireless connectivity.',
                ]),
                'is_featured' => false,
                'is_available' => true,
            ],
            [
                'name' => 'Network Switch',
                'category' => 'NETWORK & CONNECTIVITY',
                'image_path' => '/images/components/network-switch.png',
                'description' => 'A network switch is a multi-port device that connects multiple wired devices on a local area network (LAN). Unlike hubs, switches intelligently forward data only to the intended recipient device by learning MAC addresses. Managed switches offer advanced features like VLAN support, port mirroring, and link aggregation.',
                'specifications' => json_encode([
                    'function' => 'Connects multiple wired devices together and efficiently forwards data packets to the correct destination port.',
                ]),
                'is_featured' => false,
                'is_available' => true,
            ],
            [
                'name' => 'Wireless Access Point (WAP)',
                'category' => 'NETWORK & CONNECTIVITY',
                'image_path' => '/images/components/access-point.png',
                'description' => 'A Wireless Access Point (WAP) extends the wireless coverage of an existing wired network. Unlike a router, it doesn\'t assign IP addresses or perform NAT. WAPs are ideal for businesses or large homes needing extensive Wi-Fi coverage. They support features like multiple SSIDs, guest networks, and seamless roaming.',
                'specifications' => json_encode([
                    'function' => 'Broadcasts wireless signals to extend network coverage and allows wireless devices to connect to a wired network infrastructure.',
                ]),
                'is_featured' => false,
                'is_available' => true,
            ],

            // GRAPHICS & PERFORMANCE
            [
                'name' => 'CPU Cooler (Air)',
                'category' => 'GRAPHICS & PERFORMANCE',
                'image_path' => '/images/components/cpu-cooler.png',
                'description' => 'An air CPU cooler consists of a metal heatsink (usually aluminum or copper) and a fan. The heatsink absorbs heat from the CPU via direct contact, and the fan blows air through the fins to dissipate that heat into the case. It is essential for preventing the CPU from overheating and throttling performance.',
                'specifications' => json_encode([
                    'function' => 'Dissipates heat generated by the CPU to maintain optimal operating temperatures and performance.',
                ]),
                'is_featured' => false,
                'is_available' => true,
            ],
            [
                'name' => 'Case Fan',
                'category' => 'GRAPHICS & PERFORMANCE',
                'image_path' => '/images/components/case-fan.png',
                'description' => 'Case fans are mounted to the computer chassis to manage airflow. Intake fans pull cool air into the case, while exhaust fans push hot air out. Proper airflow (positive or neutral pressure) is vital for the health of all components, particularly the GPU and motherboard VRMs.',
                'specifications' => json_encode([
                    'function' => 'Circulates air through the computer case to cool internal components and eject hot air.',
                ]),
                'is_featured' => false,
                'is_available' => true,
            ],
            [
                'name' => 'Thermal Paste',
                'category' => 'GRAPHICS & PERFORMANCE',
                'image_path' => '/images/components/thermal-paste.png',
                'description' => 'Thermal paste (or thermal compound) is a silvery-grey substance applied between the processor and the heatsink. It fills microscopic air gaps to maximize heat transfer efficiency. Without it, the cooler cannot effectively draw heat away from the chip.',
                'specifications' => json_encode([
                    'function' => 'Ensures efficient heat conduction between the CPU/GPU die and the cooling heatsink.',
                ]),
                'is_featured' => false,
                'is_available' => true,
            ],
            [
                'name' => 'SLI / NVLink Bridge',
                'category' => 'GRAPHICS & PERFORMANCE',
                'image_path' => '/images/components/sli-bridge.png',
                'description' => 'A physical connector used to link two or more compatible graphics cards together to work as a single unit. While less common in modern gaming due to support changes, it remains vital in professional workstations for rendering and AI computations to pool performance.',
                'specifications' => json_encode([
                    'function' => 'Connects multiple GPUs to scale graphics performance and share data bandwidth.',
                ]),
                'is_featured' => false,
                'is_available' => true,
            ],

            // EXTERNAL DEVICES
            [
                'name' => 'External Hard Drive',
                'category' => 'EXTERNAL DEVICES',
                'image_path' => '/images/components/external-hdd.png',
                'description' => 'An external hard drive is a portable storage device that connects to a computer via USB, Thunderbolt, or FireWire. It is housed in its own enclosure and can be easily disconnected and moved between different devices.',
                'specifications' => json_encode([
                    'function' => 'Provides portable, high-capacity storage for backing up system data and transferring large files.',
                ]),
                'is_featured' => false,
                'is_available' => true,
            ],
            [
                'name' => 'Web Camera',
                'category' => 'EXTERNAL DEVICES',
                'image_path' => '/images/components/webcam.png',
                'description' => 'A web camera, or webcam, is a video camera that feeds or streams an image or video in real-time to or through a computer network. External units often offer superior resolution (1080p/4K) compared to built-in laptop cameras.',
                'specifications' => json_encode([
                    'function' => 'Captures video for live streaming, video conferencing, and recording content.',
                ]),
                'is_featured' => false,
                'is_available' => true,
            ],
            [
                'name' => 'Projector',
                'category' => 'EXTERNAL DEVICES',
                'image_path' => '/images/components/projector.png',
                'description' => 'A projector is an optical device that projects an image (or moving images) onto a surface, commonly a projection screen. Most projectors create an image by shining a light through a small transparent lens.',
                'specifications' => json_encode([
                    'function' => 'Displays video output on a large scale for presentations, movies, or classrooms.',
                ]),
                'is_featured' => false,
                'is_available' => true,
            ],
            [
                'name' => 'Printer',
                'category' => 'EXTERNAL DEVICES',
                'image_path' => '/images/components/printer.png',
                'description' => 'A printer is an external hardware output device that takes the electronic data stored on a computer or other device and generates a hard copy. Key technologies include Inkjet (for photos) and Laser (for text).',
                'specifications' => json_encode([
                    'function' => 'Produces physical copies of digital documents, photographs, and graphics.',
                ]),
                'is_featured' => false,
                'is_available' => true,
            ],
            [
                'name' => 'Hard Disk Drive',
                'category' => 'EXTERNAL DEVICES',
                'image_path' => '/images/components/hdd.png',
                'description' => 'A Hard Disk Drive (HDD) is an electro-mechanical data storage device that stores and retrieves digital data using magnetic storage and rotating platters. It serves as a cost-effective solution for mass storage.',
                'specifications' => json_encode([
                    'function' => 'Stores operating systems and user files magnetically with high capacity at low cost.',
                ]),
                'is_featured' => false,
                'is_available' => true,
            ],
        ];

        foreach ($libraryParts as $partData) {
            // Generate slug from name
            $partData['slug'] = Str::slug($partData['name']);
            LibraryPart::updateOrCreate(['slug' => $partData['slug']], $partData);
        }
        
        $this->command->info('Library parts seeded successfully!');
    }
}
