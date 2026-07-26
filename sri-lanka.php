<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Imugaa Tours Sri Lanka - Curated Experiences</title>
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        roamWarm: '#f6f1ea',
                        roamBronze: '#4a3d2c',
                        roamGold: '#bfa37a',
                        roamDark: '#1a140e',
                    }
                }
            }
        }
    </script>
    <!-- Custom Style Sheet -->
    <link rel="stylesheet" href="style.css">
    <!-- Swiper CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
</head>
<body class="bg-roamWarm text-roamBronze">

    <!-- Scroll Track for Hero Zoom Animation -->
    <div class="scroll-track" id="hero-scroll-track">
        
        <!-- Sticky Hero Container -->
        <div class="sticky-hero bg-roamWarm">
            
            <!-- Background Wavy Lines Pattern -->
            <svg id="wavy-bg" class="bg-pattern" viewBox="0 0 1440 800" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M-100,150 Q300,50 700,200 T1500,100" stroke="#4a3d2c" stroke-width="1.5" stroke-dasharray="6 6" opacity="0.25"/>
                <path d="M-100,180 Q350,120 800,100 T1500,220" stroke="#bfa37a" stroke-width="1.2" opacity="0.2"/>
                <path d="M100,700 Q500,600 900,750 T1600,600" stroke="#4a3d2c" stroke-width="1" opacity="0.15"/>
                <path d="M-200,400 Q400,200 720,400 T1640,400" stroke="#bfa37a" stroke-width="1" opacity="0.2"/>
                <path d="M-200,450 Q380,480 720,400 T1640,350" stroke="#4a3d2c" stroke-width="0.8" opacity="0.25"/>
                <path d="M200,-100 C400,300 1000,500 1200,900" stroke="#4a3d2c" stroke-width="1" opacity="0.15"/>
            </svg>

            <!-- Navigation Header -->
            <header id="main-header" class="absolute top-0 left-0 w-full p-6 md:p-8 flex justify-between items-center z-50 text-roamBronze transition-colors duration-500">
                <a href="index.php" class="group">
                    <span class="font-cinzel text-lg sm:text-xl md:text-2xl font-bold tracking-[0.2em] transition-all">IMUGAA TOURS</span>
                </a>
                
                <div class="flex items-center gap-4 md:gap-8">
                    <!-- Country Selector Dropdown -->
                    <div class="country-dropdown">
                        <button class="inline-flex items-center gap-1 text-[10px] md:text-xs font-semibold tracking-[0.15em] uppercase border border-current/30 rounded-full px-3 py-1.5 hover:bg-current/10 transition-all">
                            <span>Sri Lanka</span>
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
                        <a href="sri-lanka-hotels.php" class="nav-link">HOTELS</a>
                        <a href="sri-lanka-packages.php" class="nav-link">TOUR PACKAGES</a>
                        <a href="#contact" class="nav-link">PLAN YOUR TRIP</a>
                        <a href="about.php" class="nav-link">ABOUT US</a>
                        <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'member'): ?>
                            <div class="flex items-center gap-2 border border-roamBronze/20 rounded-full px-3 py-1 bg-roamBronze/5">
                                <div class="w-6 h-6 rounded-full bg-roamBronze text-white flex items-center justify-center font-bold text-xs select-none">
                                    <?php echo strtoupper(substr($_SESSION['username'], 0, 1)); ?>
                                </div>
                                <span class="text-[10px] font-semibold text-roamBronze"><?php echo htmlspecialchars($_SESSION['username']); ?></span>
                                <a href="logout.php" class="text-[9px] text-roamBronze font-bold uppercase tracking-wider ml-1 hover:underline">Logout</a>
                            </div>
                        <?php elseif (isset($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>
                            <a href="dashboard.php" class="border border-roamBronze text-roamBronze rounded-full px-4 py-2 hover:bg-roamBronze hover:text-white transition-all duration-300">DASHBOARD</a>
                        <?php else: ?>
                            <a href="login.php" id="nav-btn-login" class="border border-roamBronze/40 rounded-full px-4 py-2 hover:bg-roamBronze hover:text-white transition-all duration-300">MEMBER LOGIN</a>
                        <?php endif; ?>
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
                
                <h1 class="font-cinzel text-roamBronze flex flex-col items-center w-full">
                    <span class="text-6xl sm:text-8xl md:text-[11vw] font-bold tracking-[0.15em] bg-text-el transition-opacity duration-300 leading-none">IMUGAA</span>
                    <div class="h-[38vh] min-height-[280px] md:h-[35vh]"></div>
                    <span class="text-6xl sm:text-8xl md:text-[11vw] font-bold tracking-[0.15em] bg-text-el transition-opacity duration-300 leading-none">SRI LANKA</span>
                </h1>
                
                <div class="text-center bg-text-el transition-opacity duration-300">
                    <span class="text-[10px] md:text-xs tracking-[0.4em] text-roamGold font-medium uppercase">Est. 2021</span>
                </div>
            </div>

            <!-- Expanding Video Container -->
            <div id="video-zoom-container" class="video-zoom-container">
                <video autoplay loop muted playsinline id="hero-video" src="https://res.cloudinary.com/dnfbik3if/video/upload/v1782235505/srilanka_land_jarb0a.mp4">
                    Your browser does not support the video tag.
                </video>
                
                <!-- Video Overlay Content (Fades in on scroll) -->
                <div id="video-overlay" class="video-overlay-content opacity-0">
                    <div class="text-center max-w-2xl px-4">
                        <span class="font-signature text-white text-3xl sm:text-5xl md:text-7xl block mb-6 drop-shadow-md">
                            #SriLankaAwaits
                        </span>
                        <p class="text-[10px] md:text-xs tracking-[0.3em] text-white/90 uppercase mb-8 font-light leading-relaxed">
                            Meaningful journeys, lasting memories.
                        </p>
                        <a href="#packages-section" class="inline-block text-[10px] md:text-xs tracking-[0.2em] font-semibold text-white uppercase border border-white rounded-full px-8 py-3.5 hover:bg-white hover:text-roamDark transition-all duration-300 shadow-lg">
                            Explore Your Sri Lanka Escape
                        </a>
                    </div>
                </div>
            </div>

            <!-- Scroll Indicator -->
            <div id="scroll-indicator" class="scroll-down-indicator">
                <span class="mb-2 text-[9px] text-roamBronze">Scroll</span>
                <svg class="w-4 h-4 text-roamBronze" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7-7-7m14-6l-7 7-7-7"></path></svg>
            </div>

        </div>
    </div>

    <!-- Packages Section -->
    <section id="packages-section" class="relative z-30 bg-roamWarm py-24 px-6 md:px-12 max-w-7xl mx-auto">
        <div class="text-center mb-12">
            <span class="text-roamGold font-semibold text-xs tracking-[0.3em] uppercase block mb-3">EXCLUSIVE ACTIVE ESCAPES</span>
            <h2 class="font-cinzel text-3xl md:text-5xl font-bold text-roamBronze tracking-wide">
                CURATED TOURS & PACKAGES
            </h2>
            <div class="w-12 h-[1px] bg-roamBronze mx-auto mt-6"></div>
        </div>

        <!-- Filter Controls & Search Box -->
        <div class="bg-white rounded-3xl p-6 md:p-8 shadow-sm border border-roamBronze/10 mb-12">
            <div class="flex flex-col md:flex-row justify-between items-center gap-6">
                <!-- Filter Pills -->
                <div class="flex flex-wrap gap-2.5 justify-center md:justify-start w-full md:w-auto">
                    <button onclick="filterCategory('all')" id="filter-all" class="category-filter-btn bg-roamBronze text-white shadow-md border border-roamBronze/10 rounded-full px-5 py-2 text-xs font-bold uppercase tracking-wider transition-all duration-300">
                        All Tours
                    </button>
                    <button onclick="filterCategory('cycling')" id="filter-cycling" class="category-filter-btn bg-white text-roamBronze border border-roamBronze/10 rounded-full px-5 py-2 text-xs font-bold uppercase tracking-wider transition-all duration-300 hover:border-roamBronze hover:bg-roamWarm/55">
                        Cycling
                    </button>
                    <button onclick="filterCategory('hiking')" id="filter-hiking" class="category-filter-btn bg-white text-roamBronze border border-roamBronze/10 rounded-full px-5 py-2 text-xs font-bold uppercase tracking-wider transition-all duration-300 hover:border-roamBronze hover:bg-roamWarm/55">
                        Hiking
                    </button>
                    <button onclick="filterCategory('kayaking')" id="filter-kayaking" class="category-filter-btn bg-white text-roamBronze border border-roamBronze/10 rounded-full px-5 py-2 text-xs font-bold uppercase tracking-wider transition-all duration-300 hover:border-roamBronze hover:bg-roamWarm/55">
                        Kayaking
                    </button>
                    <button onclick="filterCategory('adventure')" id="filter-adventure" class="category-filter-btn bg-white text-roamBronze border border-roamBronze/10 rounded-full px-5 py-2 text-xs font-bold uppercase tracking-wider transition-all duration-300 hover:border-roamBronze hover:bg-roamWarm/55">
                        Adventure
                    </button>
                </div>

                <!-- Search Input -->
                <div class="relative w-full md:w-80">
                    <input type="text" id="package-search" onkeyup="searchPackages()" placeholder="Search packages, highlights..." class="w-full bg-roamWarm/50 border border-roamBronze/10 rounded-full px-6 py-3 pl-12 text-xs text-roamBronze font-medium focus:outline-none focus:border-roamBronze focus:bg-white transition-all shadow-inner">
                    <span class="absolute left-5 top-3.5 text-roamBronze/50">
                        <!-- Search Icon -->
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                    </span>
                </div>
            </div>
        </div>

        <!-- Packages Grid -->
        <div id="packages-container" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            <?php
            require_once 'config.php';
            $sriLankaPackages = [];
            try {
                $stmt = $pdo->prepare("SELECT * FROM `packages` WHERE `destination` = ? ORDER BY `id` DESC");
                $stmt->execute(['sri-lanka']);
                $dbPkgs = $stmt->fetchAll();
                foreach ($dbPkgs as $p) {
                    $highlightsArray = array_filter(array_map('trim', explode(',', $p['highlights'])));
                    $sriLankaPackages[] = [
                        'id' => $p['id'],
                        'pkg_id' => $p['pkg_id'],
                        'title' => $p['title'],
                        'resort' => $p['resort'],
                        'duration' => $p['duration'],
                        'price' => $p['price'],
                        'member_price' => $p['member_price'],
                        'category' => $p['category'],
                        'image' => $p['image'],
                        'highlights' => $highlightsArray
                    ];
                }
            } catch (PDOException $e) {
                // ignore
            }
            $role = $_SESSION['role'] ?? 'guest';

            if (empty($sriLankaPackages)):
            ?>
                <div class="col-span-full text-center text-gray-500 py-16">
                    No packages available at this moment.
                </div>
            <?php else: ?>
                <?php foreach ($sriLankaPackages as $pkg): ?>
                    <div class="package-card bg-white rounded-3xl overflow-hidden shadow-sm hover:shadow-xl transition-all duration-500 flex flex-col justify-between group border border-roamBronze/5" 
                         data-category="<?php echo htmlspecialchars($pkg['category'] ?? 'adventure'); ?>" 
                         data-title="<?php echo htmlspecialchars(strtolower($pkg['title'])); ?>" 
                         data-highlights="<?php echo htmlspecialchars(strtolower(implode(' ', $pkg['highlights']))); ?>"
                         data-resort="<?php echo htmlspecialchars(strtolower($pkg['resort'])); ?>">
                        
                        <div class="h-64 overflow-hidden relative">
                            <img src="<?php echo htmlspecialchars($pkg['image']); ?>" alt="<?php echo htmlspecialchars($pkg['title']); ?>" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700 ease-out">
                            <div class="absolute inset-0 bg-gradient-to-t from-roamDark/60 via-transparent to-transparent"></div>
                            
                            <!-- Price Badge -->
                            <span class="absolute top-4 left-4 bg-roamBronze text-white text-[10px] font-bold tracking-[0.15em] uppercase rounded-full px-4 py-1.5 shadow-md">
                                <?php if ($role === 'member'): ?>
                                    <span class="line-through text-white/60 mr-1">$<?php echo number_format($pkg['price']); ?></span>
                                    <span class="text-roamGold font-black">$<?php echo number_format($pkg['member_price']); ?> USD</span>
                                <?php else: ?>
                                    $<?php echo number_format($pkg['price']); ?> USD
                                <?php endif; ?>
                            </span>
                            
                            <!-- Category Badge -->
                            <span class="absolute top-4 right-4 bg-roamGold text-roamDark text-[9px] font-bold tracking-[0.2em] uppercase rounded-full px-3 py-1 shadow-sm">
                                <?php echo htmlspecialchars($pkg['category'] ?? 'adventure'); ?>
                            </span>

                            <!-- Duration Badge -->
                            <span class="absolute bottom-4 right-4 text-white text-[10px] font-medium tracking-wide bg-black/40 backdrop-blur-sm rounded-full px-3 py-1">
                                📅 <?php echo htmlspecialchars($pkg['duration']); ?>
                            </span>
                        </div>
                        
                        <div class="p-6 md:p-8 flex-1 flex flex-col justify-between">
                            <div>
                                <span class="text-roamGold text-[10px] font-bold tracking-[0.15em] uppercase block mb-1">
                                    <?php echo htmlspecialchars($pkg['resort']); ?>
                                </span>
                                <h3 class="font-cinzel text-lg font-bold text-roamBronze tracking-wide mb-4 group-hover:text-roamGold transition-colors">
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
                                <button onclick="triggerInquiryModal('<?php echo addslashes($pkg['title']); ?>', '<?php echo htmlspecialchars($pkg['duration']); ?>', '<?php echo number_format($role === 'member' ? $pkg['member_price'] : $pkg['price']); ?>')" class="w-full bg-roamBronze hover:bg-roamDark text-white rounded-full py-3.5 text-xs font-semibold tracking-wider uppercase transition-all duration-300 text-center shadow-md">
                                    Book / Inquire Now
                                </button>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>

        <!-- View More Packages Button -->
        <div class="mt-12 text-center">
            <a href="sri-lanka-packages.php" class="inline-flex items-center gap-3 bg-roamBronze hover:bg-roamDark text-white font-semibold text-xs tracking-[0.2em] uppercase rounded-full px-8 py-4 transition-all duration-300 shadow-lg hover:shadow-xl transform hover:-translate-y-0.5">
                <span>View All Tour Packages</span>
                <svg class="w-4 h-4 text-roamGold" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
            </a>
        </div>
    </section>

    <!-- Best Hotels in Sri Lanka Section -->
    <section id="hotels-section" class="relative z-30 bg-white py-24 px-6 md:px-12">
        <div class="max-w-7xl mx-auto">
            <?php
            $hotelsList = file_exists('hotels.php') ? include('hotels.php') : [];
            $districtsMap = [];
            if (!empty($hotelsList)) {
                foreach ($hotelsList as $h) {
                    if (isset($h['district']) && isset($h['district_name']) && !isset($districtsMap[$h['district']])) {
                        $districtsMap[$h['district']] = $h['district_name'];
                    }
                }
            }
            ?>
            <div class="text-center mb-10">
                <span class="text-roamGold font-semibold text-xs tracking-[0.3em] uppercase block mb-3">ACCOMMODATION & LUXURY RETREATS</span>
                <h2 class="font-cinzel text-3xl md:text-5xl font-bold text-roamBronze tracking-wide">
                    BEST HOTELS IN SRI LANKA
                </h2>
                <div class="w-12 h-[1px] bg-roamBronze mx-auto mt-6"></div>
            </div>

            <!-- Mobile District Dropdown Filter -->
            <div class="block md:hidden mb-8 max-w-xs mx-auto px-4">
                <label for="mobile-district-select" class="block text-[10px] font-bold tracking-[0.2em] uppercase text-roamBronze/70 mb-2 text-center">Filter By District:</label>
                <div class="relative">
                    <select id="mobile-district-select" onchange="filterHotels(this.value)" class="w-full bg-roamWarm border border-roamBronze/20 text-roamBronze text-xs font-bold uppercase tracking-wider rounded-full py-3 pl-6 pr-10 focus:outline-none focus:border-roamBronze shadow-sm appearance-none text-left cursor-pointer">
                        <option value="all">ALL DISTRICTS (25)</option>
                        <?php foreach ($districtsMap as $distSlug => $distName): ?>
                            <option value="<?php echo htmlspecialchars($distSlug); ?>" class="text-left font-semibold">
                                <?php echo htmlspecialchars($distName); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-4 text-roamBronze">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                    </div>
                </div>
            </div>

            <!-- Desktop District Filter Pills -->
            <div class="hidden md:flex flex-wrap gap-2.5 justify-center mb-12 max-w-6xl mx-auto px-2">
                <button onclick="filterHotels('all')" id="hotel-filter-all" class="hotel-filter-btn bg-roamBronze text-white shadow-md border border-roamBronze/10 rounded-full px-5 py-2 text-xs font-bold uppercase tracking-wider transition-all duration-300">
                    All Districts
                </button>
                <?php foreach ($districtsMap as $distSlug => $distName): ?>
                    <button onclick="filterHotels('<?php echo htmlspecialchars($distSlug); ?>')" id="hotel-filter-<?php echo htmlspecialchars($distSlug); ?>" class="hotel-filter-btn bg-roamWarm text-roamBronze border border-roamBronze/10 rounded-full px-5 py-2 text-xs font-bold uppercase tracking-wider transition-all duration-300 hover:border-roamBronze hover:bg-white">
                        <?php echo htmlspecialchars($distName); ?>
                    </button>
                <?php endforeach; ?>
            </div>

            <!-- External Navigation Bar (Placed Above Cards) -->
            <div class="flex items-center justify-end gap-3 mb-6 px-2 max-w-7xl mx-auto">
                <button id="hotel-prev-btn" aria-label="Previous Slide" class="w-10 h-10 md:w-11 md:h-11 rounded-full bg-white border border-roamBronze/20 text-roamBronze flex items-center justify-center shadow-md hover:bg-roamBronze hover:text-white transition-all cursor-pointer">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
                </button>
                <button id="hotel-next-btn" aria-label="Next Slide" class="w-10 h-10 md:w-11 md:h-11 rounded-full bg-white border border-roamBronze/20 text-roamBronze flex items-center justify-center shadow-md hover:bg-roamBronze hover:text-white transition-all cursor-pointer">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                </button>
            </div>

            <!-- Swiper Slider Container -->
            <div class="swiper hotel-swiper relative px-2">
                <div class="swiper-wrapper">
                    <?php
                    if (!empty($hotelsList)):
                        foreach ($hotelsList as $hotel):
                    ?>
                        <div class="swiper-slide h-auto hotel-slide" data-district="<?php echo htmlspecialchars($hotel['district']); ?>">
                            <div class="bg-roamWarm/40 rounded-3xl overflow-hidden shadow-sm hover:shadow-xl transition-all duration-500 flex flex-col justify-between h-full group border border-roamBronze/10">
                                <div>
                                    <div class="h-48 sm:h-56 md:h-64 overflow-hidden relative">
                                        <img src="<?php echo htmlspecialchars($hotel['image']); ?>" alt="<?php echo htmlspecialchars($hotel['name']); ?>" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700 ease-out">
                                        <div class="absolute inset-0 bg-gradient-to-t from-roamDark/60 via-transparent to-transparent"></div>
                                        
                                        <!-- District Badge -->
                                        <span class="absolute top-3 left-3 md:top-4 md:left-4 bg-roamBronze text-white text-[10px] font-bold tracking-[0.15em] uppercase rounded-full px-3 py-1 md:px-3.5 md:py-1.5 shadow-md">
                                            <?php echo htmlspecialchars($hotel['district_name']); ?>
                                        </span>
                                    </div>
                                    
                                    <div class="p-5 md:p-8 pb-3">
                                        <span class="text-roamGold text-[10px] font-bold tracking-[0.15em] uppercase block mb-1">
                                            <?php echo htmlspecialchars($hotel['location']); ?>
                                        </span>
                                        <h3 class="font-cinzel text-lg md:text-xl font-bold text-roamBronze tracking-wide mb-2 md:mb-3 group-hover:text-roamGold transition-colors">
                                            <?php echo htmlspecialchars($hotel['name']); ?>
                                        </h3>
                                        
                                        <p class="text-xs md:text-sm text-gray-600 font-light leading-relaxed mb-4">
                                            <?php echo htmlspecialchars($hotel['description']); ?>
                                        </p>
                                        
                                        <!-- Available Activities -->
                                        <div class="mb-2">
                                            <span class="text-[10px] font-bold tracking-wider text-roamBronze/70 uppercase block mb-1.5">Available Activities:</span>
                                            <div class="flex flex-wrap gap-1.5">
                                                <?php foreach ($hotel['activities'] as $act): ?>
                                                    <span class="bg-white/80 border border-roamBronze/15 text-roamBronze text-[10px] font-medium px-2.5 py-0.5 md:py-1 rounded-full shadow-2xs">
                                                        ✨ <?php echo htmlspecialchars($act); ?>
                                                    </span>
                                                <?php endforeach; ?>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="p-5 md:p-8 pt-0 mt-auto">
                                    <button onclick="triggerHotelInquiryModal('<?php echo addslashes($hotel['name']); ?>', '<?php echo addslashes($hotel['district_name']); ?>', '<?php echo addslashes($hotel['location']); ?>')" class="w-full bg-roamBronze hover:bg-roamDark text-white rounded-full py-3 md:py-3.5 text-xs font-semibold tracking-wider uppercase transition-all duration-300 text-center shadow-md flex items-center justify-center gap-2">
                                        <span>Book Now</span>
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                                    </button>
                                </div>
                            </div>
                        </div>
                    <?php 
                        endforeach; 
                    endif; 
                    ?>
                </div>
            </div>

            <!-- View More Hotels Button -->
            <div class="mt-12 text-center">
                <a href="sri-lanka-hotels.php" class="inline-flex items-center gap-3 bg-roamBronze hover:bg-roamDark text-white font-semibold text-xs tracking-[0.2em] uppercase rounded-full px-8 py-4 transition-all duration-300 shadow-lg hover:shadow-xl transform hover:-translate-y-0.5">
                    <span>View All Hotels in Sri Lanka</span>
                    <svg class="w-4 h-4 text-roamGold" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                </a>
            </div>
        </div>
    </section>

    <!-- Below the Fold Section (Curated Experiences) -->
    <section id="experiences" class="relative z-30 bg-roamWarm py-24 px-6 md:px-12 max-w-7xl mx-auto">
        <div class="text-center mb-16">
            <span class="text-roamGold font-semibold text-xs tracking-[0.3em] uppercase block mb-3">EXPERIENTIAL TRAVEL</span>
            <h2 class="font-cinzel text-3xl md:text-5xl font-bold text-roamBronze tracking-wide">
                CURATED WONDERS
            </h2>
            <div class="w-12 h-[1px] bg-roamBronze mx-auto mt-6"></div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <!-- Experience 1 -->
            <div class="bg-white rounded-2xl overflow-hidden shadow-sm hover:shadow-xl transition-all duration-500 group">
                <div class="h-64 overflow-hidden relative">
                    <img src="https://images.unsplash.com/photo-1546708973-b339540b5162?q=80&w=600&auto=format&fit=crop" 
                         alt="Ancient Heritage" 
                         class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700">
                    <div class="absolute inset-0 bg-gradient-to-t from-roamDark/60 to-transparent"></div>
                    <span class="absolute bottom-4 left-6 text-white font-cinzel text-2xl font-bold">01</span>
                </div>
                <div class="p-8">
                    <h3 class="font-cinzel text-lg font-bold text-roamBronze tracking-wider mb-3">SACRED HERITAGE</h3>
                    <p class="text-xs md:text-sm text-gray-600 font-light leading-relaxed mb-6">
                        Explore archaeological ruins, rock fortresses, and sacred Buddhist temples preserved for thousands of years in the cultural triangle.
                    </p>
                    <a href="#" class="text-xs font-semibold text-roamBronze tracking-wider uppercase border-b border-roamBronze/20 pb-1 hover:border-roamBronze transition-all">
                        View Heritage →
                    </a>
                </div>
            </div>

            <!-- Experience 2 -->
            <div class="bg-white rounded-2xl overflow-hidden shadow-sm hover:shadow-xl transition-all duration-500 group">
                <div class="h-64 overflow-hidden relative">
                    <img src="https://images.unsplash.com/photo-1542856391-010fb87dcfed?q=80&w=600&auto=format&fit=crop" 
                         alt="Scenic Tea Hills" 
                         class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700">
                    <div class="absolute inset-0 bg-gradient-to-t from-roamDark/60 to-transparent"></div>
                    <span class="absolute bottom-4 left-6 text-white font-cinzel text-2xl font-bold">02</span>
                </div>
                <div class="p-8">
                    <h3 class="font-cinzel text-lg font-bold text-roamBronze tracking-wider mb-3">SCENIC TEA HILLS</h3>
                    <p class="text-xs md:text-sm text-gray-600 font-light leading-relaxed mb-6">
                        Board the iconic train to Ella, traversing misty mountains, cascading waterfalls, and sprawling emerald tea estates.
                    </p>
                    <a href="#" class="text-xs font-semibold text-roamBronze tracking-wider uppercase border-b border-roamBronze/20 pb-1 hover:border-roamBronze transition-all">
                        Explore Highlands →
                    </a>
                </div>
            </div>

            <!-- Experience 3 -->
            <div class="bg-white rounded-2xl overflow-hidden shadow-sm hover:shadow-xl transition-all duration-500 group">
                <div class="h-64 overflow-hidden relative">
                    <img src="https://images.unsplash.com/photo-1561731216-c3a4d99437d5?q=80&w=600&auto=format&fit=crop" 
                         alt="Wild Safaris" 
                         class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700">
                    <div class="absolute inset-0 bg-gradient-to-t from-roamDark/60 to-transparent"></div>
                    <span class="absolute bottom-4 left-6 text-white font-cinzel text-2xl font-bold">03</span>
                </div>
                <div class="p-8">
                    <h3 class="font-cinzel text-lg font-bold text-roamBronze tracking-wider mb-3">WILD SAFARIS</h3>
                    <p class="text-xs md:text-sm text-gray-600 font-light leading-relaxed mb-6">
                        Track leopards in Yala National Park, observe elephant gatherings in Minneriya, and explore rich biodiversity reserves.
                    </p>
                    <a href="#" class="text-xs font-semibold text-roamBronze tracking-wider uppercase border-b border-roamBronze/20 pb-1 hover:border-roamBronze transition-all">
                        View Safaris →
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Spice Travel Services Section -->
    <section id="services" class="relative z-30 py-24 px-6 md:px-12 border-t border-roamBronze/10 bg-white/40">
        <div class="max-w-7xl mx-auto">
            <div class="text-center mb-16">
                <span class="text-roamGold font-semibold text-xs tracking-[0.3em] uppercase block mb-3">GLOBAL TRAVEL PARTNER</span>
                <h2 class="font-cinzel text-3xl md:text-5xl font-bold text-roamDark tracking-wide">
                    EXCLUSIVE SERVICES
                </h2>
                <p class="text-xs md:text-sm text-gray-500 font-light mt-4 max-w-xl mx-auto leading-relaxed">
                    Powered by Spice Travel, providing end-to-end luxury travel arrangements, corporate planning, and customized global itineraries.
                </p>
                <div class="w-12 h-[1px] bg-roamBronze mx-auto mt-6"></div>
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
                    <div class="bg-white rounded-2xl overflow-hidden border border-roamBronze/10 hover:border-roamGold hover:shadow-lg transition-all duration-500 group flex flex-col">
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
    <section id="contact" class="relative z-30 py-24 px-6 md:px-12 border-t border-roamBronze/10 bg-white/30">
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
                                <div class="w-10 h-10 rounded-xl bg-roamWarm flex items-center justify-center text-roamBronze shrink-0">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.94.725l.548 2.2a1 1 0 01-.321.988l-1.305.98a10.582 10.582 0 004.872 4.872l.98-1.305a1 1 0 01.988-.321l2.2.548a1 1 0 01.725.94V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path></svg>
                                </div>
                                <div>
                                    <h4 class="font-cinzel text-[11px] font-bold text-roamDark tracking-wider uppercase mb-1">Call Us</h4>
                                    <p class="text-xs text-gray-500 font-light">+94 11 234 5678</p>
                                </div>
                            </div>
                            <!-- Detail 2 -->
                            <div class="flex items-start gap-4">
                                <div class="w-10 h-10 rounded-xl bg-roamWarm flex items-center justify-center text-roamBronze shrink-0">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                                </div>
                                <div>
                                    <h4 class="font-cinzel text-[11px] font-bold text-roamDark tracking-wider uppercase mb-1">Email Us</h4>
                                    <p class="text-xs text-gray-500 font-light">info@imugaatours.com</p>
                                </div>
                            </div>
                            <!-- Detail 3 -->
                            <div class="flex items-start gap-4">
                                <div class="w-10 h-10 rounded-xl bg-roamWarm flex items-center justify-center text-roamBronze shrink-0">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                                </div>
                                <div>
                                    <h4 class="font-cinzel text-[11px] font-bold text-roamDark tracking-wider uppercase mb-1">Our Location</h4>
                                    <p class="text-xs text-gray-500 font-light">Imugaa Tours Headquarters, Colombo, Sri Lanka</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Contact Form -->
                <div class="lg:col-span-7 bg-white rounded-3xl p-8 md:p-10 border border-roamBronze/10 shadow-sm">
                    <form id="contact-form" class="space-y-6">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <!-- Name -->
                            <div>
                                <label for="name" class="block font-cinzel text-[10px] font-bold text-roamDark tracking-wider uppercase mb-2">Your Name</label>
                                <input type="text" id="name" name="name" required class="w-full bg-roamWarm/30 border border-roamBronze/10 rounded-xl px-4 py-3 text-xs text-roamDark focus:outline-none focus:border-roamBronze focus:ring-1 focus:ring-roamBronze transition-all" placeholder="John Doe">
                            </div>
                            <!-- Email -->
                            <div>
                                <label for="email" class="block font-cinzel text-[10px] font-bold text-roamDark tracking-wider uppercase mb-2">Email Address</label>
                                <input type="email" id="email" name="email" required class="w-full bg-roamWarm/30 border border-roamBronze/10 rounded-xl px-4 py-3 text-xs text-roamDark focus:outline-none focus:border-roamBronze focus:ring-1 focus:ring-roamBronze transition-all" placeholder="john@example.com">
                            </div>
                        </div>
                        
                        <!-- Subject -->
                        <div>
                            <label for="destination" class="block font-cinzel text-[10px] font-bold text-roamDark tracking-wider uppercase mb-2">Preferred Destination</label>
                            <select id="destination" name="destination" class="w-full bg-roamWarm/30 border border-roamBronze/10 rounded-xl px-4 py-3 text-xs text-roamDark focus:outline-none focus:border-roamBronze focus:ring-1 focus:ring-roamBronze transition-all">
                                <option value="sri-lanka" selected>Sri Lanka</option>
                                <!-- <option value="maldives">Maldives</option> -->
                                <option value="india">India</option>
                            </select>
                        </div>
                        
                        <!-- Message -->
                        <div>
                            <label for="message" class="block font-cinzel text-[10px] font-bold text-roamDark tracking-wider uppercase mb-2">Message</label>
                            <textarea id="message" name="message" rows="5" required class="w-full bg-roamWarm/30 border border-roamBronze/10 rounded-xl px-4 py-3 text-xs text-roamDark focus:outline-none focus:border-roamBronze focus:ring-1 focus:ring-roamBronze transition-all" placeholder="Describe your travel dreams..."></textarea>
                        </div>
                        
                        <!-- Submit Button -->
                        <button type="submit" class="w-full md:w-auto inline-flex items-center justify-center gap-2 bg-roamBronze text-white hover:bg-roamDark rounded-full px-8 py-3.5 text-xs font-semibold tracking-wider uppercase shadow-md transition-all duration-300">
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
            
            <span class="text-roamGold font-extrabold text-[10px] tracking-[0.3em] uppercase block mb-2">Sri Lanka Expeditions</span>
            <h2 class="font-cinzel text-2xl font-bold text-roamBronze tracking-wide mb-2" id="inquiry-package-title">PLAN YOUR TRIP</h2>
            <p class="text-xs text-gray-500 mb-6 font-medium" id="inquiry-package-details"></p>
            
            <form onsubmit="submitInquiryForm(event)" class="space-y-4 text-left">
                <div>
                    <label class="block text-[10px] font-bold text-gray-500 tracking-wider uppercase mb-1">Your Full Name</label>
                    <input type="text" id="inquiry-name" required class="w-full bg-roamWarm/50 border border-roamBronze/10 rounded-xl px-4 py-3 text-xs text-roamBronze focus:outline-none focus:border-roamBronze transition-all" placeholder="Enter name">
                </div>
                <div>
                    <label class="block text-[10px] font-bold text-gray-500 tracking-wider uppercase mb-1">Your Email Address</label>
                    <input type="email" id="inquiry-email" required class="w-full bg-roamWarm/50 border border-roamBronze/10 rounded-xl px-4 py-3 text-xs text-roamBronze focus:outline-none focus:border-roamBronze transition-all" placeholder="Enter email">
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-[10px] font-bold text-gray-500 tracking-wider uppercase mb-1">Travel Date</label>
                        <input type="date" id="inquiry-date" required class="w-full bg-roamWarm/50 border border-roamBronze/10 rounded-xl px-4 py-3 text-xs text-roamBronze focus:outline-none focus:border-roamBronze transition-all">
                    </div>
                    <div>
                        <label class="block text-[10px] font-bold text-gray-500 tracking-wider uppercase mb-1">Guests Count</label>
                        <input type="number" id="inquiry-guests" min="1" max="50" value="2" required class="w-full bg-roamWarm/50 border border-roamBronze/10 rounded-xl px-4 py-3 text-xs text-roamBronze focus:outline-none focus:border-roamBronze transition-all">
                    </div>
                </div>
                <div>
                    <label class="block text-[10px] font-bold text-gray-500 tracking-wider uppercase mb-1">Special Requirements</label>
                    <textarea id="inquiry-notes" rows="3" class="w-full bg-roamWarm/50 border border-roamBronze/10 rounded-xl px-4 py-3 text-xs text-roamBronze focus:outline-none focus:border-roamBronze transition-all" placeholder="Specify food preferences, cycling experience levels, E-bike upgrades, etc."></textarea>
                </div>

                <button type="submit" class="w-full bg-roamBronze hover:bg-roamDark text-white rounded-full py-4 text-xs font-bold tracking-wider uppercase shadow-lg transition-all duration-300 mt-4">
                    Send My Inquiry
                </button>
            </form>
        </div>
    </div>

    <!-- Hotel WhatsApp Inquiry Modal -->
    <div id="hotel-inquiry-modal" class="fixed inset-0 z-[100] bg-black/60 backdrop-blur-sm hidden items-center justify-center p-6 transition-all duration-300">
        <div class="bg-white rounded-3xl max-w-lg w-full p-8 shadow-2xl relative max-h-[90vh] overflow-y-auto">
            <button onclick="closeModal('hotel-inquiry-modal')" class="absolute top-6 right-6 text-gray-400 hover:text-gray-900 text-xl font-bold">✕</button>
            
            <span class="text-roamGold font-extrabold text-[10px] tracking-[0.3em] uppercase block mb-2">Luxury Accommodation Booking</span>
            <h2 class="font-cinzel text-2xl font-bold text-roamBronze tracking-wide mb-1" id="hotel-modal-title">BOOK HOTEL</h2>
            <p class="text-xs text-gray-500 mb-6 font-medium" id="hotel-modal-details"></p>
            
            <form onsubmit="submitHotelInquiryForm(event)" class="space-y-4 text-left">
                <input type="hidden" id="hotel-name-input">
                <input type="hidden" id="hotel-district-input">
                <input type="hidden" id="hotel-location-input">

                <div>
                    <label class="block text-[10px] font-bold text-gray-500 tracking-wider uppercase mb-1">Your Full Name</label>
                    <input type="text" id="hotel-guest-name" required class="w-full bg-roamWarm/50 border border-roamBronze/10 rounded-xl px-4 py-3 text-xs text-roamBronze focus:outline-none focus:border-roamBronze transition-all" placeholder="Enter full name">
                </div>
                <div>
                    <label class="block text-[10px] font-bold text-gray-500 tracking-wider uppercase mb-1">Your Email Address</label>
                    <input type="email" id="hotel-guest-email" required class="w-full bg-roamWarm/50 border border-roamBronze/10 rounded-xl px-4 py-3 text-xs text-roamBronze focus:outline-none focus:border-roamBronze transition-all" placeholder="Enter email address">
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-[10px] font-bold text-gray-500 tracking-wider uppercase mb-1">Check-in Date</label>
                        <input type="date" id="hotel-checkin-date" required class="w-full bg-roamWarm/50 border border-roamBronze/10 rounded-xl px-4 py-3 text-xs text-roamBronze focus:outline-none focus:border-roamBronze transition-all">
                    </div>
                    <div>
                        <label class="block text-[10px] font-bold text-gray-500 tracking-wider uppercase mb-1">Number of Guests</label>
                        <input type="number" id="hotel-guests-count" min="1" max="50" value="2" required class="w-full bg-roamWarm/50 border border-roamBronze/10 rounded-xl px-4 py-3 text-xs text-roamBronze focus:outline-none focus:border-roamBronze transition-all">
                    </div>
                </div>
                <div>
                    <label class="block text-[10px] font-bold text-gray-500 tracking-wider uppercase mb-1">Special Notes / Requests</label>
                    <textarea id="hotel-special-notes" rows="3" class="w-full bg-roamWarm/50 border border-roamBronze/10 rounded-xl px-4 py-3 text-xs text-roamBronze focus:outline-none focus:border-roamBronze transition-all" placeholder="Room preferences, extra bed, meal plans, airport transfer..."></textarea>
                </div>

                <button type="submit" class="w-full bg-emerald-700 hover:bg-emerald-800 text-white rounded-full py-4 text-xs font-bold tracking-wider uppercase shadow-lg transition-all duration-300 mt-4 flex items-center justify-center gap-2">
                    <span>Inquire via WhatsApp</span>
                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981zm11.387-5.464c-.074-.124-.272-.198-.57-.347-.297-.149-1.758-.868-2.031-.967-.272-.099-.47-.149-.669.149-.198.297-.768.967-.941 1.165-.173.198-.347.223-.644.074-.297-.149-1.255-.462-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.297-.347.446-.521.151-.172.2-.296.3-.495.099-.198.05-.372-.025-.521-.075-.148-.669-1.611-.916-2.206-.242-.579-.487-.501-.669-.51l-.57-.01c-.198 0-.52.074-.792.372s-1.04 1.016-1.04 2.479 1.065 2.876 1.213 3.074c.149.198 2.095 3.2 5.076 4.487.709.306 1.263.489 1.694.626.712.226 1.36.194 1.872.118.571-.085 1.758-.719 2.006-1.413.248-.695.248-1.29.173-1.414z"/></svg>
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
        <a href="sri-lanka-hotels.php" class="mobile-nav-link hover:text-roamGold transition-colors">HOTELS</a>
        <a href="sri-lanka-packages.php" class="mobile-nav-link hover:text-roamGold transition-colors">TOUR PACKAGES</a>
        <a href="#contact" class="mobile-nav-link hover:text-roamGold transition-colors">PLAN YOUR TRIP</a>
        <a href="about.php" class="mobile-nav-link hover:text-roamGold transition-colors">ABOUT US</a>
        <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'member'): ?>
            <div class="flex flex-col items-center gap-2 bg-white/5 border border-white/10 rounded-3xl p-4 min-w-[200px]">
                <div class="w-10 h-10 rounded-full bg-roamGold text-roamDark flex items-center justify-center font-bold text-sm select-none">
                    <?php echo strtoupper(substr($_SESSION['username'], 0, 1)); ?>
                </div>
                <span class="text-xs font-semibold text-white tracking-wider"><?php echo htmlspecialchars($_SESSION['username']); ?></span>
                <a href="logout.php" class="text-[10px] text-roamGold font-bold uppercase tracking-wider mt-1 hover:underline">Logout</a>
            </div>
        <?php elseif (isset($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>
            <a href="dashboard.php" class="mobile-nav-link text-roamGold transition-colors">DASHBOARD</a>
        <?php else: ?>
            <a href="login.php" class="mobile-nav-link border border-white/40 rounded-full px-6 py-3 hover:bg-white hover:text-roamDark transition-all duration-300">MEMBER LOGIN</a>
        <?php endif; ?>
    </div>

    <!-- Footer -->
    <footer class="bg-roamDark text-white py-16 px-6 md:px-12 relative z-30">
        <div class="max-w-7xl mx-auto flex flex-col md:flex-row justify-between items-center gap-8 border-b border-white/10 pb-12">
            <div class="flex flex-col items-center md:items-start">
                <span class="font-cinzel text-2xl font-bold tracking-[0.2em]">IMUGAA TOURS</span>
                <span class="text-[9px] tracking-[0.3em] opacity-50 uppercase -mt-1 text-roamGold">Sri Lanka</span>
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
                © <?php echo date("Y"); ?> Imugaa Tours Sri Lanka. Powered by XAMPP. All images from Unsplash.
            </p>
        </div>
    </footer>

    <!-- Back to Top Button -->
    <button id="btn-back-to-top" class="fixed bottom-6 right-6 z-50 w-12 h-12 rounded-full border border-roamBronze/30 bg-roamWarm/90 text-roamBronze flex items-center justify-center shadow-lg hover:bg-roamBronze hover:text-white transition-all opacity-0 pointer-events-none translate-y-4 duration-300" aria-label="Scroll to top">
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
                mainHeader.classList.remove('text-roamBronze');
                mainHeader.classList.add('text-white');
                if (navBtnLogin) {
                    navBtnLogin.classList.remove('border-roamBronze/40', 'hover:bg-roamBronze', 'hover:text-white');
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
                mainHeader.classList.remove('text-roamBronze');
                mainHeader.classList.add('text-white');
                if (navBtnLogin) {
                    navBtnLogin.classList.remove('border-roamBronze/40', 'hover:bg-roamBronze', 'hover:text-white');
                    navBtnLogin.classList.add('border-white/30', 'hover:bg-white', 'hover:text-roamDark');
                }
            } else {
                mainHeader.classList.remove('text-white');
                mainHeader.classList.add('text-roamBronze');
                if (navBtnLogin) {
                    navBtnLogin.classList.remove('border-white/30', 'hover:bg-white', 'hover:text-roamDark');
                    navBtnLogin.classList.add('border-roamBronze/40', 'hover:bg-roamBronze', 'hover:text-white');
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

        // Dynamic video source switcher based on screen width
        function initVideoSource() {
            const video = document.getElementById('hero-video');
            if (!video) return;
            const isMobile = window.innerWidth <= 768;
            const desktopSrc = 'https://res.cloudinary.com/dnfbik3if/video/upload/v1782235505/srilanka_land_jarb0a.mp4';
            const mobileSrc = 'https://res.cloudinary.com/dnfbik3if/video/upload/v1782235500/srilanka_potrait_x8fajp.mp4';
            const targetSrc = isMobile ? mobileSrc : desktopSrc;
            
            if (video.getAttribute('data-current-src') !== targetSrc) {
                video.src = targetSrc;
                video.setAttribute('data-current-src', targetSrc);
                video.load();
                video.play().catch(e => console.log("Autoplay blocked or interrupted:", e));
            }
        }

        window.addEventListener('load', () => {
            initVideoSource();
            handleScroll();
        });
        window.addEventListener('resize', () => {
            initVideoSource();
            handleScroll();
        });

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
                        <button onclick="window.location.reload()" class="bg-roamBronze text-white rounded-full px-6 py-2.5 text-xs font-semibold tracking-wider uppercase shadow-md hover:bg-roamDark transition-all duration-300">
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

        // Category Filter
        function filterCategory(category) {
            const buttons = document.querySelectorAll('.category-filter-btn');
            buttons.forEach(btn => {
                btn.classList.remove('bg-roamBronze', 'text-white', 'shadow-md');
                btn.classList.add('bg-white', 'text-roamBronze');
            });
            
            const activeBtn = document.getElementById('filter-' + category);
            if (activeBtn) {
                activeBtn.classList.remove('bg-white', 'text-roamBronze');
                activeBtn.classList.add('bg-roamBronze', 'text-white', 'shadow-md');
            }

            const cards = document.querySelectorAll('.package-card');
            cards.forEach(card => {
                const cardCategory = card.getAttribute('data-category');
                if (category === 'all' || cardCategory === category) {
                    card.style.display = 'flex';
                } else {
                    card.style.display = 'none';
                }
            });
            const searchInput = document.getElementById('package-search');
            if (searchInput) searchInput.value = '';
        }

        // Search Packages
        function searchPackages() {
            const searchInput = document.getElementById('package-search');
            if (!searchInput) return;
            const query = searchInput.value.toLowerCase().trim();
            const cards = document.querySelectorAll('.package-card');

            const buttons = document.querySelectorAll('.category-filter-btn');
            buttons.forEach(btn => {
                btn.classList.remove('bg-roamBronze', 'text-white', 'shadow-md');
                btn.classList.add('bg-white', 'text-roamBronze');
            });
            const filterAll = document.getElementById('filter-all');
            if (filterAll) {
                filterAll.classList.remove('bg-white', 'text-roamBronze');
                filterAll.classList.add('bg-roamBronze', 'text-white', 'shadow-md');
            }

            cards.forEach(card => {
                const title = card.getAttribute('data-title');
                const highlights = card.getAttribute('data-highlights');
                const resort = card.getAttribute('data-resort');
                if (title.includes(query) || highlights.includes(query) || resort.includes(query)) {
                    card.style.display = 'flex';
                } else {
                    card.style.display = 'none';
                }
            });
        }
    </script>

    <!-- Swiper JS CDN -->
    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>

    <!-- Hotel Swiper & WhatsApp Booking Logic -->
    <script>
        let hotelSwiper;

        function initHotelSwiper() {
            hotelSwiper = new Swiper('.hotel-swiper', {
                slidesPerView: 1,
                spaceBetween: 24,
                autoplay: {
                    delay: 2000,
                    disableOnInteraction: false,
                    pauseOnMouseEnter: false
                },
                loop: true,
                navigation: {
                    nextEl: '#hotel-next-btn',
                    prevEl: '#hotel-prev-btn',
                },
                breakpoints: {
                    640: {
                        slidesPerView: 2,
                        spaceBetween: 24
                    },
                    1024: {
                        slidesPerView: 3,
                        spaceBetween: 30
                    }
                }
            });
        }

        window.addEventListener('load', () => {
            initHotelSwiper();
        });

        // Filter Hotels by District
        function filterHotels(district) {
            // Update mobile select dropdown
            const mobileSelect = document.getElementById('mobile-district-select');
            if (mobileSelect && mobileSelect.value !== district) {
                mobileSelect.value = district;
            }

            // Update desktop filter pills
            const buttons = document.querySelectorAll('.hotel-filter-btn');
            buttons.forEach(btn => {
                btn.classList.remove('bg-roamBronze', 'text-white', 'shadow-md');
                btn.classList.add('bg-roamWarm', 'text-roamBronze');
            });

            const activeBtn = document.getElementById('hotel-filter-' + district);
            if (activeBtn) {
                activeBtn.classList.remove('bg-roamWarm', 'text-roamBronze');
                activeBtn.classList.add('bg-roamBronze', 'text-white', 'shadow-md');
            }

            const slides = document.querySelectorAll('.hotel-slide');
            slides.forEach(slide => {
                const slideDistrict = slide.getAttribute('data-district');
                if (district === 'all' || slideDistrict === district) {
                    slide.style.display = '';
                } else {
                    slide.style.display = 'none';
                }
            });

            if (hotelSwiper) {
                hotelSwiper.update();
                hotelSwiper.slideToLoop(0);
            }
        }

        // Trigger Hotel Inquiry Modal
        function triggerHotelInquiryModal(hotelName, district, location) {
            document.getElementById('hotel-modal-title').innerText = hotelName.toUpperCase();
            document.getElementById('hotel-modal-details').innerText = "District: " + district + " | " + location;
            document.getElementById('hotel-name-input').value = hotelName;
            document.getElementById('hotel-district-input').value = district;
            document.getElementById('hotel-location-input').value = location;
            openModal('hotel-inquiry-modal');
        }

        // Submit Hotel Form -> Redirect to WhatsApp
        function submitHotelInquiryForm(event) {
            event.preventDefault();
            const hotelName = document.getElementById('hotel-name-input').value;
            const district = document.getElementById('hotel-district-input').value;
            const location = document.getElementById('hotel-location-input').value;
            const guestName = document.getElementById('hotel-guest-name').value;
            const guestEmail = document.getElementById('hotel-guest-email').value;
            const checkinDate = document.getElementById('hotel-checkin-date').value;
            const guestsCount = document.getElementById('hotel-guests-count').value;
            const specialNotes = document.getElementById('hotel-special-notes').value;

            const textMessage = 
                `*Hotel Booking Inquiry - Imugaa Tours*\n\n` +
                `🏨 *Hotel Name:* ${hotelName}\n` +
                `📍 *District / Location:* ${district} (${location})\n` +
                `👤 *Guest Name:* ${guestName}\n` +
                `📧 *Email:* ${guestEmail}\n` +
                `📅 *Check-in Date:* ${checkinDate}\n` +
                `👥 *Guests Count:* ${guestsCount}\n` +
                `📝 *Special Requests:* ${specialNotes || 'None'}`;

            const whatsappUrl = `https://wa.me/94770000000?text=${encodeURIComponent(textMessage)}`;
            window.open(whatsappUrl, '_blank');

            closeModal('hotel-inquiry-modal');
            event.target.reset();
        }
    </script>
</body>
</html>
