<?php
/**
 * sri-lanka-packages.php
 * Sri Lankan Tour Packages Dedicated Page
 */
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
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
$username = $_SESSION['username'] ?? '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Curated Tour Packages in Sri Lanka | Imugaa Tours</title>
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
        .packages-hero {
            background-image: linear-gradient(rgba(26, 20, 14, 0.7), rgba(26, 20, 14, 0.85)), url('https://res.cloudinary.com/dnfbik3if/image/upload/v1782225876/srilanka-img_thpxyz.webp');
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
                <a href="sri-lanka-hotels.php" class="nav-link">HOTELS</a>
                <a href="sri-lanka-packages.php" class="nav-link text-roamGold font-bold border-b border-roamGold pb-0.5">TOUR PACKAGES</a>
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
        <a href="sri-lanka-hotels.php" class="mobile-nav-link hover:text-roamGold transition-colors">HOTELS</a>
        <a href="sri-lanka-packages.php" class="mobile-nav-link text-roamGold transition-colors">TOUR PACKAGES</a>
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
    <section class="packages-hero py-28 px-6 text-center text-white relative">
        <div class="max-w-4xl mx-auto z-10 relative">
            <span class="text-roamGold font-semibold text-xs tracking-[0.4em] uppercase block mb-4">EXCLUSIVE ACTIVE ESCAPES</span>
            <h1 class="font-cinzel text-3xl sm:text-5xl md:text-6xl font-bold tracking-wider mb-6 leading-tight">
                SRI LANKA TOUR PACKAGES
            </h1>
            <div class="w-16 h-[2px] bg-roamGold mx-auto mb-6"></div>
            <p class="text-xs sm:text-sm text-gray-200 font-light max-w-2xl mx-auto leading-relaxed tracking-wider">
                Explore cycling trails, Pekoe mountain hikes, wild river kayaking expeditions, and immersive cultural heritage journeys.
            </p>
        </div>
    </section>

    <!-- Main Content: Packages Listing -->
    <main class="py-16 px-6 md:px-12 max-w-7xl mx-auto flex-1 w-full">
        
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
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                    </span>
                </div>
            </div>
        </div>

        <!-- Packages Grid -->
        <div id="packages-container" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            <?php if (empty($sriLankaPackages)): ?>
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
                                    🏨 <?php echo htmlspecialchars($pkg['resort']); ?>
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

        <div id="no-packages-msg" class="hidden text-center py-16 text-gray-500 font-light text-sm">
            No tour packages match your current search criteria.
        </div>
    </main>

    <!-- Package Inquiry Modal -->
    <div id="package-modal" class="fixed inset-0 bg-roamDark/80 backdrop-blur-sm z-[110] flex justify-center items-center p-4 opacity-0 pointer-events-none transition-all duration-300">
        <div class="bg-white rounded-3xl max-w-lg w-full p-8 relative shadow-2xl border border-roamBronze/10 transform scale-95 transition-all duration-300" id="package-modal-content">
            <button onclick="closePackageModal()" class="absolute top-6 right-6 text-gray-400 hover:text-roamBronze transition-colors">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
            </button>
            <span class="text-roamGold text-[10px] font-bold tracking-[0.2em] uppercase block mb-1">Package Inquiry</span>
            <h3 id="modal-pkg-title" class="font-cinzel text-xl font-bold text-roamBronze tracking-wide mb-1">Tour Booking</h3>
            <p id="modal-pkg-sub" class="text-xs text-gray-500 mb-6 font-light">Customized active experience booking.</p>

            <form id="package-inquiry-form" onsubmit="handlePackageSubmit(event)" class="space-y-4">
                <input type="hidden" id="form-pkg-name">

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
                        <label class="block text-[10px] font-bold uppercase tracking-wider text-roamBronze/80 mb-1">Estimated Travel Date</label>
                        <input type="date" required class="w-full bg-roamWarm/50 border border-roamBronze/15 rounded-xl px-4 py-2.5 text-xs text-roamBronze focus:outline-none focus:border-roamBronze">
                    </div>
                    <div>
                        <label class="block text-[10px] font-bold uppercase tracking-wider text-roamBronze/80 mb-1">Travelers Count</label>
                        <input type="number" min="1" value="2" required class="w-full bg-roamWarm/50 border border-roamBronze/15 rounded-xl px-4 py-2.5 text-xs text-roamBronze focus:outline-none focus:border-roamBronze">
                    </div>
                </div>

                <div>
                    <label class="block text-[10px] font-bold uppercase tracking-wider text-roamBronze/80 mb-1">Message / Customizations</label>
                    <textarea rows="3" placeholder="Tell us your preferences or custom requirements..." class="w-full bg-roamWarm/50 border border-roamBronze/15 rounded-xl px-4 py-2.5 text-xs text-roamBronze focus:outline-none focus:border-roamBronze"></textarea>
                </div>

                <button type="submit" class="w-full bg-roamBronze hover:bg-roamDark text-white font-semibold text-xs tracking-wider uppercase rounded-full py-3.5 transition-all duration-300 shadow-md mt-2">
                    Submit Inquiry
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
                <a href="sri-lanka-hotels.php" class="hover:text-roamGold transition-colors">HOTELS</a>
                <a href="sri-lanka-packages.php" class="text-roamGold transition-colors">TOUR PACKAGES</a>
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

        // Filter and Search logic
        let currentCategory = 'all';

        function filterCategory(category) {
            currentCategory = category;
            
            document.querySelectorAll('.category-filter-btn').forEach(btn => {
                btn.classList.remove('bg-roamBronze', 'text-white', 'shadow-md');
                btn.classList.add('bg-white', 'text-roamBronze');
            });
            
            const activeBtn = document.getElementById('filter-' + category);
            if (activeBtn) {
                activeBtn.classList.remove('bg-white', 'text-roamBronze');
                activeBtn.classList.add('bg-roamBronze', 'text-white', 'shadow-md');
            }
            
            applyFilters();
        }

        function searchPackages() {
            applyFilters();
        }

        function applyFilters() {
            const query = (document.getElementById('package-search').value || '').toLowerCase().trim();
            const cards = document.querySelectorAll('.package-card');
            let visibleCount = 0;

            cards.forEach(card => {
                const category = card.getAttribute('data-category');
                const title = card.getAttribute('data-title');
                const highlights = card.getAttribute('data-highlights');
                const resort = card.getAttribute('data-resort');

                const matchesCategory = (currentCategory === 'all' || category === currentCategory);
                const matchesQuery = !query || title.includes(query) || highlights.includes(query) || resort.includes(query);

                if (matchesCategory && matchesQuery) {
                    card.style.display = 'flex';
                    visibleCount++;
                } else {
                    card.style.display = 'none';
                }
            });

            const noMsg = document.getElementById('no-packages-msg');
            if (visibleCount === 0) {
                noMsg.classList.remove('hidden');
            } else {
                noMsg.classList.add('hidden');
            }
        }

        // Modal logic
        const modal = document.getElementById('package-modal');
        const modalContent = document.getElementById('package-modal-content');

        function triggerInquiryModal(pkgTitle, duration, price) {
            document.getElementById('modal-pkg-title').innerText = pkgTitle;
            document.getElementById('modal-pkg-sub').innerText = 'Duration: ' + duration + ' | Price: $' + price + ' USD';
            document.getElementById('form-pkg-name').value = pkgTitle;

            modal.classList.remove('opacity-0', 'pointer-events-none');
            modalContent.classList.remove('scale-95');
            modalContent.classList.add('scale-100');
        }

        function closePackageModal() {
            modal.classList.add('opacity-0', 'pointer-events-none');
            modalContent.classList.remove('scale-100');
            modalContent.classList.add('scale-95');
        }

        function handlePackageSubmit(e) {
            e.preventDefault();
            alert('Thank you! Your package inquiry has been received. Our team will get back to you within 24 hours.');
            closePackageModal();
        }
    </script>
</body>
</html>
