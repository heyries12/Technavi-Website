@extends('layouts.libraryparts')

@section('title', 'Network & Connectivity')

@section('content')

<!-- Google Fonts: Montserrat for Modern Titles -->
<link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;700;900&display=swap" rel="stylesheet">

<style>
    /* Modern Font Class */
    .font-modern {
        font-family: 'Montserrat', sans-serif;
    }

    /* Modern Glass Card */
    .modern-card {
        background: rgba(30, 41, 59, 0.6);
        backdrop-filter: blur(12px);
        border: 1px solid rgba(255, 255, 255, 0.05);
        box-shadow: 0 20px 40px rgba(0, 0, 0, 0.4);
    }

    /* 3D Gallery Styles */
    .gallery-container {
        perspective: 1200px;
        overflow: hidden;
        padding: 40px 0;
        width: 100%;
        display: flex;
        justify-content: center;
    }

    .gallery-track {
        display: flex;
        align-items: center;
        gap: 40px;
        transition: transform 0.5s cubic-bezier(0.25, 0.46, 0.45, 0.94);
        transform-style: preserve-3d;
        width: max-content;
        padding: 0;
    }

    .gallery-item {
        width: 220px;
        height: 220px;
        flex-shrink: 0;
        transition: all 0.5s ease;
        transform-style: preserve-3d;
        transform: scale(0.85) rotateY(25deg);
        opacity: 0.6;
        filter: blur(1px) brightness(0.7);
        border-radius: 1rem;
    }

    .gallery-item.active {
        transform: scale(1.1) rotateY(0deg);
        opacity: 1;
        filter: blur(0px) brightness(1);
        z-index: 20;
        box-shadow: 0 0 50px rgba(59, 130, 246, 0.4);
        border: 2px solid rgba(59, 130, 246, 0.8);
    }
    
    .gallery-item img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        border-radius: 0.8rem;
    }
</style>

<div class="container mx-auto px-4 pt-24 pb-20 max-w-6xl relative z-30">

    <!-- Page Header -->
    <div class="text-center mb-12 animate-slide-up relative z-30">
        <div class="flex items-center justify-center gap-4 mb-4">
            <div class="w-16 h-16 bg-gradient-to-br from-cyan-400 to-blue-600 rounded-2xl flex items-center justify-center shadow-lg shadow-cyan-500/30 transform -rotate-12">
                <svg width="40" height="40" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M8.111 16.404a5.5 5.5 0 017.778 0M12 20h.01m-7.08-7.071c3.904-3.905 10.236-3.905 14.141 0M1.394 9.393c5.857-5.857 15.355-5.857 21.213 0" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </div>
            <h1 class="text-3xl md:text-4xl font-bold text-white tracking-tight font-modern">
                NETWORK & CONNECTIVITY
            </h1>
        </div>
        <p class="text-sm md:text-base text-cyan-400 font-medium tracking-wide font-modern">
            Connect Your PC to the World
        </p>
    </div>

    <!-- SECTION 1: FEATURED -->
    <div class="mb-6">
        <h2 class="text-2xl font-semibold text-white mb-2 tracking-wide font-modern uppercase italic relative z-10">Featuring</h2>
        <div class="h-0.5 w-full bg-gradient-to-r from-blue-500/50 via-cyan-500/50 to-transparent"></div>
    </div>

    <!-- Featured Display Box -->
    <div class="modern-card rounded-3xl overflow-hidden min-h-[450px] flex flex-col md:flex-row transition-all duration-500 relative group" id="featuredContainer">
        
        <!-- Glow Effect -->
        <div class="absolute top-0 left-0 w-full h-full bg-gradient-to-br from-blue-900/20 via-transparent to-cyan-900/20 pointer-events-none"></div>

        <!-- Left: Image Area -->
        <div class="md:w-2/5 p-10 flex items-center justify-center relative">
            <!-- Image Glow -->
            <div class="absolute w-[300px] h-[300px] bg-blue-500/10 rounded-full blur-3xl -z-10 animate-pulse"></div>
            
            <img id="featuredImage"
                 src=""
                 alt="Featured Network & Connectivity Component"
                 class="relative z-10 w-full max-w-[320px] object-contain drop-shadow-2xl transform hover:scale-105 transition duration-500">
        </div>

        <!-- Right: Text Area -->
        <div class="md:w-3/5 p-8 md:p-12 flex flex-col justify-center relative z-20">
            <h3 id="featuredTitle" class="text-4xl font-bold text-white mb-6 border-b border-blue-500/30 pb-3 inline-block w-fit tracking-wide font-modern">
            </h3>
            
            <div class="space-y-8 leading-relaxed text-gray-300">
                <p id="featuredDesc" class="text-lg font-light font-modern">
                </p>
                <div class="bg-black/30 p-6 rounded-2xl border-l-4 border-blue-500 backdrop-blur-sm">
                    <strong class="block text-blue-400 mb-2 text-sm uppercase tracking-wider font-bold font-modern">Primary Function</strong>
                    <span id="featuredFunc" class="font-medium italic text-gray-200 text-base">
                    </span>
                </div>
            </div>
        </div>
    </div>


    <!-- SECTION 2: 3D ROTATING GALLERY -->
    <div class="mt-20">
        <h2 class="text-2xl font-semibold text-white mb-2 tracking-wide font-modern uppercase italic">Network & Connectivity</h2>
        <div class="h-0.5 w-full bg-gradient-to-r from-cyan-500/50 via-blue-500/50 to-transparent mb-10"></div>

        <!-- 3D Gallery Wrapper -->
        <div class="relative group w-full flex justify-center items-center">
            
            <!-- Left Arrow -->
            <button onclick="rotateGallery('left')" class="absolute left-0 md:-left-4 top-1/2 -translate-y-1/2 z-40 bg-black/60 hover:bg-cyan-600 text-white w-14 h-14 rounded-full transition flex items-center justify-center border border-white/20 shadow-lg backdrop-blur-sm">
                <i class="fa-solid fa-chevron-left text-xl"></i>
            </button>

            <!-- Gallery Container -->
            <div class="gallery-container w-full" id="galleryContainer">
                <div id="galleryTrack" class="gallery-track">
                </div>
            </div>

            <!-- Right Arrow -->
            <button onclick="rotateGallery('right')" class="absolute right-0 md:-right-4 top-1/2 -translate-y-1/2 z-40 bg-black/60 hover:bg-cyan-600 text-white w-14 h-14 rounded-full transition flex items-center justify-center border border-white/20 shadow-lg backdrop-blur-sm">
                <i class="fa-solid fa-chevron-right text-xl"></i>
            </button>
        </div>
    </div>

    <!-- Footer Tagline -->
    <div class="text-center mt-20 mb-8">
        <div class="flex items-center justify-center gap-3 text-cyan-400 font-bold tracking-widest animate-pulse font-modern">
            <div class="p-2 bg-cyan-400/10 rounded-full"><i class="fa-solid fa-play text-sm"></i></div>
            <span class="text-lg">Build Smart. Learn Easy. Upgrade Confidently.</span>
        </div>
    </div>

</div>

<script>
    const componentsData = [
        {
            id: 'nic',
            name: 'NIC',
            fullName: 'Network Interface Card',
            image: '/images/components/nic.png',
            description: 'A Network Interface Card (NIC) is a hardware component that connects a computer to a network. It can be integrated into the motherboard or added as an expansion card. Modern NICs support Gigabit or even 10 Gigabit Ethernet speeds and include features like Wake-on-LAN and offload engines to reduce CPU usage.',
            function: 'Provides physical connection to network infrastructure and handles data packet transmission and reception.'
        },
        {
            id: 'ethernet_cable',
            name: 'Ethernet Cable',
            fullName: 'Ethernet Cable (Cat5e/Cat6/Cat7)',
            image: '/images/components/ethernet-cable.png',
            description: 'Ethernet cables are the physical medium for wired network connections. Different categories (Cat5e, Cat6, Cat6a, Cat7) support varying speeds and distances. Cat6 cables support up to 10 Gbps over short distances and are shielded against electromagnetic interference, making them ideal for reliable, high-speed connections.',
            function: 'Transmits data signals between network devices using twisted pair copper wires.'
        },
        {
            id: 'wireless_adapter',
            name: 'Wireless Adapter',
            fullName: 'Wireless Network Adapter',
            image: '/images/components/wireless-adapter.png',
            description: 'A wireless network adapter enables a computer to connect to Wi-Fi networks. It can be internal (PCIe card or M.2 module) or external (USB dongle). Modern adapters support Wi-Fi 6 (802.11ax) or Wi-Fi 6E standards, offering speeds up to several Gbps and improved performance in congested environments.',
            function: 'Converts digital data into radio signals for wireless communication with access points and routers.'
        },
        {
            id: 'modem',
            name: 'Modem',
            fullName: 'Modem',
            image: '/images/components/modem.png',
            description: 'A modem (modulator-demodulator) is a device that converts digital data from a computer into analog signals for transmission over telephone lines, cable, or fiber optic networks, and vice versa. It serves as the gateway between your local network and your Internet Service Provider (ISP).',
            function: 'Establishes and maintains the connection to the Internet Service Provider and converts signals between digital and analog formats.'
        },
        {
            id: 'router',
            name: 'Router',
            fullName: 'Wireless Router',
            image: '/images/components/router.png',
            description: 'A router directs data traffic between devices on a local network and the internet. Modern routers combine routing, switching, and wireless access point functionality. They include features like dual-band or tri-band Wi-Fi, Quality of Service (QoS), firewall protection, and parental controls.',
            function: 'Routes data packets between networks, assigns IP addresses via DHCP, and provides wireless connectivity.'
        },
        {
            id: 'network_switch',
            name: 'Network Switch',
            fullName: 'Network Switch',
            image: '/images/components/network-switch.png',
            description: 'A network switch is a multi-port device that connects multiple wired devices on a local area network (LAN). Unlike hubs, switches intelligently forward data only to the intended recipient device by learning MAC addresses. Managed switches offer advanced features like VLAN support, port mirroring, and link aggregation.',
            function: 'Connects multiple wired devices together and efficiently forwards data packets to the correct destination port.'
        },
        {
            id: 'access_point',
            name: 'Access Point',
            fullName: 'Wireless Access Point (WAP)',
            image: '/images/components/access-point.png',
            description: 'A Wireless Access Point (WAP) extends the wireless coverage of an existing wired network. Unlike a router, it doesn\'t assign IP addresses or perform NAT. WAPs are ideal for businesses or large homes needing extensive Wi-Fi coverage. They support features like multiple SSIDs, guest networks, and seamless roaming.',
            function: 'Broadcasts wireless signals to extend network coverage and allows wireless devices to connect to a wired network infrastructure.'
        }
    ];

    let currentIndex = 0;
    const track = document.getElementById('galleryTrack');

    window.onload = function() {
        renderGallery();
        updateFeatured(0);
        setTimeout(updateGalleryVisuals, 50);
        
        window.addEventListener('resize', updateGalleryVisuals);
    };

    function renderGallery() {
        track.innerHTML = '';
        componentsData.forEach((data, index) => {
            const item = document.createElement('div');
            item.className = 'gallery-item group/card cursor-pointer bg-gray-800 relative overflow-hidden';
            item.onclick = () => {
                currentIndex = index;
                updateFeatured(index);
                updateGalleryVisuals();
            };
            
            item.innerHTML = `
                <div class="absolute inset-0 bg-gradient-to-t from-black/90 to-transparent z-10 pointer-events-none"></div>
                <img src="${data.image}" alt="${data.name}" class="group-hover/card:scale-110 transition duration-700 ease-in-out">
                <h4 class="absolute bottom-4 left-0 right-0 text-center z-20 text-white font-bold uppercase tracking-widest text-sm font-modern text-shadow">
                    ${data.name}
                </h4>
                <div class="absolute inset-0 border-2 border-transparent group-hover/card:border-blue-400/50 rounded-2xl transition z-20"></div>
            `;
            track.appendChild(item);
        });
    }

    function updateFeatured(index) {
        const data = componentsData[index];
        const container = document.getElementById('featuredContainer');
        const img = document.getElementById('featuredImage');
        const title = document.getElementById('featuredTitle');
        const desc = document.getElementById('featuredDesc');
        const func = document.getElementById('featuredFunc');

        container.style.opacity = '0.9';
        img.style.transform = 'scale(0.95)';

        setTimeout(() => {
            img.src = data.image;
            title.innerText = data.fullName;
            desc.innerText = data.description;
            func.innerText = data.function;

            container.style.opacity = '1';
            img.style.transform = 'scale(1)';
        }, 150);
    }

    function rotateGallery(direction) {
        if (direction === 'left') {
            currentIndex = (currentIndex - 1 + componentsData.length) % componentsData.length;
        } else {
            currentIndex = (currentIndex + 1) % componentsData.length;
        }
        updateFeatured(currentIndex);
        updateGalleryVisuals();
    }

    function updateGalleryVisuals() {
        const items = document.querySelectorAll('.gallery-item');
        const containerWidth = document.getElementById('galleryContainer').offsetWidth;
        const itemWidth = 220;
        const gap = 40;
        const totalItemSpace = itemWidth + gap;
        
        const shift = (containerWidth / 2 - itemWidth / 2) - (currentIndex * totalItemSpace);
        
        track.style.transform = `translateX(${shift}px)`;

        items.forEach((item, index) => {
            item.classList.remove('active');
            
            let transform = 'scale(0.85) rotateY(25deg)';
            let opacity = '0.6';
            let filter = 'blur(1px) brightness(0.7)';
            let zIndex = '1';

            if (index === currentIndex) {
                item.classList.add('active');
                transform = 'scale(1.15) rotateY(0deg)';
                opacity = '1';
                filter = 'blur(0px) brightness(1)';
                zIndex = '10';
            } else if (index < currentIndex) {
                transform = 'scale(0.85) rotateY(25deg)';
            } else {
                transform = 'scale(0.85) rotateY(-25deg)';
            }

            item.style.transform = transform;
            item.style.opacity = opacity;
            item.style.filter = filter;
            item.style.zIndex = zIndex;
        });
    }
</script>

@endsection