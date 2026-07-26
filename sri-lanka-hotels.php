<?php
/**
 * sri-lanka-hotels.php
 * Sri Lankan Hotels Dedicated Page
 */
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once 'config.php';

$hotelsList = [];
$districtsMap = [];

try {
    // Fetch active hotels (status = 1)
    $stmt = $pdo->query("SELECT * FROM `hotels` WHERE `status` = 1 ORDER BY `id` DESC");
    $dbHotels = $stmt->fetchAll();

    foreach ($dbHotels as $h) {
        $activitiesArray = array_filter(array_map('trim', explode(',', $h['activities'])));
        $hotelsList[] = [
            'id' => $h['hotel_id'],
            'name' => $h['name'],
            'district' => $h['district'],
            'district_name' => $h['district_name'],
            'location' => $h['location'],
            'image' => $h['image'],
            'description' => $h['description'],
            'activities' => $activitiesArray
        ];
    }
} catch (PDOException $e) {
    // Fallback to empty
}

if (!empty($hotelsList)) {
    foreach ($hotelsList as $h) {
        if (isset($h['district']) && isset($h['district_name']) && !isset($districtsMap[$h['district']])) {
            $districtsMap[$h['district']] = $h['district_name'];
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Luxury Hotels & Resorts in Sri Lanka | Imugaa Tours</title>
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
    <style>
        .hotels-hero {
            background-image: linear-gradient(rgba(26, 20, 14, 0.7), rgba(26, 20, 14, 0.85)), url('https://images.unsplash.com/photo-1566073771259-6a8506099945?q=80&w=1600&auto=format&fit=crop');
            background-size: cover;
            background-position: center;
        }
    </style>
</head>
<body class="bg-roamWarm text-roamBronze min-h-screen flex flex-col justify-between font-sans">

    <!-- Navigation Header -->
    <header class="w-full p-6 md:p-8 flex justify-between items-center z-50 bg-roamDark text-white sticky top-0 shadow-md">
        <a href="sri-lanka.php" class="group">
            <span class="font-cinzel text-lg sm:text-xl md:text-2xl font-bold tracking-[0.2em] transition-all">IMUGAA TOURS</span>
            <span class="text-[9px] tracking-[0.3em] block opacity-60 uppercase -mt-1 text-roamGold">Sri Lanka</span>
        </a>
        
        <div class="flex items-center gap-4 md:gap-8">
            <!-- Country Selector Dropdown -->
            <div class="country-dropdown">
                <button class="inline-flex items-center gap-1 text-[10px] md:text-xs font-semibold tracking-[0.15em] uppercase border border-white/30 rounded-full px-3 py-1.5 hover:bg-white/10 transition-all">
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
                <a href="sri-lanka.php" class="nav-link">SRI LANKA</a>
                <a href="sri-lanka-hotels.php" class="nav-link text-roamGold font-bold border-b border-roamGold pb-0.5">HOTELS</a>
                <a href="sri-lanka-packages.php" class="nav-link">TOUR PACKAGES</a>
                <a href="about.php" class="nav-link">ABOUT US</a>
                <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'member'): ?>
                    <div class="flex items-center gap-2 border border-white/20 rounded-full px-3 py-1 bg-white/5">
                        <div class="w-6 h-6 rounded-full bg-roamGold text-roamDark flex items-center justify-center font-bold text-xs select-none">
                            <?php echo strtoupper(substr($_SESSION['username'], 0, 1)); ?>
                        </div>
                        <span class="text-[10px] font-semibold text-white"><?php echo htmlspecialchars($_SESSION['username']); ?></span>
                        <a href="logout.php" class="text-[9px] text-roamGold font-bold uppercase tracking-wider ml-1 hover:underline">Logout</a>
                    </div>
                <?php elseif (isset($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>
                    <a href="dashboard.php" class="border border-roamGold text-roamGold rounded-full px-4 py-2 hover:bg-roamGold hover:text-roamDark transition-all duration-300">DASHBOARD</a>
                <?php else: ?>
                    <a href="login.php" id="nav-btn-login" class="border border-white/40 rounded-full px-4 py-2 hover:bg-white hover:text-roamDark transition-all duration-300">MEMBER LOGIN</a>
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

    <!-- Mobile Menu Overlay -->
    <div id="mobile-menu" class="fixed inset-0 bg-roamDark/95 z-[100] flex flex-col justify-center items-center gap-8 text-white text-lg tracking-[0.2em] font-medium transition-all duration-300 opacity-0 pointer-events-none">
        <button id="mobile-menu-close" class="absolute top-6 right-6 p-2 hover:opacity-75 transition-opacity" aria-label="Close menu">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M6 18L18 6M6 6l12 12"></path>
            </svg>
        </button>
        <a href="sri-lanka.php" class="mobile-nav-link hover:text-roamGold transition-colors">SRI LANKA</a>
        <a href="sri-lanka-hotels.php" class="mobile-nav-link text-roamGold transition-colors">HOTELS</a>
        <a href="sri-lanka-packages.php" class="mobile-nav-link hover:text-roamGold transition-colors">TOUR PACKAGES</a>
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

    <!-- Hero Section -->
    <section class="hotels-hero py-28 px-6 text-center text-white relative">
        <div class="max-w-4xl mx-auto z-10 relative">
            <span class="text-roamGold font-semibold text-xs tracking-[0.4em] uppercase block mb-4">LUXURY ACCOMMODATIONS</span>
            <h1 class="font-cinzel text-3xl sm:text-5xl md:text-6xl font-bold tracking-wider mb-6 leading-tight">
                HOTELS & RESORTS IN SRI LANKA
            </h1>
            <div class="w-16 h-[2px] bg-roamGold mx-auto mb-6"></div>
            <p class="text-xs sm:text-sm text-gray-200 font-light max-w-2xl mx-auto leading-relaxed tracking-wider">
                Discover exceptional stays across all 25 Sri Lankan districts—from colonial hill country manors and beachfront sanctuaries to wild jungle lodges.
            </p>
        </div>
    </section>

    <!-- Main Content: Hotels Listing -->
    <main class="py-16 px-6 md:px-12 max-w-7xl mx-auto flex-1 w-full">
        
        <!-- Filter Controls & Search Box -->
        <div class="bg-white rounded-3xl p-6 md:p-8 shadow-sm border border-roamBronze/10 mb-12">
            <div class="flex flex-col gap-6">
                <!-- Search Input & District Dropdown Mobile -->
                <div class="flex flex-col md:flex-row justify-between items-center gap-4">
                    <div class="relative w-full md:w-96">
                        <input type="text" id="hotel-search-input" onkeyup="filterHotelsList()" placeholder="Search hotel name, district, location..." class="w-full bg-roamWarm/50 border border-roamBronze/10 rounded-full px-6 py-3 pl-12 text-xs text-roamBronze font-medium focus:outline-none focus:border-roamBronze focus:bg-white transition-all shadow-inner">
                        <span class="absolute left-5 top-3.5 text-roamBronze/50">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                        </span>
                    </div>

                    <!-- Mobile District Dropdown Filter -->
                    <div class="w-full md:hidden">
                        <select id="mobile-district-filter" onchange="setDistrictFilter(this.value)" class="w-full bg-roamWarm border border-roamBronze/20 text-roamBronze text-xs font-bold uppercase tracking-wider rounded-full py-3 px-6 focus:outline-none focus:border-roamBronze shadow-sm">
                            <option value="all">All Districts (25)</option>
                            <?php foreach ($districtsMap as $distSlug => $distName): ?>
                                <option value="<?php echo htmlspecialchars($distSlug); ?>"><?php echo htmlspecialchars($distName); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>

                <!-- Desktop District Filter Pills -->
                <div class="hidden md:flex flex-wrap gap-2 pt-2 border-t border-gray-100">
                    <button onclick="setDistrictFilter('all')" id="district-btn-all" class="district-filter-btn active-filter bg-roamBronze text-white border border-roamBronze rounded-full px-4 py-1.5 text-[11px] font-bold uppercase tracking-wider transition-all duration-300">
                        All Districts
                    </button>
                    <?php foreach ($districtsMap as $distSlug => $distName): ?>
                        <button onclick="setDistrictFilter('<?php echo htmlspecialchars($distSlug); ?>')" id="district-btn-<?php echo htmlspecialchars($distSlug); ?>" class="district-filter-btn bg-roamWarm text-roamBronze border border-roamBronze/10 rounded-full px-4 py-1.5 text-[11px] font-bold uppercase tracking-wider transition-all duration-300 hover:border-roamBronze hover:bg-white">
                            <?php echo htmlspecialchars($distName); ?>
                        </button>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>

        <!-- Hotels Grid -->
        <div id="hotels-grid" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            <?php if (!empty($hotelsList)): ?>
                <?php foreach ($hotelsList as $hotel): ?>
                    <div class="hotel-card bg-white rounded-3xl overflow-hidden shadow-sm hover:shadow-xl transition-all duration-500 flex flex-col justify-between group border border-roamBronze/10"
                         data-district="<?php echo htmlspecialchars($hotel['district']); ?>"
                         data-name="<?php echo htmlspecialchars(strtolower($hotel['name'])); ?>"
                         data-location="<?php echo htmlspecialchars(strtolower($hotel['location'])); ?>"
                         data-desc="<?php echo htmlspecialchars(strtolower($hotel['description'])); ?>">
                        
                        <div>
                            <div class="h-64 overflow-hidden relative">
                                <img src="<?php echo htmlspecialchars($hotel['image']); ?>" alt="<?php echo htmlspecialchars($hotel['name']); ?>" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700 ease-out">
                                <div class="absolute inset-0 bg-gradient-to-t from-roamDark/60 via-transparent to-transparent"></div>
                                
                                <!-- District Badge -->
                                <span class="absolute top-4 left-4 bg-roamBronze text-white text-[10px] font-bold tracking-[0.15em] uppercase rounded-full px-3.5 py-1.5 shadow-md">
                                    <?php echo htmlspecialchars($hotel['district_name']); ?>
                                </span>
                            </div>
                            
                            <div class="p-6 md:p-8 pb-4">
                                <span class="text-roamGold text-[10px] font-bold tracking-[0.15em] uppercase block mb-1">
                                    📍 <?php echo htmlspecialchars($hotel['location']); ?>
                                </span>
                                <h3 class="font-cinzel text-lg md:text-xl font-bold text-roamBronze tracking-wide mb-3 group-hover:text-roamGold transition-colors">
                                    <?php echo htmlspecialchars($hotel['name']); ?>
                                </h3>
                                
                                <p class="text-xs text-gray-600 font-light leading-relaxed mb-6">
                                    <?php echo htmlspecialchars($hotel['description']); ?>
                                </p>
                                
                                <!-- Available Activities -->
                                <div class="mb-4">
                                    <span class="text-[10px] font-bold tracking-wider text-roamBronze/70 uppercase block mb-2">Resort Amenities & Experiences:</span>
                                    <div class="flex flex-wrap gap-1.5">
                                        <?php foreach ($hotel['activities'] as $act): ?>
                                            <span class="bg-roamWarm border border-roamBronze/15 text-roamBronze text-[10px] font-medium px-2.5 py-1 rounded-full">
                                                ✨ <?php echo htmlspecialchars($act); ?>
                                            </span>
                                        <?php endforeach; ?>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="p-6 md:p-8 pt-0 mt-auto">
                            <button onclick="triggerHotelInquiryModal('<?php echo addslashes($hotel['name']); ?>', '<?php echo addslashes($hotel['district_name']); ?>', '<?php echo addslashes($hotel['location']); ?>')" class="w-full bg-roamBronze hover:bg-roamDark text-white rounded-full py-3.5 text-xs font-semibold tracking-wider uppercase transition-all duration-300 text-center shadow-md flex items-center justify-center gap-2">
                                <span>Book / Inquire Stay</span>
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                            </button>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="col-span-full text-center py-16 text-gray-500">
                    No hotels available at the moment.
                </div>
            <?php endif; ?>
        </div>

        <div id="no-hotels-msg" class="hidden text-center py-16 text-gray-500 font-light text-sm">
            No hotels match your current search criteria or district filter.
        </div>
    </main>

    <!-- Hotel Inquiry Modal -->
    <div id="hotel-modal" class="fixed inset-0 bg-roamDark/80 backdrop-blur-sm z-[110] flex justify-center items-center p-4 opacity-0 pointer-events-none transition-all duration-300">
        <div class="bg-white rounded-3xl max-w-lg w-full p-8 relative shadow-2xl border border-roamBronze/10 transform scale-95 transition-all duration-300" id="hotel-modal-content">
            <button onclick="closeHotelModal()" class="absolute top-6 right-6 text-gray-400 hover:text-roamBronze transition-colors">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
            </button>
            <span class="text-roamGold text-[10px] font-bold tracking-[0.2em] uppercase block mb-1">Hotel Inquiry</span>
            <h3 id="modal-hotel-title" class="font-cinzel text-xl font-bold text-roamBronze tracking-wide mb-1">Hotel Reservation</h3>
            <p id="modal-hotel-sub" class="text-xs text-gray-500 mb-6 font-light">Contact our travel concierge to reserve your stay.</p>

            <form id="hotel-inquiry-form" onsubmit="handleHotelSubmit(event)" class="space-y-4">
                <input type="hidden" id="form-hotel-name">
                <input type="hidden" id="form-hotel-district">

                <div>
                    <label class="block text-[10px] font-bold uppercase tracking-wider text-roamBronze/80 mb-1">Your Full Name</label>
                    <input type="text" required placeholder="John Doe" class="w-full bg-roamWarm/50 border border-roamBronze/15 rounded-xl px-4 py-2.5 text-xs text-roamBronze focus:outline-none focus:border-roamBronze">
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-[10px] font-bold uppercase tracking-wider text-roamBronze/80 mb-1">Email Address</label>
                        <input type="email" required placeholder="john@example.com" class="w-full bg-roamWarm/50 border border-roamBronze/15 rounded-xl px-4 py-2.5 text-xs text-roamBronze focus:outline-none focus:border-roamBronze">
                    </div>
                    <div>
                        <label class="block text-[10px] font-bold uppercase tracking-wider text-roamBronze/80 mb-1">Phone / WhatsApp</label>
                        <input type="tel" required placeholder="+94 77 123 4567" class="w-full bg-roamWarm/50 border border-roamBronze/15 rounded-xl px-4 py-2.5 text-xs text-roamBronze focus:outline-none focus:border-roamBronze">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-[10px] font-bold uppercase tracking-wider text-roamBronze/80 mb-1">Check-in Date</label>
                        <input type="date" required class="w-full bg-roamWarm/50 border border-roamBronze/15 rounded-xl px-4 py-2.5 text-xs text-roamBronze focus:outline-none focus:border-roamBronze">
                    </div>
                    <div>
                        <label class="block text-[10px] font-bold uppercase tracking-wider text-roamBronze/80 mb-1">Number of Guests</label>
                        <input type="number" min="1" value="2" required class="w-full bg-roamWarm/50 border border-roamBronze/15 rounded-xl px-4 py-2.5 text-xs text-roamBronze focus:outline-none focus:border-roamBronze">
                    </div>
                </div>

                <div>
                    <label class="block text-[10px] font-bold uppercase tracking-wider text-roamBronze/80 mb-1">Special Requirements / Notes</label>
                    <textarea rows="3" placeholder="Room preferences, dietary requirements, transfers..." class="w-full bg-roamWarm/50 border border-roamBronze/15 rounded-xl px-4 py-2.5 text-xs text-roamBronze focus:outline-none focus:border-roamBronze"></textarea>
                </div>

                <button type="submit" class="w-full bg-roamBronze hover:bg-roamDark text-white font-semibold text-xs tracking-wider uppercase rounded-full py-3.5 transition-all duration-300 shadow-md mt-2">
                    Send Hotel Inquiry
                </button>
            </form>
        </div>
    </div>

    <!-- Footer -->
    <footer class="bg-roamDark text-white py-16 px-6 md:px-12 relative z-30">
        <div class="max-w-7xl mx-auto flex flex-col md:flex-row justify-between items-center gap-8 border-b border-white/10 pb-12">
            <div class="flex flex-col items-center md:items-start">
                <span class="font-cinzel text-2xl font-bold tracking-[0.2em]">IMUGAA TOURS</span>
                <span class="text-[9px] tracking-[0.3em] opacity-50 uppercase -mt-1 text-roamGold">Sri Lanka</span>
            </div>
            
            <div class="flex flex-wrap justify-center gap-8 text-[10px] tracking-[0.2em] font-medium">
                <a href="sri-lanka.php" class="hover:text-roamGold transition-colors">SRI LANKA</a>
                <a href="sri-lanka-hotels.php" class="text-roamGold transition-colors">HOTELS</a>
                <a href="sri-lanka-packages.php" class="hover:text-roamGold transition-colors">TOUR PACKAGES</a>
                <a href="about.php" class="hover:text-roamGold transition-colors">ABOUT US</a>
            </div>
        </div>
        <div class="max-w-7xl mx-auto mt-8 flex flex-col sm:flex-row justify-between items-center text-[10px] text-white/40 tracking-wider">
            <span>© <?php echo date("Y"); ?> Imugaa Tours. All Rights Reserved.</span>
            <span>Handcrafted Luxury Experiences</span>
        </div>
    </footer>

    <script>
        // Mobile menu toggle
        const hamburgerBtn = document.getElementById('hamburger-btn');
        const mobileMenu = document.getElementById('mobile-menu');
        const mobileMenuClose = document.getElementById('mobile-menu-close');
        const mobileNavLinks = document.querySelectorAll('.mobile-nav-link');

        if (hamburgerBtn) {
            hamburgerBtn.addEventListener('click', () => {
                mobileMenu.classList.remove('opacity-0', 'pointer-events-none');
            });
        }
        if (mobileMenuClose) {
            mobileMenuClose.addEventListener('click', () => {
                mobileMenu.classList.add('opacity-0', 'pointer-events-none');
            });
        }
        mobileNavLinks.forEach(link => {
            link.addEventListener('click', () => {
                mobileMenu.classList.add('opacity-0', 'pointer-events-none');
            });
        });

        // Hotel Filtering logic
        let currentDistrictFilter = 'all';

        function setDistrictFilter(district) {
            currentDistrictFilter = district;

            // Desktop buttons UI
            document.querySelectorAll('.district-filter-btn').forEach(btn => {
                btn.classList.remove('bg-roamBronze', 'text-white', 'active-filter');
                btn.classList.add('bg-roamWarm', 'text-roamBronze');
            });
            const activeBtn = document.getElementById('district-btn-' + district);
            if (activeBtn) {
                activeBtn.classList.remove('bg-roamWarm', 'text-roamBronze');
                activeBtn.classList.add('bg-roamBronze', 'text-white', 'active-filter');
            }

            // Mobile dropdown sync
            const mobileSelect = document.getElementById('mobile-district-filter');
            if (mobileSelect) {
                mobileSelect.value = district;
            }

            filterHotelsList();
        }

        function filterHotelsList() {
            const query = (document.getElementById('hotel-search-input').value || '').toLowerCase().trim();
            const cards = document.querySelectorAll('.hotel-card');
            let visibleCount = 0;

            cards.forEach(card => {
                const district = card.getAttribute('data-district');
                const name = card.getAttribute('data-name');
                const location = card.getAttribute('data-location');
                const desc = card.getAttribute('data-desc');

                const matchesDistrict = (currentDistrictFilter === 'all' || district === currentDistrictFilter);
                const matchesQuery = !query || name.includes(query) || location.includes(query) || desc.includes(query) || district.includes(query);

                if (matchesDistrict && matchesQuery) {
                    card.style.display = 'flex';
                    visibleCount++;
                } else {
                    card.style.display = 'none';
                }
            });

            const noMsg = document.getElementById('no-hotels-msg');
            if (visibleCount === 0) {
                noMsg.classList.remove('hidden');
            } else {
                noMsg.classList.add('hidden');
            }
        }

        // Modal logic
        const modal = document.getElementById('hotel-modal');
        const modalContent = document.getElementById('hotel-modal-content');

        function triggerHotelInquiryModal(hotelName, districtName, location) {
            document.getElementById('modal-hotel-title').innerText = hotelName;
            document.getElementById('modal-hotel-sub').innerText = 'District: ' + districtName + ' | ' + location;
            document.getElementById('form-hotel-name').value = hotelName;
            document.getElementById('form-hotel-district').value = districtName;

            modal.classList.remove('opacity-0', 'pointer-events-none');
            modalContent.classList.remove('scale-95');
            modalContent.classList.add('scale-100');
        }

        function closeHotelModal() {
            modal.classList.add('opacity-0', 'pointer-events-none');
            modalContent.classList.remove('scale-100');
            modalContent.classList.add('scale-95');
        }

        function handleHotelSubmit(e) {
            e.preventDefault();
            alert('Thank you! Your hotel inquiry has been submitted. Our concierge team will contact you shortly.');
            closeHotelModal();
        }
    </script>
</body>
</html>
