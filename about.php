<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us - Imugaa Tours</title>
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        roamWarm: '#f9f6f0',
                        roamTeal: '#0d5245',
                        roamGold: '#bfa37a',
                        roamDark: '#0a1a15',
                    }
                }
            }
        }
    </script>
    <!-- Custom Style Sheet -->
    <link rel="stylesheet" href="style.css">
    <style>
        .about-hero {
            background-image: linear-gradient(rgba(10, 26, 21, 0.65), rgba(10, 26, 21, 0.8)), url('https://images.unsplash.com/photo-1546708973-b339540b5162?q=80&w=1600&auto=format&fit=crop');
            background-size: cover;
            background-position: center;
        }
        .card-zoom:hover img {
            transform: scale(1.08);
        }
    </style>
</head>
<body class="bg-roamWarm text-roamDark min-h-screen flex flex-col justify-between font-sans">

    <!-- Navigation Header -->
    <header class="w-full p-6 md:p-8 flex justify-between items-center z-50 bg-roamDark text-white">
        <a href="index.php" class="group">
            <span class="font-cinzel text-lg sm:text-xl md:text-2xl font-bold tracking-[0.2em] transition-all">IMUGAA TOURS</span>
        </a>
        
        <div class="flex items-center gap-4 md:gap-8">
            <!-- Country Selector Dropdown -->
            <div class="country-dropdown">
                <button class="inline-flex items-center gap-1 text-[10px] md:text-xs font-semibold tracking-[0.15em] uppercase border border-white/30 rounded-full px-3 py-1.5 hover:bg-white/10 transition-all">
                    <span>Destinations</span>
                    <svg class="w-2.5 h-2.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                </button>
                <div class="country-dropdown-content">
                    <a href="index.php?country=maldives">
                        <span class="w-2.5 h-2.5 rounded-full bg-emerald-500"></span> Maldives
                    </a>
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
                <a href="index.php" class="nav-link">HOME</a>
                <a href="login.php" id="nav-btn-login" class="border border-white/40 rounded-full px-4 py-2 hover:bg-white hover:text-roamDark transition-all duration-300">MEMBER LOGIN</a>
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
        <a href="index.php" class="mobile-nav-link hover:text-roamGold transition-colors">HOME</a>
        <a href="login.php" class="mobile-nav-link border border-white/40 rounded-full px-6 py-3 hover:bg-white hover:text-roamDark transition-all duration-300">MEMBER LOGIN</a>
    </div>

    <!-- Hero Section -->
    <section class="about-hero py-36 px-6 text-center text-white relative">
        <div class="max-w-4xl mx-auto z-10 relative">
            <span class="text-roamGold font-semibold text-xs tracking-[0.4em] uppercase block mb-4">PROUDLY SRI LANKAN</span>
            <h1 class="font-cinzel text-4xl sm:text-6xl font-bold tracking-wider mb-6 leading-tight">
                OUR SOUL, YOUR JOURNEY
            </h1>
            <div class="w-16 h-[2px] bg-roamGold mx-auto mb-6"></div>
            <p class="text-xs sm:text-sm md:text-base text-gray-200 font-light max-w-2xl mx-auto leading-relaxed uppercase tracking-widest">
                A Premier Destination Management Company Specializing in Luxury Experiences Across Sri Lanka, Maldives & India.
            </p>
        </div>
    </section>

    <!-- Heritage & Roots Section -->
    <section class="py-24 px-6 max-w-7xl mx-auto">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-16 items-center">
            
            <div class="lg:col-span-5 relative">
                <span class="text-roamGold font-semibold text-xs tracking-[0.2em] uppercase block mb-3">OUR HERITAGE</span>
                <h2 class="font-cinzel text-3xl sm:text-4xl font-bold text-roamTeal tracking-wide mb-6 leading-tight">
                    ROOTED IN SRI LANKAN HOSPITALITY
                </h2>
                <div class="w-12 h-[1px] bg-roamGold mb-6"></div>
                <p class="text-sm text-gray-600 font-light leading-relaxed mb-6">
                    Headquartered in Colombo, Sri Lanka, Imugaa Tours is a leading luxury travel designer. Sri Lankan hospitality is world-renowned, and it forms the foundation of everything we do.
                </p>
                <p class="text-sm text-gray-600 font-light leading-relaxed">
                    With deep local roots and a passionate team of destination curators, we design immersive experiences that capture the vibrant colors, heritage, and luxury of the Indian Ocean region. From private tea plantation tours to exclusive private sandbanks, we turn your travel dreams into reality.
                </p>
            </div>
            
            <div class="lg:col-span-7 grid grid-cols-2 gap-4">
                <div class="space-y-4">
                    <div class="rounded-3xl overflow-hidden shadow-lg aspect-[3/4]">
                        <img src="https://images.unsplash.com/photo-1546708973-b339540b5162?q=80&w=600&auto=format&fit=crop" alt="Sri Lankan Tea Picker" class="w-full h-full object-cover transition-transform duration-700 hover:scale-105">
                    </div>
                    <div class="rounded-3xl overflow-hidden shadow-lg aspect-square">
                        <img src="https://images.unsplash.com/photo-1588598130953-2ef113b90941?q=80&w=600&auto=format&fit=crop" alt="Sigiriya Sri Lanka" class="w-full h-full object-cover transition-transform duration-700 hover:scale-105">
                    </div>
                </div>
                <div class="space-y-4 pt-8">
                    <div class="rounded-3xl overflow-hidden shadow-lg aspect-square">
                        <img src="https://images.unsplash.com/photo-1506929562872-bb421503ef21?q=80&w=600&auto=format&fit=crop" alt="Maldives Ocean" class="w-full h-full object-cover transition-transform duration-700 hover:scale-105">
                    </div>
                    <div class="rounded-3xl overflow-hidden shadow-lg aspect-[3/4]">
                        <img src="https://images.unsplash.com/photo-1524492412937-b28074a5d7da?q=80&w=600&auto=format&fit=crop" alt="India Palace" class="w-full h-full object-cover transition-transform duration-700 hover:scale-105">
                    </div>
                </div>
            </div>

        </div>
    </section>

    <!-- Vibrant Destinations Showcase -->
    <section class="py-24 bg-white/40 border-t border-b border-roamTeal/10">
        <div class="max-w-7xl mx-auto px-6">
            <div class="text-center mb-16">
                <span class="text-roamGold font-semibold text-xs tracking-[0.3em] uppercase block mb-3">CURATED PORTFOLIO</span>
                <h2 class="font-cinzel text-3xl sm:text-4xl font-bold text-roamTeal tracking-wide">
                    OUR VIBRANT DESTINATIONS
                </h2>
                <div class="w-12 h-[1px] bg-roamTeal mx-auto mt-6"></div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <!-- Sri Lanka Card -->
                <div class="bg-white rounded-3xl overflow-hidden shadow-sm hover:shadow-xl transition-all duration-500 group card-zoom flex flex-col justify-between">
                    <div class="h-64 overflow-hidden relative">
                        <img src="https://images.unsplash.com/photo-1561731216-c3a4d99437d5?q=80&w=600&auto=format&fit=crop" 
                             alt="Sri Lanka Wildlife & Culture" 
                             class="w-full h-full object-cover transition-transform duration-700 ease-out">
                        <div class="absolute inset-0 bg-gradient-to-t from-roamDark/60 to-transparent"></div>
                        <span class="absolute bottom-4 left-6 text-white font-cinzel text-xl font-bold tracking-wider">SRI LANKA</span>
                    </div>
                    <div class="p-8 flex-1 flex flex-col justify-between">
                        <p class="text-xs sm:text-sm text-gray-600 font-light leading-relaxed mb-6">
                            Ancient heritage fortresses, emerald tea-covered mountain ranges, and rich wildlife safaris where elephants and leopards roam free.
                        </p>
                        <a href="sri-lanka.php" class="text-xs font-semibold text-roamTeal tracking-wider uppercase border-b border-roamTeal/20 pb-1 hover:border-roamTeal transition-all inline-block w-fit">
                            Explore Journey →
                        </a>
                    </div>
                </div>

                <!-- Maldives Card -->
                <div class="bg-white rounded-3xl overflow-hidden shadow-sm hover:shadow-xl transition-all duration-500 group card-zoom flex flex-col justify-between">
                    <div class="h-64 overflow-hidden relative">
                        <img src="https://images.unsplash.com/photo-1514282401047-d79a71a590e8?q=80&w=600&auto=format&fit=crop" 
                             alt="Maldives Private Isles" 
                             class="w-full h-full object-cover transition-transform duration-700 ease-out">
                        <div class="absolute inset-0 bg-gradient-to-t from-roamDark/60 to-transparent"></div>
                        <span class="absolute bottom-4 left-6 text-white font-cinzel text-xl font-bold tracking-wider">MALDIVES</span>
                    </div>
                    <div class="p-8 flex-1 flex flex-col justify-between">
                        <p class="text-xs sm:text-sm text-gray-600 font-light leading-relaxed mb-6">
                            Ultra-luxury overwater villas floating on crystal clear turquoise waters, private sandbank dinners, and vibrant coral marine life.
                        </p>
                        <a href="maldives.php" class="text-xs font-semibold text-roamTeal tracking-wider uppercase border-b border-roamTeal/20 pb-1 hover:border-roamTeal transition-all inline-block w-fit">
                            Explore Escape →
                        </a>
                    </div>
                </div>

                <!-- India Card -->
                <div class="bg-white rounded-3xl overflow-hidden shadow-sm hover:shadow-xl transition-all duration-500 group card-zoom flex flex-col justify-between">
                    <div class="h-64 overflow-hidden relative">
                        <img src="https://images.unsplash.com/photo-1564507592333-c60657eea523?q=80&w=600&auto=format&fit=crop" 
                             alt="India Royal Palaces" 
                             class="w-full h-full object-cover transition-transform duration-700 ease-out">
                        <div class="absolute inset-0 bg-gradient-to-t from-roamDark/60 to-transparent"></div>
                        <span class="absolute bottom-4 left-6 text-white font-cinzel text-xl font-bold tracking-wider">INDIA</span>
                    </div>
                    <div class="p-8 flex-1 flex flex-col justify-between">
                        <p class="text-xs sm:text-sm text-gray-600 font-light leading-relaxed mb-6">
                            Vibrant colors, royal architectural wonders of Rajasthan, majestic monuments, and wellness retreats designed for royalty.
                        </p>
                        <a href="india.php" class="text-xs font-semibold text-roamTeal tracking-wider uppercase border-b border-roamTeal/20 pb-1 hover:border-roamTeal transition-all inline-block w-fit">
                            Explore Heritage →
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-roamDark text-white py-16 px-6 md:px-12">
        <div class="max-w-7xl mx-auto flex flex-col md:flex-row justify-between items-center gap-8 border-b border-white/10 pb-12">
            <div class="flex flex-col items-center md:items-start">
                <span class="font-cinzel text-2xl font-bold tracking-[0.2em]">IMUGAA TOURS</span>
                <span class="text-[9px] tracking-[0.3em] opacity-50 uppercase -mt-1 text-roamGold">Colombo, Sri Lanka</span>
            </div>
            
            <div class="flex flex-wrap justify-center gap-8 text-[10px] tracking-[0.2em] font-medium text-white/60">
                <a href="index.php" class="hover:text-roamGold transition-colors">HOME</a>
                <a href="index.php?switch=1" class="hover:text-roamGold transition-colors">SWITCH DESTINATION</a>
                <a href="#" class="hover:text-roamGold transition-colors">PRIVACY POLICY</a>
                <a href="#" class="hover:text-roamGold transition-colors">CONTACT US</a>
            </div>
        </div>
        <div class="max-w-7xl mx-auto pt-8 text-center md:text-left text-[10px] text-white/40">
            © <?php echo date("Y"); ?> Imugaa Tours. Proudly Sri Lankan. All Rights Reserved.
        </div>
    </footer>

    <!-- JS Toggles -->
    <script>
        // Dropdown toggle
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
    </script>
</body>
</html>
