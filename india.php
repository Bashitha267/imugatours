<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Imugaa Tours India - Curated Experiences</title>
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        roamMarble: '#fcfcfc',
                        roamRoyal: '#1a2e40',
                        roamGold: '#bfa37a',
                        roamDark: '#0d1620',
                    }
                }
            }
        }
    </script>
    <!-- Custom Style Sheet -->
    <link rel="stylesheet" href="style.css">
    <style>
        /* Quick-filter pill active override */
        #filter-all.bg-roamRoyal,
        #filter-kerala.bg-roamRoyal,
        #filter-south.bg-roamRoyal,
        #filter-north.bg-roamRoyal,
        #filter-himalayas.bg-roamRoyal {
            background: #1a2e40 !important;
            color: #fff !important;
        }
    </style>
</head>
<body class="bg-roamMarble text-roamRoyal">

    <!-- Scroll Track for Hero Zoom Animation -->
    <div class="scroll-track" id="hero-scroll-track">
        
        <!-- Sticky Hero Container -->
        <div class="sticky-hero bg-roamMarble">
            
            <!-- Background Wavy Lines Pattern -->
            <svg id="wavy-bg" class="bg-pattern" viewBox="0 0 1440 800" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M-100,150 Q300,50 700,200 T1500,100" stroke="#1a2e40" stroke-width="1.5" stroke-dasharray="6 6" opacity="0.2"/>
                <path d="M-100,180 Q350,120 800,100 T1500,220" stroke="#bfa37a" stroke-width="1.2" opacity="0.2"/>
                <path d="M100,700 Q500,600 900,750 T1600,600" stroke="#1a2e40" stroke-width="1" opacity="0.15"/>
                <path d="M-200,400 Q400,200 720,400 T1640,400" stroke="#bfa37a" stroke-width="1" opacity="0.2"/>
                <path d="M-200,450 Q380,480 720,400 T1640,350" stroke="#1a2e40" stroke-width="0.8" opacity="0.25"/>
            </svg>

            <!-- Navigation Header -->
            <header id="main-header" class="absolute top-0 left-0 w-full p-6 md:p-8 flex justify-between items-center z-50 text-roamRoyal transition-colors duration-500">
                <a href="index.php" class="group">
                    <span class="font-cinzel text-lg sm:text-xl md:text-2xl font-bold tracking-[0.2em] transition-all">IMUGAA TOURS</span>
                </a>
                
                <div class="flex items-center gap-4 md:gap-8">
                    <!-- Country Selector Dropdown -->
                    <div class="country-dropdown">
                        <button class="inline-flex items-center gap-1 text-[10px] md:text-xs font-semibold tracking-[0.15em] uppercase border border-current/30 rounded-full px-3 py-1.5 hover:bg-current/10 transition-all">
                            <span>India</span>
                            <svg class="w-2.5 h-2.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                        </button>
                        <div class="country-dropdown-content">
                            <a href="index.php?country=sri-lanka">
                                <span class="w-2.5 h-2.5 rounded-full bg-amber-500"></span> Sri Lanka
                            </a>
                            <a href="index.php?country=india">
                                <span class="w-2.5 h-2.5 rounded-full bg-blue-500"></span> India
                            </a>
                            <div class="border-t border-gray-100"></div>
                            <a href="index.php?switch=1" class="text-xs text-gray-400">
                                ↺ Change Selection
                            </a>
                        </div>
                    </div>

                    <nav class="hidden md:flex items-center gap-6 text-[10px] md:text-xs tracking-[0.2em]">
                        <a href="#contact" class="nav-link">PLAN YOUR TRIP</a>
                        <a href="about.php" class="nav-link">ABOUT US</a>
                        <a href="login.php" id="nav-btn-login" class="border border-roamRoyal/40 rounded-full px-4 py-2 hover:bg-roamRoyal hover:text-white transition-all duration-300">MEMBER LOGIN</a>
                    </nav>

                    <!-- Hamburger Menu Button -->
                    <button id="hamburger-btn" class="block md:hidden p-1 hover:opacity-75 transition-opacity" aria-label="Menu">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 8h16M4 16h16"></path>
                        </svg>
                    </button>
                </div>
            </header>

            <!-- Background Text (Fades out on scroll) -->
            <div class="absolute inset-0 flex flex-col justify-between items-center py-[15vh] z-20 pointer-events-none select-none">
                <div class="text-center bg-text-el transition-opacity duration-300">
                    <span class="text-[10px] md:text-xs tracking-[0.4em] text-roamGold font-medium uppercase">Curated Experiences</span>
                </div>
                
                <h1 class="font-cinzel text-roamRoyal flex flex-col items-center w-full">
                    <span class="text-6xl sm:text-8xl md:text-[11vw] font-bold tracking-[0.15em] bg-text-el transition-opacity duration-300 leading-none">IMUGAA</span>
                    <div class="h-[38vh] min-height-[280px] md:h-[35vh]"></div>
                    <span class="text-6xl sm:text-8xl md:text-[11vw] font-bold tracking-[0.15em] bg-text-el transition-opacity duration-300 leading-none">INDIA</span>
                </h1>
                
                <div class="text-center bg-text-el transition-opacity duration-300">
                    <span class="text-[10px] md:text-xs tracking-[0.4em] text-roamGold font-medium uppercase">Est. 2021</span>
                </div>
            </div>

            <!-- Expanding Video Container -->
            <div id="video-zoom-container" class="video-zoom-container">
                <video autoplay loop muted playsinline id="hero-video">
                    <source src="https://assets.mixkit.co/videos/preview/mixkit-aerial-view-of-thick-rainforest-canopy-41883-large.mp4" type="video/mp4">
                    Your browser does not support the video tag.
                </video>
                
                <!-- Video Overlay Content (Fades in on scroll) -->
                <div id="video-overlay" class="video-overlay-content opacity-0">
                    <div class="text-center max-w-2xl px-4">
                        <span class="font-signature text-white text-3xl sm:text-5xl md:text-7xl block mb-6 drop-shadow-md">
                            #IncredibleIndia
                        </span>
                        <p class="text-[10px] md:text-xs tracking-[0.3em] text-white/90 uppercase mb-8 font-light leading-relaxed">
                            Meaningful journeys, lasting memories.
                        </p>
                        <a href="#packages-section" class="inline-block text-[10px] md:text-xs tracking-[0.2em] font-semibold text-white uppercase border border-white rounded-full px-8 py-3.5 hover:bg-white hover:text-roamDark transition-all duration-300 shadow-lg">
                            Explore Your India Escape
                        </a>
                    </div>
                </div>
            </div>

            <!-- Scroll Indicator -->
            <div id="scroll-indicator" class="scroll-down-indicator">
                <span class="mb-2 text-[9px] text-roamRoyal">Scroll</span>
                <svg class="w-4 h-4 text-roamRoyal" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7-7-7m14-6l-7 7-7-7"></path></svg>
            </div>

        </div>
    </div>

    <!-- Packages Section -->
    <section id="packages-section" class="relative z-30 bg-roamMarble py-24 px-6 md:px-12 max-w-7xl mx-auto">
        <div class="text-center mb-12">
            <span class="text-roamGold font-semibold text-xs tracking-[0.3em] uppercase block mb-3">EXCLUSIVE ACTIVE ESCAPES</span>
            <h2 class="font-cinzel text-3xl md:text-5xl font-bold text-roamRoyal tracking-wide">
                CURATED TOURS & PACKAGES
            </h2>
            <div class="w-12 h-[1px] bg-roamRoyal mx-auto mt-6"></div>
        </div>

        <!-- Regional Info Banner -->
        <?php
        $regionData = [
            'kerala'     => [
                'tag'   => 'God\'s Own Country',
                'title' => 'Kerala – Backwaters, Beaches & Western Ghats',
                'desc'  => 'Paddle through serene backwater canals, trek misty mountains, and cycle through lush spice gardens and coastal villages. Kerala offers an unmatched blend of nature, culture, and adventure.',
                'img'   => 'https://offbeatpedals.com/wp-content/uploads/2023/03/alleppey-to-mararri-paddy-fields-1-e1747012278582-600x420.jpg',
            ],
            'tamil-nadu' => [
                'tag'   => 'Land of Temples',
                'title' => 'Tamil Nadu – Ancient Temples & Coastal Roads',
                'desc'  => 'Cycle from the UNESCO heritage temples of Mahabalipuram to the colonial charm of Pondicherry and the misty Nilgiri hills. A journey through ancient civilizations and breathtaking landscapes.',
                'img'   => 'https://offbeatpedals.com/wp-content/uploads/2025/03/IMG_20250112_131527-600x420.jpg',
            ],
            'karnataka'  => [
                'tag'   => 'Land of Diversity',
                'title' => 'Karnataka – Coffee Estates, Palaces & Wildlife',
                'desc'  => 'Ride through the royal city of Mysore, coffee-scented Coorg hills, and Bandipur\'s wildlife-rich forests. Karnataka combines regal heritage with remarkable natural beauty on every route.',
                'img'   => 'https://offbeatpedals.com/wp-content/uploads/2020/06/athoor-1-600x420.jpg',
            ],
            'goa'        => [
                'tag'   => 'Pearl of the Orient',
                'title' => 'Goa – Beaches, Spice Trails & Coastal Cycling',
                'desc'  => 'Start your South India cycling adventure from Goa\'s golden beaches and wind your way south through fishing villages, coconut groves, and the stunning Konkan coastline.',
                'img'   => 'https://offbeatpedals.com/wp-content/uploads/2024/07/athirapally-cycling-1-600x420.jpg',
            ],
            'rajasthan'  => [
                'tag'   => 'Land of Kings',
                'title' => 'Rajasthan – Desert Dunes, Forts & Royal Heritage',
                'desc'  => 'Pedal through golden deserts, majestic forts, and vibrant royal cities. Rajasthan offers an extraordinary cycling experience through ancient caravan routes and Mughal heritage sites.',
                'img'   => 'https://offbeatpedals.com/wp-content/uploads/2021/07/rajasthan-rural-cyling-passing-by-villagers-1-600x420.jpg',
            ],
            'himalayas'  => [
                'tag'   => 'Roof of the World',
                'title' => 'Himalayas – High Passes, Monasteries & Glaciers',
                'desc'  => 'Conquer the world\'s highest roads and cycle through breathtaking Himalayan landscapes. From Leh Ladakh to pristine mountain valleys, this is the ultimate challenge for adventure cyclists.',
                'img'   => 'https://offbeatpedals.com/wp-content/uploads/2023/04/leh-to-kovalam-cycling-1-600x420.jpg',
            ],
        ];
        foreach ($regionData as $rKey => $rInfo): ?>
        <div id="banner-<?php echo $rKey; ?>" class="region-info-banner hidden mb-10 rounded-2xl overflow-hidden shadow-sm border border-roamRoyal/10">
            <div class="grid grid-cols-1 md:grid-cols-5">
                <div class="md:col-span-2 h-48 md:h-auto bg-cover bg-center" style="background-image:url('<?php echo $rInfo['img']; ?>'); min-height:200px;"></div>
                <div class="md:col-span-3 p-8 bg-roamRoyal text-white flex flex-col justify-center">
                    <p class="text-roamGold text-[10px] font-bold tracking-[0.3em] uppercase mb-2"><?php echo $rInfo['tag']; ?></p>
                    <h3 class="font-cinzel text-xl md:text-2xl font-bold mb-3 tracking-wide"><?php echo $rInfo['title']; ?></h3>
                    <p class="text-white/80 text-xs leading-relaxed font-light"><?php echo $rInfo['desc']; ?></p>
                </div>
            </div>
        </div>
        <?php endforeach; ?>

        <!-- Filter Controls & Search Box -->
        <div class="bg-white rounded-3xl p-6 md:p-8 shadow-sm border border-roamRoyal/10 mb-12">
            <div class="flex flex-col md:flex-row justify-between items-center gap-6">
                <!-- Location Quick-Filter Pills -->
                <div class="flex flex-wrap gap-2.5 justify-center md:justify-start w-full md:w-auto">
                    <button onclick="filterRegionQuick('all')" id="filter-all" class="category-filter-btn bg-roamRoyal text-white shadow-md rounded-full px-5 py-2 text-xs font-bold uppercase tracking-wider transition-all duration-300">
                        🗺️ All Tours
                    </button>
                    <button onclick="filterRegionQuick('kerala')" id="filter-kerala" class="category-filter-btn bg-white text-roamRoyal border border-roamRoyal/15 rounded-full px-5 py-2 text-xs font-bold uppercase tracking-wider transition-all duration-300 hover:border-roamRoyal hover:shadow-md">
                        🌴 Kerala
                    </button>
                    <button onclick="filterRegionQuick('south')" id="filter-south" class="category-filter-btn bg-white text-roamRoyal border border-roamRoyal/15 rounded-full px-5 py-2 text-xs font-bold uppercase tracking-wider transition-all duration-300 hover:border-roamRoyal hover:shadow-md">
                        🏛️ South India
                    </button>
                    <button onclick="filterRegionQuick('north')" id="filter-north" class="category-filter-btn bg-white text-roamRoyal border border-roamRoyal/15 rounded-full px-5 py-2 text-xs font-bold uppercase tracking-wider transition-all duration-300 hover:border-roamRoyal hover:shadow-md">
                        🏰 North India
                    </button>
                    <button onclick="filterRegionQuick('himalayas')" id="filter-himalayas" class="category-filter-btn bg-white text-roamRoyal border border-roamRoyal/15 rounded-full px-5 py-2 text-xs font-bold uppercase tracking-wider transition-all duration-300 hover:border-roamRoyal hover:shadow-md">
                        🏔️ Himalayas
                    </button>
                </div>

                <!-- Search Input -->
                <div class="relative w-full md:w-80">
                    <input type="text" id="package-search" onkeyup="searchPackages()" placeholder="Search packages, highlights..." class="w-full bg-roamMarble/30 border border-roamRoyal/10 rounded-full px-6 py-3 pl-12 text-xs text-roamRoyal font-medium focus:outline-none focus:border-roamRoyal focus:bg-white transition-all shadow-inner">
                    <span class="absolute left-5 top-3.5 text-roamRoyal/50">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                    </span>
                </div>
            </div>
        </div>

        <!-- Packages Grid -->
        <div id="packages-container" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            <?php
            $packagesFile = 'packages.json';
            $packages = [];
            if (file_exists($packagesFile)) {
                $packages = json_decode(file_get_contents($packagesFile), true);
            }
            
            $indiaPackages = array_filter($packages, function($pkg) {
                return isset($pkg['destination']) && $pkg['destination'] === 'india';
            });

            if (empty($indiaPackages)):
            ?>
                <div class="col-span-full text-center text-gray-500 py-16">
                    No packages available at this moment.
                </div>
            <?php else: ?>
                <?php foreach ($indiaPackages as $pkg): ?>
                    <div class="package-card bg-white rounded-3xl overflow-hidden shadow-sm hover:shadow-xl transition-all duration-500 flex flex-col justify-between group border border-roamRoyal/5" 
                         data-category="<?php echo htmlspecialchars($pkg['category'] ?? 'adventure'); ?>" 
                         data-title="<?php echo htmlspecialchars(strtolower($pkg['title'])); ?>" 
                         data-highlights="<?php echo htmlspecialchars(strtolower(implode(' ', $pkg['highlights']))); ?>"
                         data-resort="<?php echo htmlspecialchars(strtolower($pkg['resort'])); ?>"
                         data-region="<?php echo htmlspecialchars($pkg['region'] ?? 'all'); ?>">
                        
                        <div class="h-64 overflow-hidden relative">
                            <img src="<?php echo htmlspecialchars($pkg['image']); ?>" alt="<?php echo htmlspecialchars($pkg['title']); ?>" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700 ease-out">
                            <div class="absolute inset-0 bg-gradient-to-t from-roamDark/60 via-transparent to-transparent"></div>
                            
                            <!-- Price Badge -->
                            <span class="absolute top-4 left-4 bg-roamRoyal text-white text-[10px] font-bold tracking-[0.15em] uppercase rounded-full px-4 py-1.5 shadow-md">
                                $<?php echo number_format($pkg['price']); ?> USD
                            </span>
                            
                            <!-- Category Badge -->
                            <span class="absolute top-4 right-4 bg-roamGold text-roamDark text-[9px] font-bold tracking-[0.2em] uppercase rounded-full px-3 py-1 shadow-sm">
                                <?php echo htmlspecialchars($pkg['category'] ?? 'adventure'); ?>
                            </span>

                            <!-- Duration Badge -->
                            <span class="absolute bottom-4 right-4 text-white text-[10px] font-medium tracking-wide bg-black/40 backdrop-blur-sm rounded-full px-3 py-1">
                                📅 <?php echo htmlspecialchars($pkg['duration']); ?>
                            </span>

                            <!-- Region Badge -->
                            <?php if (!empty($pkg['region'])): ?>
                            <span class="absolute bottom-4 left-4 text-white text-[10px] font-medium tracking-wide bg-black/40 backdrop-blur-sm rounded-full px-3 py-1 capitalize">
                                📍 <?php echo str_replace('-', ' ', htmlspecialchars($pkg['region'])); ?>
                            </span>
                            <?php endif; ?>
                        </div>
                        
                        <div class="p-6 md:p-8 flex-1 flex flex-col justify-between">
                            <div>
                                <span class="text-roamGold text-[10px] font-bold tracking-[0.15em] uppercase block mb-1">
                                    <?php echo htmlspecialchars($pkg['resort']); ?>
                                </span>
                                <h3 class="font-cinzel text-lg font-bold text-roamRoyal tracking-wide mb-4 group-hover:text-roamGold transition-colors">
                                    <?php echo htmlspecialchars($pkg['title']); ?>
                                </h3>
                                
                                <ul class="space-y-3 mb-6">
                                    <?php foreach ($pkg['highlights'] as $hl): ?>
                                        <li class="flex items-start gap-2 text-xs text-gray-600 font-light leading-relaxed">
                                            <span class="text-roamGold font-bold mt-0.5">✔</span>
                                            <span><?php echo htmlspecialchars($hl); ?></span>
                                        </li>
                                    <?php endforeach; ?>
                                </ul>
                            </div>
                            
                            <!-- Controls -->
                            <div class="pt-5 border-t border-gray-100">
                                <button onclick="triggerInquiryModal('<?php echo addslashes($pkg['title']); ?>', '<?php echo htmlspecialchars($pkg['duration']); ?>', '<?php echo number_format($pkg['price']); ?>')" class="w-full bg-roamRoyal hover:bg-roamDark text-white rounded-full py-3.5 text-xs font-semibold tracking-wider uppercase transition-all duration-300 text-center shadow-md">
                                    Book / Inquire Now
                                </button>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </section>

    <!-- Below the Fold Section (Curated Experiences) -->
    <section id="experiences" class="relative z-30 bg-roamMarble py-24 px-6 md:px-12 max-w-7xl mx-auto">
        <div class="text-center mb-16">
            <span class="text-roamGold font-semibold text-xs tracking-[0.3em] uppercase block mb-3">EXPERIENTIAL TRAVEL</span>
            <h2 class="font-cinzel text-3xl md:text-5xl font-bold text-roamRoyal tracking-wide">
                CURATED WONDERS
            </h2>
            <div class="w-12 h-[1px] bg-roamRoyal mx-auto mt-6"></div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <!-- Experience 1 -->
            <div class="bg-white rounded-2xl overflow-hidden shadow-sm hover:shadow-xl transition-all duration-500 group">
                <div class="h-64 overflow-hidden relative">
                    <img src="https://images.unsplash.com/photo-1598977123418-45f04b01d4ec?q=80&w=600&auto=format&fit=crop" 
                         alt="Royal Heritage" 
                         class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700">
                    <div class="absolute inset-0 bg-gradient-to-t from-roamDark/60 to-transparent"></div>
                    <span class="absolute bottom-4 left-6 text-white font-cinzel text-2xl font-bold">01</span>
                </div>
                <div class="p-8">
                    <h3 class="font-cinzel text-lg font-bold text-roamRoyal tracking-wider mb-3">ROYAL LIVING</h3>
                    <p class="text-xs md:text-sm text-gray-600 font-light leading-relaxed mb-6">
                        Stay in majestically restored palaces, explore sandstone forts, and dive deep into the cultural royalty of Rajasthan.
                    </p>
                    <a href="#" class="text-xs font-semibold text-roamRoyal tracking-wider uppercase border-b border-roamRoyal/20 pb-1 hover:border-roamRoyal transition-all">
                        View Palaces →
                    </a>
                </div>
            </div>

            <!-- Experience 2 -->
            <div class="bg-white rounded-2xl overflow-hidden shadow-sm hover:shadow-xl transition-all duration-500 group">
                <div class="h-64 overflow-hidden relative">
                    <img src="https://images.unsplash.com/photo-1593693397690-362cb9666fc2?q=80&w=600&auto=format&fit=crop" 
                         alt="Kerala Backwaters" 
                         class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700">
                    <div class="absolute inset-0 bg-gradient-to-t from-roamDark/60 to-transparent"></div>
                    <span class="absolute bottom-4 left-6 text-white font-cinzel text-2xl font-bold">02</span>
                </div>
                <div class="p-8">
                    <h3 class="font-cinzel text-lg font-bold text-roamRoyal tracking-wider mb-3">SERENE BACKWATERS</h3>
                    <p class="text-xs md:text-sm text-gray-600 font-light leading-relaxed mb-6">
                        Cruise along private luxury houseboats in Kerala, surrounded by lush coconut palms, quiet villages, and tranquil canals.
                    </p>
                    <a href="#" class="text-xs font-semibold text-roamRoyal tracking-wider uppercase border-b border-roamRoyal/20 pb-1 hover:border-roamRoyal transition-all">
                        Explore Backwaters →
                    </a>
                </div>
            </div>

            <!-- Experience 3 -->
            <div class="bg-white rounded-2xl overflow-hidden shadow-sm hover:shadow-xl transition-all duration-500 group">
                <div class="h-64 overflow-hidden relative">
                    <img src="https://images.unsplash.com/photo-1545205597-3d9d02c29597?q=80&w=600&auto=format&fit=crop" 
                         alt="Spiritual Retreats" 
                         class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700">
                    <div class="absolute inset-0 bg-gradient-to-t from-roamDark/60 to-transparent"></div>
                    <span class="absolute bottom-4 left-6 text-white font-cinzel text-2xl font-bold">03</span>
                </div>
                <div class="p-8">
                    <h3 class="font-cinzel text-lg font-bold text-roamRoyal tracking-wider mb-3">SPIRITUAL RETREATS</h3>
                    <p class="text-xs md:text-sm text-gray-600 font-light leading-relaxed mb-6">
                        Rejuvenate with authentic Ayurveda, practice yoga at high-altitude Himalayan retreats, and experience holy sunset rituals.
                    </p>
                    <a href="#" class="text-xs font-semibold text-roamRoyal tracking-wider uppercase border-b border-roamRoyal/20 pb-1 hover:border-roamRoyal transition-all">
                        View Retreats →
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Spice Travel Services Section -->
    <section id="services" class="relative z-30 py-24 px-6 md:px-12 border-t border-roamRoyal/10 bg-white/40">
        <div class="max-w-7xl mx-auto">
            <div class="text-center mb-16">
                <span class="text-roamGold font-semibold text-xs tracking-[0.3em] uppercase block mb-3">GLOBAL TRAVEL PARTNER</span>
                <h2 class="font-cinzel text-3xl md:text-5xl font-bold text-roamDark tracking-wide">
                    EXCLUSIVE SERVICES
                </h2>
                <p class="text-xs md:text-sm text-gray-500 font-light mt-4 max-w-xl mx-auto leading-relaxed">
                    Powered by Spice Travel, providing end-to-end luxury travel arrangements, corporate planning, and customized global itineraries.
                </p>
                <div class="w-12 h-[1px] bg-roamRoyal mx-auto mt-6"></div>
            </div>

            <?php
            $servicesList = [
                ["title" => "M.I.C.E @ SPICE", "image" => "https://images.unsplash.com/photo-1511578314322-379afb476865?q=80&w=600&auto=format&fit=crop"],
                ["title" => "GROUP TOURS", "image" => "https://images.unsplash.com/photo-1539635278303-d4002c07eae3?q=80&w=600&auto=format&fit=crop"],
                ["title" => "AIR TICKETS", "image" => "https://images.unsplash.com/photo-1436491865332-7a61a109cc05?q=80&w=600&auto=format&fit=crop"],
                ["title" => "MEETINGS", "image" => "https://images.unsplash.com/photo-1517245386807-bb43f82c33c4?q=80&w=600&auto=format&fit=crop"],
                ["title" => "VIRTUAL MEETINGS", "image" => "https://images.unsplash.com/photo-1616469829581-73993eb86b02?q=80&w=600&auto=format&fit=crop"],
                ["title" => "HOTELS", "image" => "https://images.unsplash.com/photo-1566073771259-6a8506099945?q=80&w=600&auto=format&fit=crop"],
                ["title" => "INCENTIVE TOURS", "image" => "https://images.unsplash.com/photo-1522202176988-66273c2fd55f?q=80&w=600&auto=format&fit=crop"],
                ["title" => "CUSTOMIZED HOLIDAYS", "image" => "https://images.unsplash.com/photo-1488646953014-85cb44e25828?q=80&w=600&auto=format&fit=crop"],
                ["title" => "CRUISES", "image" => "https://images.unsplash.com/photo-1548574505-5e239809ee19?q=80&w=600&auto=format&fit=crop"],
                ["title" => "CONFERENCES", "image" => "https://images.unsplash.com/photo-1475721027785-f74eccf877e2?q=80&w=600&auto=format&fit=crop"],
                ["title" => "EVENTS & EXHIBITIONS", "image" => "https://images.unsplash.com/photo-1492684223066-81342ee5ff30?q=80&w=600&auto=format&fit=crop"],
                ["title" => "FAMILY HOLIDAYS", "image" => "https://images.unsplash.com/photo-1502086223501-7ea6ecd79368?q=80&w=600&auto=format&fit=crop"],
                ["title" => "WEDDINGS", "image" => "https://images.unsplash.com/photo-1519741497674-611481863552?q=80&w=600&auto=format&fit=crop"],
                ["title" => "STUDENT TOURS", "image" => "https://images.unsplash.com/photo-1523240795612-9a054b0db644?q=80&w=600&auto=format&fit=crop"],
                ["title" => "VISA SERVICES", "image" => "https://images.unsplash.com/photo-1544016768-982d1554f0b9?q=80&w=600&auto=format&fit=crop"],
                ["title" => "SIGHTSEEING / EXCURSIONS", "image" => "https://images.unsplash.com/photo-1527631746610-bca00a040d60?q=80&w=600&auto=format&fit=crop"],
                ["title" => "RELIGIOUS TOURS", "image" => "https://images.unsplash.com/photo-1548625361-155de6c6f663?q=80&w=600&auto=format&fit=crop"],
                ["title" => "TRAVEL INSURANCE", "image" => "https://images.unsplash.com/photo-1454165804606-c3d57bc86b40?q=80&w=600&auto=format&fit=crop"],
                ["title" => "CARS & COACHES WORLDWIDE", "image" => "https://images.unsplash.com/photo-1549399542-7e3f8b79c341?q=80&w=600&auto=format&fit=crop"],
                ["title" => "ENTRANCE TICKETS", "image" => "https://images.unsplash.com/photo-1550137590-7617b6a8cd6e?q=80&w=600&auto=format&fit=crop"],
                ["title" => "INTERNATIONAL RAIL TICKETS", "image" => "https://images.unsplash.com/photo-1474487548417-781cb71495f3?q=80&w=600&auto=format&fit=crop"],
                ["title" => "AIRPORT TRANSFERS", "image" => "https://images.unsplash.com/photo-1569003339405-ea396a5a8a90?q=80&w=600&auto=format&fit=crop"],
                ["title" => "FOREX ASSISTANCE", "image" => "https://images.unsplash.com/photo-1502920514313-52581002a659?q=80&w=600&auto=format&fit=crop"],
                ["title" => "PASSPORT ASSISTANCE", "image" => "https://images.unsplash.com/photo-1593113598332-cd288d649433?q=80&w=600&auto=format&fit=crop"],
                ["title" => "LUXURY TRAIN JOURNEYS", "image" => "https://images.unsplash.com/photo-1519074002996-a69e7ac46a42?q=80&w=600&auto=format&fit=crop"],
                ["title" => "PALACE ON WHEELS", "image" => "https://images.unsplash.com/photo-1524492412937-b28074a5d7da?q=80&w=600&auto=format&fit=crop"],
                ["title" => "WEEKEND GETAWAYS", "image" => "https://images.unsplash.com/photo-1510312305653-8ed496efae75?q=80&w=600&auto=format&fit=crop"]
            ];
            ?>

            <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
                <?php foreach ($servicesList as $svc): ?>
                    <div class="bg-white rounded-2xl overflow-hidden border border-roamRoyal/10 hover:border-roamGold hover:shadow-lg transition-all duration-500 group flex flex-col">
                        <!-- Image Wrapper -->
                        <div class="relative overflow-hidden aspect-[4/3] bg-gray-100">
                            <img src="<?php echo $svc['image']; ?>" alt="<?php echo $svc['title']; ?>" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700 ease-out" loading="lazy">
                            <div class="absolute inset-0 bg-gradient-to-t from-black/20 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
                        </div>
                        <!-- Info -->
                        <div class="p-2.5 sm:p-4 flex-1 flex items-center justify-center text-center">
                            <h3 class="font-cinzel text-[10px] md:text-xs font-bold text-roamDark tracking-wider uppercase group-hover:text-roamGold transition-colors duration-300">
                                <?php echo $svc['title']; ?>
                            </h3>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- Contact Us Section -->
    <section id="contact" class="relative z-30 py-24 px-6 md:px-12 border-t border-roamRoyal/10 bg-white/30">
        <div class="max-w-7xl mx-auto">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-16 items-start">
                
                <!-- Contact Details -->
                <div class="lg:col-span-5 flex flex-col justify-between h-full">
                    <div>
                        <span class="text-roamGold font-semibold text-xs tracking-[0.3em] uppercase block mb-3">PLAN YOUR JOURNEY</span>
                        <h2 class="font-cinzel text-3xl md:text-5xl font-bold text-roamDark tracking-wide mb-6">
                            CONTACT US
                        </h2>
                        <p class="text-xs md:text-sm text-gray-500 font-light leading-relaxed mb-12 max-w-md">
                            Have questions about our curated travel itineraries or exclusive services? Reach out to our travel designers and let's craft your next perfect escape.
                        </p>
                        
                        <div class="space-y-6">
                            <!-- Detail 1 -->
                            <div class="flex items-start gap-4">
                                <div class="w-10 h-10 rounded-xl bg-roamMarble flex items-center justify-center text-roamRoyal shrink-0">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.94.725l.548 2.2a1 1 0 01-.321.988l-1.305.98a10.582 10.582 0 004.872 4.872l.98-1.305a1 1 0 01.988-.321l2.2.548a1 1 0 01.725.94V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path></svg>
                                </div>
                                <div>
                                    <h4 class="font-cinzel text-[11px] font-bold text-roamDark tracking-wider uppercase mb-1">Call Us</h4>
                                    <p class="text-xs text-gray-500 font-light">+91 11 234 5678</p>
                                </div>
                            </div>
                            <!-- Detail 2 -->
                            <div class="flex items-start gap-4">
                                <div class="w-10 h-10 rounded-xl bg-roamMarble flex items-center justify-center text-roamRoyal shrink-0">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                                </div>
                                <div>
                                    <h4 class="font-cinzel text-[11px] font-bold text-roamDark tracking-wider uppercase mb-1">Email Us</h4>
                                    <p class="text-xs text-gray-500 font-light">info@imugaatours.com</p>
                                </div>
                            </div>
                            <!-- Detail 3 -->
                            <div class="flex items-start gap-4">
                                <div class="w-10 h-10 rounded-xl bg-roamMarble flex items-center justify-center text-roamRoyal shrink-0">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                                </div>
                                <div>
                                    <h4 class="font-cinzel text-[11px] font-bold text-roamDark tracking-wider uppercase mb-1">Our Location</h4>
                                    <p class="text-xs text-gray-500 font-light">Imugaa Tours India, New Delhi, India</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Contact Form -->
                <div class="lg:col-span-7 bg-white rounded-3xl p-8 md:p-10 border border-roamRoyal/10 shadow-sm">
                    <form id="contact-form" class="space-y-6">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <!-- Name -->
                            <div>
                                <label for="name" class="block font-cinzel text-[10px] font-bold text-roamDark tracking-wider uppercase mb-2">Your Name</label>
                                <input type="text" id="name" name="name" required class="w-full bg-roamMarble/30 border border-roamRoyal/10 rounded-xl px-4 py-3 text-xs text-roamDark focus:outline-none focus:border-roamRoyal focus:ring-1 focus:ring-roamRoyal transition-all" placeholder="John Doe">
                            </div>
                            <!-- Email -->
                            <div>
                                <label for="email" class="block font-cinzel text-[10px] font-bold text-roamDark tracking-wider uppercase mb-2">Email Address</label>
                                <input type="email" id="email" name="email" required class="w-full bg-roamMarble/30 border border-roamRoyal/10 rounded-xl px-4 py-3 text-xs text-roamDark focus:outline-none focus:border-roamRoyal focus:ring-1 focus:ring-roamRoyal transition-all" placeholder="john@example.com">
                            </div>
                        </div>
                        
                        <!-- Subject -->
                        <div>
                            <label for="destination" class="block font-cinzel text-[10px] font-bold text-roamDark tracking-wider uppercase mb-2">Preferred Destination</label>
                            <select id="destination" name="destination" class="w-full bg-roamMarble/30 border border-roamRoyal/10 rounded-xl px-4 py-3 text-xs text-roamDark focus:outline-none focus:border-roamRoyal focus:ring-1 focus:ring-roamRoyal transition-all">
                                <option value="sri-lanka">Sri Lanka</option>
                                <!-- <option value="maldives">Maldives</option> -->
                                <option value="india" selected>India</option>
                            </select>
                        </div>
                        
                        <!-- Message -->
                        <div>
                            <label for="message" class="block font-cinzel text-[10px] font-bold text-roamDark tracking-wider uppercase mb-2">Message</label>
                            <textarea id="message" name="message" rows="5" required class="w-full bg-roamMarble/30 border border-roamRoyal/10 rounded-xl px-4 py-3 text-xs text-roamDark focus:outline-none focus:border-roamRoyal focus:ring-1 focus:ring-roamRoyal transition-all" placeholder="Describe your travel dreams..."></textarea>
                        </div>
                        
                        <!-- Submit Button -->
                        <button type="submit" class="w-full md:w-auto inline-flex items-center justify-center gap-2 bg-roamRoyal text-white hover:bg-roamDark rounded-full px-8 py-3.5 text-xs font-semibold tracking-wider uppercase shadow-md transition-all duration-300">
                            Send Inquiry <span>→</span>
                        </button>
                    </form>
                </div>
                
            </div>
        </div>
    </section>

    <!-- Inquiry Modal -->
    <div id="inquiry-modal" class="fixed inset-0 z-[100] bg-black/60 backdrop-blur-sm hidden items-center justify-center p-6 transition-all duration-300">
        <div class="bg-white rounded-3xl max-w-lg w-full p-8 shadow-2xl relative max-h-[90vh] overflow-y-auto">
            <button onclick="closeModal('inquiry-modal')" class="absolute top-6 right-6 text-gray-400 hover:text-gray-900 text-xl font-bold">✕</button>
            
            <span class="text-roamGold font-extrabold text-[10px] tracking-[0.3em] uppercase block mb-2">India Journeys</span>
            <h2 class="font-cinzel text-2xl font-bold text-roamRoyal tracking-wide mb-2" id="inquiry-package-title">PLAN YOUR TRIP</h2>
            <p class="text-xs text-gray-500 mb-6 font-medium" id="inquiry-package-details"></p>
            
            <form onsubmit="submitInquiryForm(event)" class="space-y-4 text-left">
                <div>
                    <label class="block text-[10px] font-bold text-gray-500 tracking-wider uppercase mb-1">Your Full Name</label>
                    <input type="text" id="inquiry-name" required class="w-full bg-roamMarble/30 border border-roamRoyal/10 rounded-xl px-4 py-3 text-xs text-roamDark focus:outline-none focus:border-roamRoyal transition-all" placeholder="Enter name">
                </div>
                <div>
                    <label class="block text-[10px] font-bold text-gray-500 tracking-wider uppercase mb-1">Your Email Address</label>
                    <input type="email" id="inquiry-email" required class="w-full bg-roamMarble/30 border border-roamRoyal/10 rounded-xl px-4 py-3 text-xs text-roamDark focus:outline-none focus:border-roamRoyal transition-all" placeholder="Enter email">
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-[10px] font-bold text-gray-500 tracking-wider uppercase mb-1">Travel Date</label>
                        <input type="date" id="inquiry-date" required class="w-full bg-roamMarble/30 border border-roamRoyal/10 rounded-xl px-4 py-3 text-xs text-roamDark focus:outline-none focus:border-roamRoyal transition-all">
                    </div>
                    <div>
                        <label class="block text-[10px] font-bold text-gray-500 tracking-wider uppercase mb-1">Guests Count</label>
                        <input type="number" id="inquiry-guests" min="1" max="50" value="2" required class="w-full bg-roamMarble/30 border border-roamRoyal/10 rounded-xl px-4 py-3 text-xs text-roamDark focus:outline-none focus:border-roamRoyal transition-all">
                    </div>
                </div>
                <div>
                    <label class="block text-[10px] font-bold text-gray-500 tracking-wider uppercase mb-1">Special Requirements</label>
                    <textarea id="inquiry-notes" rows="3" class="w-full bg-roamMarble/30 border border-roamRoyal/10 rounded-xl px-4 py-3 text-xs text-roamDark focus:outline-none focus:border-roamRoyal transition-all" placeholder="Specify heritage hotel preference, dietary requirements, safari options, etc."></textarea>
                </div>

                <button type="submit" class="w-full bg-roamRoyal hover:bg-roamDark text-white rounded-full py-4 text-xs font-bold tracking-wider uppercase shadow-lg transition-all duration-300 mt-4">
                    Send My Inquiry
                </button>
            </form>
        </div>
    </div>

    <!-- Mobile Menu Overlay -->
    <div id="mobile-menu" class="fixed inset-0 bg-roamDark/95 z-[100] flex flex-col justify-center items-center gap-8 text-white text-lg tracking-[0.2em] font-medium transition-all duration-300 opacity-0 pointer-events-none">
        <button id="mobile-menu-close" class="absolute top-6 right-6 p-2 hover:opacity-75 transition-opacity" aria-label="Close menu">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M6 18L18 6M6 6l12 12"></path>
            </svg>
        </button>
        <a href="#contact" class="mobile-nav-link hover:text-roamGold transition-colors">PLAN YOUR TRIP</a>
        <a href="about.php" class="mobile-nav-link hover:text-roamGold transition-colors">ABOUT US</a>
        <a href="login.php" class="mobile-nav-link border border-white/40 rounded-full px-6 py-3 hover:bg-white hover:text-roamDark transition-all duration-300">MEMBER LOGIN</a>
    </div>

    <!-- Footer -->
    <footer class="bg-roamDark text-white py-16 px-6 md:px-12 relative z-30">
        <div class="max-w-7xl mx-auto flex flex-col md:flex-row justify-between items-center gap-8 border-b border-white/10 pb-12">
            <div class="flex flex-col items-center md:items-start">
                <span class="font-cinzel text-2xl font-bold tracking-[0.2em]">IMUGAA TOURS</span>
                <span class="text-[9px] tracking-[0.3em] opacity-50 uppercase -mt-1 text-roamGold">India</span>
            </div>
            
            <div class="flex flex-wrap justify-center gap-8 text-[10px] tracking-[0.2em] font-medium">
                <a href="index.php?switch=1" class="hover:text-roamGold transition-colors">SWITCH DESTINATION</a>
                <a href="#" class="hover:text-roamGold transition-colors">PRIVACY POLICY</a>
                <a href="#" class="hover:text-roamGold transition-colors">TERMS OF SERVICE</a>
                <a href="#" class="hover:text-roamGold transition-colors">CONTACT US</a>
            </div>
        </div>
        <div class="max-w-7xl mx-auto pt-8 flex flex-col md:flex-row justify-between items-center gap-4 text-center md:text-left">
            <p class="text-[10px] text-white/40 tracking-[0.1em]">
                © <?php echo date("Y"); ?> Imugaa Tours India. Powered by XAMPP. All images from Unsplash.
            </p>
        </div>
    </footer>

    <!-- Back to Top Button -->
    <button id="btn-back-to-top" class="fixed bottom-6 right-6 z-50 w-12 h-12 rounded-full border border-roamRoyal/30 bg-roamMarble/90 text-roamRoyal flex items-center justify-center shadow-lg hover:bg-roamRoyal hover:text-white transition-all opacity-0 pointer-events-none translate-y-4 duration-300" aria-label="Scroll to top">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 10l7-7m0 0l7 7m-7-7v18"></path></svg>
    </button>

    <!-- JS Scroll Animation Controller -->
    <script>
        const scrollTrack = document.getElementById('hero-scroll-track');
        const videoContainer = document.getElementById('video-zoom-container');
        const videoOverlay = document.getElementById('video-overlay');
        const wavyBg = document.getElementById('wavy-bg');
        const bgTextElements = document.querySelectorAll('.bg-text-el');
        const scrollIndicator = document.getElementById('scroll-indicator');
        const mainHeader = document.getElementById('main-header');
        const navBtnLogin = document.getElementById('nav-btn-login');
        const btnBackToTop = document.getElementById('btn-back-to-top');

        function handleScroll() {
            if (!scrollTrack || !videoContainer) return;

            const isMobile = window.innerWidth <= 768;
            const rect = scrollTrack.getBoundingClientRect();

            // Early return for mobile: let CSS handle full screen video and visible overlay
            if (isMobile) {
                videoContainer.style.width = '';
                videoContainer.style.height = '';
                videoContainer.style.borderRadius = '';
                videoContainer.style.maxWidth = '';
                videoOverlay.style.opacity = '';
                bgTextElements.forEach(el => el.style.opacity = '');
                wavyBg.style.opacity = '';
                scrollIndicator.style.opacity = '';
                mainHeader.classList.remove('text-roamRoyal');
                mainHeader.classList.add('text-white');
                if (navBtnLogin) {
                    navBtnLogin.classList.remove('border-roamRoyal/40', 'hover:bg-roamRoyal', 'hover:text-white');
                    navBtnLogin.classList.add('border-white/30', 'hover:bg-white', 'hover:text-roamDark');
                }

                // Keep back to top button working on mobile
                if (rect.bottom < window.innerHeight / 2) {
                    btnBackToTop.classList.remove('opacity-0', 'pointer-events-none', 'translate-y-4');
                    btnBackToTop.classList.add('opacity-100', 'pointer-events-auto', 'translate-y-0');
                } else {
                    btnBackToTop.classList.remove('opacity-100', 'pointer-events-auto', 'translate-y-0');
                    btnBackToTop.classList.add('opacity-0', 'pointer-events-none', 'translate-y-4');
                }
                return;
            }
            
            const scrollDistance = window.innerHeight;
            const progress = -rect.top / scrollDistance;
            const clampedProgress = Math.max(0, Math.min(1, progress));

            const initialWidth = 75;
            const initialHeight = 38;
            const initialRadius = 24;

            const currentWidth = initialWidth + (100 - initialWidth) * clampedProgress;
            const currentHeight = initialHeight + (100 - initialHeight) * clampedProgress;
            const currentRadius = initialRadius * (1 - clampedProgress);

            videoContainer.style.width = `${currentWidth}vw`;
            videoContainer.style.height = `${currentHeight}vh`;
            videoContainer.style.borderRadius = `${currentRadius}px`;

            if (clampedProgress > 0) {
                videoContainer.style.maxWidth = 'none';
            } else {
                videoContainer.style.maxWidth = '1100px';
            }

            const bgOpacity = Math.max(0, 1 - (clampedProgress * 1.5));
            bgTextElements.forEach(el => el.style.opacity = bgOpacity);
            wavyBg.style.opacity = bgOpacity * 0.45;

            scrollIndicator.style.opacity = Math.max(0, 1 - (clampedProgress * 4));

            let overlayOpacity = 0;
            if (clampedProgress > 0.6) {
                overlayOpacity = (clampedProgress - 0.6) / 0.4;
            }
            videoOverlay.style.opacity = overlayOpacity;

            if (clampedProgress >= 0.9) {
                videoOverlay.classList.add('active');
            } else {
                videoOverlay.classList.remove('active');
            }

            if (clampedProgress > 0.65) {
                mainHeader.classList.remove('text-roamRoyal');
                mainHeader.classList.add('text-white');
                if (navBtnLogin) {
                    navBtnLogin.classList.remove('border-roamRoyal/40', 'hover:bg-roamRoyal', 'hover:text-white');
                    navBtnLogin.classList.add('border-white/30', 'hover:bg-white', 'hover:text-roamDark');
                }
            } else {
                mainHeader.classList.remove('text-white');
                mainHeader.classList.add('text-roamRoyal');
                if (navBtnLogin) {
                    navBtnLogin.classList.remove('border-white/30', 'hover:bg-white', 'hover:text-roamDark');
                    navBtnLogin.classList.add('border-roamRoyal/40', 'hover:bg-roamRoyal', 'hover:text-white');
                }
            }

            const trackBottom = rect.bottom;
            if (trackBottom < window.innerHeight / 2) {
                btnBackToTop.classList.remove('opacity-0', 'pointer-events-none', 'translate-y-4');
                btnBackToTop.classList.add('opacity-100', 'pointer-events-auto', 'translate-y-0');
            } else {
                btnBackToTop.classList.remove('opacity-100', 'pointer-events-auto', 'translate-y-0');
                btnBackToTop.classList.add('opacity-0', 'pointer-events-none', 'translate-y-4');
            }
        }

        let isScrolling = false;
        window.addEventListener('scroll', () => {
            if (!isScrolling) {
                window.requestAnimationFrame(() => {
                    handleScroll();
                    isScrolling = false;
                });
                isScrolling = true;
            }
        });

        window.addEventListener('load', handleScroll);
        window.addEventListener('resize', handleScroll);

        btnBackToTop.addEventListener('click', () => {
            window.scrollTo({
                top: 0,
                behavior: 'smooth'
            });
        });

        // Contact Form Handler
        const contactForm = document.getElementById('contact-form');
        if (contactForm) {
            contactForm.addEventListener('submit', (e) => {
                e.preventDefault();
                const formCard = contactForm.parentElement;
                formCard.innerHTML = `
                    <div class="flex flex-col items-center justify-center py-16 text-center animate-[fadeIn_0.5s_ease-out]">
                        <div class="w-16 h-16 rounded-full bg-emerald-50 border border-emerald-200 flex items-center justify-center text-emerald-500 mb-6">
                            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                        </div>
                        <h3 class="font-cinzel text-xl font-bold text-roamDark tracking-wider mb-2">INQUIRY RECEIVED</h3>
                        <p class="text-xs text-gray-500 font-light max-w-sm leading-relaxed mb-8">
                            Thank you for contacting Imugaa Tours. One of our travel designers will reach out to you within 24 hours to begin crafting your customized escape.
                        </p>
                        <button onclick="window.location.reload()" class="bg-roamRoyal text-white rounded-full px-6 py-2.5 text-xs font-semibold tracking-wider uppercase shadow-md hover:bg-roamDark transition-all duration-300">
                            Send Another Message
                        </button>
                    </div>
                `;
            });
        }

        // Country dropdown toggle for mobile/click interaction
        const countryDropdownBtn = document.querySelector('.country-dropdown button');
        const countryDropdown = document.querySelector('.country-dropdown');
        if (countryDropdownBtn && countryDropdown) {
            countryDropdownBtn.addEventListener('click', (e) => {
                e.stopPropagation();
                countryDropdown.classList.toggle('active');
            });
            document.addEventListener('click', () => {
                countryDropdown.classList.remove('active');
            });
        }

        // Mobile Menu Toggle
        const hamburgerBtn = document.getElementById('hamburger-btn');
        const mobileMenu = document.getElementById('mobile-menu');
        const mobileMenuClose = document.getElementById('mobile-menu-close');
        const mobileNavLinks = document.querySelectorAll('.mobile-nav-link');

        if (hamburgerBtn && mobileMenu && mobileMenuClose) {
            hamburgerBtn.addEventListener('click', () => {
                mobileMenu.classList.remove('opacity-0', 'pointer-events-none');
                mobileMenu.classList.add('opacity-100', 'pointer-events-auto');
            });
            
            const closeMenu = () => {
                mobileMenu.classList.remove('opacity-100', 'pointer-events-auto');
                mobileMenu.classList.add('opacity-0', 'pointer-events-none');
            };
            
            mobileMenuClose.addEventListener('click', closeMenu);
            mobileNavLinks.forEach(link => {
                link.addEventListener('click', closeMenu);
            });
        }

        // Modal Utility Functions
        function openModal(id) {
            const modal = document.getElementById(id);
            if (modal) {
                modal.classList.remove('hidden');
                modal.classList.add('flex');
                document.body.style.overflow = 'hidden';
            }
        }

        function closeModal(id) {
            const modal = document.getElementById(id);
            if (modal) {
                modal.classList.remove('flex');
                modal.classList.add('hidden');
                document.body.style.overflow = '';
            }
        }

        function triggerInquiryModal(title, duration, price) {
            document.getElementById('inquiry-package-title').innerText = title.toUpperCase();
            document.getElementById('inquiry-package-details').innerText = "Duration: " + duration + " | Price: $" + price + " USD per person";
            openModal('inquiry-modal');
        }

        function submitInquiryForm(event) {
            event.preventDefault();
            const name = document.getElementById('inquiry-name').value;
            const email = document.getElementById('inquiry-email').value;
            const date = document.getElementById('inquiry-date').value;
            const guests = document.getElementById('inquiry-guests').value;
            const notes = document.getElementById('inquiry-notes').value;

            alert("Thank you " + name + "!\n\nYour inquiry for '" + document.getElementById('inquiry-package-title').innerText + "' on " + date + " for " + guests + " guests has been successfully sent to our travel designers.\n\nWe will contact you at " + email + " within 24 hours.");
            closeModal('inquiry-modal');
            event.target.reset();
        }

        // Region groups mapping
        const regionGroups = {
            'all':       ['kerala', 'tamil-nadu', 'karnataka', 'goa', 'rajasthan', 'himalayas'],
            'kerala':    ['kerala'],
            'south':     ['tamil-nadu', 'karnataka', 'goa'],
            'north':     ['rajasthan'],
            'himalayas': ['himalayas'],
        };

        // Banners associated with quick filters
        const groupBanners = {
            'kerala':    'banner-kerala',
            'south':     'banner-tamil-nadu', // Tamil Nadu is a good representative for South India banner
            'north':     'banner-rajasthan',
            'himalayas': 'banner-himalayas'
        };

        function filterRegionQuick(group) {
            // Update pill active state
            const buttons = document.querySelectorAll('.category-filter-btn');
            buttons.forEach(btn => {
                btn.classList.remove('bg-roamRoyal', 'text-white', 'shadow-md', 'border-roamRoyal');
                btn.classList.add('bg-white', 'text-roamRoyal');
            });
            const activeBtn = document.getElementById('filter-' + group);
            if (activeBtn) {
                activeBtn.classList.remove('bg-white', 'text-roamRoyal');
                activeBtn.classList.add('bg-roamRoyal', 'text-white', 'shadow-md');
            }

            // Show/hide region info banners
            document.querySelectorAll('.region-info-banner').forEach(b => b.classList.add('hidden'));
            const bannerId = groupBanners[group];
            if (bannerId) {
                const banner = document.getElementById(bannerId);
                if (banner) banner.classList.remove('hidden');
            }

            // Show/hide cards
            const allowed = regionGroups[group] || regionGroups['all'];
            const cards = document.querySelectorAll('.package-card');
            cards.forEach(card => {
                const cardRegion = card.getAttribute('data-region') || '';
                card.style.display = allowed.includes(cardRegion) ? 'flex' : 'none';
            });

            const searchInput = document.getElementById('package-search');
            if (searchInput) searchInput.value = '';
        }

        // Legacy alias
        function filterCategory(category) { filterRegionQuick(category); }

        // Search Packages
        function searchPackages() {
            const searchInput = document.getElementById('package-search');
            if (!searchInput) return;
            const query = searchInput.value.toLowerCase().trim();
            const cards = document.querySelectorAll('.package-card');

            // Reset active pill to "All Tours" when searching
            const buttons = document.querySelectorAll('.category-filter-btn');
            buttons.forEach(btn => {
                btn.classList.remove('bg-roamRoyal', 'text-white', 'shadow-md');
                btn.classList.add('bg-white', 'text-roamRoyal');
            });
            const filterAll = document.getElementById('filter-all');
            if (filterAll) {
                filterAll.classList.remove('bg-white', 'text-roamRoyal');
                filterAll.classList.add('bg-roamRoyal', 'text-white', 'shadow-md');
            }

            // Hide all region banners when searching
            document.querySelectorAll('.region-info-banner').forEach(b => b.classList.add('hidden'));

            cards.forEach(card => {
                const title      = card.getAttribute('data-title')      || '';
                const highlights = card.getAttribute('data-highlights') || '';
                const resort     = card.getAttribute('data-resort')     || '';
                const region     = card.getAttribute('data-region')     || '';
                const match = !query ||
                    title.includes(query) ||
                    highlights.includes(query) ||
                    resort.includes(query) ||
                    region.includes(query);
                card.style.display = match ? 'flex' : 'none';
            });
        }
    </script>
</body>
</html>
