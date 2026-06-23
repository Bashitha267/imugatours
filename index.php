<?php
// Handle clearing selection/switching
if (isset($_GET['switch'])) {
    setcookie('selected_country', '', time() - 3600, '/');
    header('Location: index.php');
    exit;
}

// Cookie-based redirection routing
if (isset($_COOKIE['selected_country']) && !isset($_GET['select']) && !isset($_GET['country'])) {
    $country = $_COOKIE['selected_country'];
    if (in_array($country, ['maldives', 'sri-lanka', 'india'])) {
        header('Location: ' . $country . '.php');
        exit;
    }
}

// Handle set selection
if (isset($_GET['country'])) {
    $country = $_GET['country'];
    if (in_array($country, ['maldives', 'sri-lanka', 'india'])) {
        setcookie('selected_country', $country, time() + (86400 * 30), '/'); // 30 days
        header('Location: ' . $country . '.php');
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Imugaa Tours - Choose Your Destination</title>
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        roamMint: '#e2f0e9',
                        roamTeal: '#3b7a70',
                        roamGold: '#bfa37a',
                        roamDark: '#12302a',
                    }
                }
            }
        }
    </script>
    <!-- Custom Style Sheet -->
    <link rel="stylesheet" href="style.css">
    <style>
        .default-bg {
            background-image: linear-gradient(rgba(18, 48, 42, 0.7), rgba(18, 48, 42, 0.7)), url('https://images.unsplash.com/photo-1507525428034-b723cf961d3e?q=80&w=1600&auto=format&fit=crop');
        }
        .maldives-bg {
            background-image: url('https://images.unsplash.com/photo-1514282401047-d79a71a590e8?q=80&w=1600&auto=format&fit=crop');
        }
        .sri-lanka-bg {
            background-image: url('https://res.cloudinary.com/dnfbik3if/image/upload/v1782225876/srilanka-img_thpxyz.webp');
        }
        .india-bg {
            background-image: url('https://images.unsplash.com/photo-1564507592333-c60657eea523?q=80&w=1600&auto=format&fit=crop');
        }
    </style>
</head>
<body class="bg-roamDark h-screen overflow-hidden select-none">

    <!-- Ambient / Background Containers for Smooth Transitions -->
    <div id="ambient-bg" class="absolute inset-0 default-bg bg-cover bg-center transition-all duration-1000 ease-in-out z-0"></div>
    <div id="preload-maldives" class="hidden maldives-bg"></div>
    <div id="preload-sri-lanka" class="hidden sri-lanka-bg"></div>
    <div id="preload-india" class="hidden india-bg"></div>

    <!-- Header Overlay -->
    <header class="absolute top-0 left-0 w-full p-8 flex justify-between items-center z-50">
        <div class="flex flex-col">
            <span class="font-cinzel text-white text-2xl font-bold tracking-[0.2em]">IMUGAA TOURS</span>
            <span class="text-white text-[9px] tracking-[0.3em] opacity-75 uppercase -mt-1">Curated Experiences</span>
        </div>
        <div class="text-white text-[10px] tracking-[0.2em] font-medium opacity-60">
            CHOOSE YOUR ESCAPE
        </div>
    </header>

    <!-- Main Flex Columns (Country Cards) -->
    <main class="flex flex-col md:flex-row h-full w-full relative z-10">
        
        <!-- Sri Lanka Card -->
        <a href="index.php?country=sri-lanka" 
           class="country-card flex-1 flex flex-col justify-end group cursor-pointer"
           data-bg="sri-lanka">
            <div class="country-bg sri-lanka-bg"></div>
            <div class="relative z-10 transition-all duration-500">
                <span class="font-playfair text-roamGold text-2xl md:text-3xl italic block mb-2 opacity-80">01</span>
                <h2 class="font-cinzel text-3xl md:text-5xl font-bold tracking-[0.1em] text-white country-title mb-2">
                    SRI LANKA
                </h2>
                <p class="text-xs md:text-sm text-gray-300 font-light tracking-wide max-w-sm mb-6 country-btn opacity-60">
                    Explore ancient temples, misty hills, lush tea plantations, and pristine coastal sands.
                </p>
                <div class="country-btn inline-flex items-center gap-2 text-roamGold font-semibold text-xs tracking-[0.2em] uppercase border-b border-roamGold/30 pb-1 group-hover:border-roamGold transition-all">
                    Enter Journey <span class="group-hover:translate-x-1 transition-transform">→</span>
                </div>
            </div>
        </a>

        <!-- Maldives Card -->
        <a href="index.php?country=maldives" 
           class="country-card flex-1 flex flex-col justify-end group cursor-pointer"
           data-bg="maldives">
            <div class="country-bg maldives-bg"></div>
            <div class="relative z-10 transition-all duration-500">
                <span class="font-playfair text-roamGold text-2xl md:text-3xl italic block mb-2 opacity-80">02</span>
                <h2 class="font-cinzel text-3xl md:text-5xl font-bold tracking-[0.1em] text-white country-title mb-2">
                    MALDIVES
                </h2>
                <p class="text-xs md:text-sm text-gray-300 font-light tracking-wide max-w-sm mb-6 country-btn opacity-60">
                    Indulge in turquoise waters, overwater luxury villas, and secluded private sandbanks.
                </p>
                <div class="country-btn inline-flex items-center gap-2 text-roamGold font-semibold text-xs tracking-[0.2em] uppercase border-b border-roamGold/30 pb-1 group-hover:border-roamGold transition-all">
                    Enter Journey <span class="group-hover:translate-x-1 transition-transform">→</span>
                </div>
            </div>
        </a>

        <!-- India Card -->
        <a href="index.php?country=india" 
           class="country-card flex-1 flex flex-col justify-end group cursor-pointer"
           data-bg="india">
            <div class="country-bg india-bg"></div>
            <div class="relative z-10 transition-all duration-500">
                <span class="font-playfair text-roamGold text-2xl md:text-3xl italic block mb-2 opacity-80">03</span>
                <h2 class="font-cinzel text-3xl md:text-5xl font-bold tracking-[0.1em] text-white country-title mb-2">
                    INDIA
                </h2>
                <p class="text-xs md:text-sm text-gray-300 font-light tracking-wide max-w-sm mb-6 country-btn opacity-60">
                    Immerse in vibrant heritage, architectural wonders, royal palaces, and spiritual retreats.
                </p>
                <div class="country-btn inline-flex items-center gap-2 text-roamGold font-semibold text-xs tracking-[0.2em] uppercase border-b border-roamGold/30 pb-1 group-hover:border-roamGold transition-all">
                    Enter Journey <span class="group-hover:translate-x-1 transition-transform">→</span>
                </div>
            </div>
        </a>

    </main>

    <!-- Footer branding -->
    <div class="absolute bottom-4 left-0 w-full text-center text-[10px] text-white/40 tracking-[0.3em] uppercase z-20">
        © <?php echo date("Y"); ?> Imugaa Tours. All Rights Reserved.
    </div>

    <!-- JS to handle background fading on hover -->
    <script>
        const ambientBg = document.getElementById('ambient-bg');
        const cards = document.querySelectorAll('.country-card');

        const bgs = {
            'sri-lanka': "linear-gradient(rgba(18, 48, 42, 0.4), rgba(18, 48, 42, 0.8)), url('https://images.unsplash.com/photo-1588598130953-2ef113b90941?q=80&w=1600&auto=format&fit=crop')",
            'maldives': "linear-gradient(rgba(18, 48, 42, 0.4), rgba(18, 48, 42, 0.8)), url('https://images.unsplash.com/photo-1514282401047-d79a71a590e8?q=80&w=1600&auto=format&fit=crop')",
            'india': "linear-gradient(rgba(18, 48, 42, 0.4), rgba(18, 48, 42, 0.8)), url('https://images.unsplash.com/photo-1564507592333-c60657eea523?q=80&w=1600&auto=format&fit=crop')",
            'default': "linear-gradient(rgba(18, 48, 42, 0.7), rgba(18, 48, 42, 0.7)), url('https://images.unsplash.com/photo-1507525428034-b723cf961d3e?q=80&w=1600&auto=format&fit=crop')"
        };

        cards.forEach(card => {
            card.addEventListener('mouseenter', () => {
                const bgType = card.getAttribute('data-bg');
                ambientBg.style.backgroundImage = bgs[bgType];
            });

            card.addEventListener('mouseleave', () => {
                ambientBg.style.backgroundImage = bgs['default'];
            });
        });
    </script>
</body>
</html>
