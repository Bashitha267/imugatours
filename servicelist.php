<?php
/**
 * servicelist.php
 * ─────────────────────────────────────────────────────────────────
 * Shared service cards data + card HTML template.
 * Included by sri-lanka.php, maldives.php, and india.php.
 * Edit ONCE here — all three pages update automatically.
 * ─────────────────────────────────────────────────────────────────
 */

$servicesList = [
    [
        "title"       => "M.I.C.E",
        "category"    => "corporate",
        "image"       => "https://images.unsplash.com/photo-1511578314322-379afb476865?q=80&w=600&auto=format&fit=crop",
        "badge"       => "FEATURED",
        "badgeColor"  => "bg-roamGold text-roamDark",
        "location"    => "Colombo Hub",
        "description" => "Corporate meetings, incentive travel, conferences, and high-energy retreats."
    ],
    [
        "title"       => "GROUP TOURS",
        "category"    => "leisure",
        "image"       => "https://images.unsplash.com/photo-1539635278303-d4002c07eae3?q=80&w=600&auto=format&fit=crop",
        "badge"       => "POPULAR",
        "badgeColor"  => "bg-roamBronze text-white",
        "location"    => "Global Tours",
        "description" => "Guided social group tours with curated active itineraries for shared adventure."
    ],
    [
        "title"       => "AIR TICKETS",
        "category"    => "essentials",
        "image"       => "https://images.unsplash.com/photo-1436491865332-7a61a109cc05?q=80&w=600&auto=format&fit=crop",
        "badge"       => "BEST PRICE",
        "badgeColor"  => "bg-roamDark text-white",
        "location"    => "Air Desk",
        "description" => "Global airline bookings, corporate routes, and group flight tickets."
    ],
    [
        "title"       => "MEETINGS",
        "category"    => "corporate",
        "image"       => "https://images.unsplash.com/photo-1517245386807-bb43f82c33c4?q=80&w=600&auto=format&fit=crop",
        "badge"       => "PREMIUM",
        "badgeColor"  => "bg-roamDark text-white",
        "location"    => "Meeting Hubs",
        "description" => "Executive boardrooms, high-tech tools, and flawless business session layouts."
    ],
    [
        "title"       => "VIRTUAL MEETINGS",
        "category"    => "corporate",
        "image"       => "https://images.unsplash.com/photo-1616469829581-73993eb86b02?q=80&w=600&auto=format&fit=crop",
        "badge"       => "MODERN",
        "badgeColor"  => "bg-roamGold text-roamDark",
        "location"    => "Digital Hub",
        "description" => "State-of-the-art hybrid setup, live streaming, and remote integration."
    ],
    [
        "title"       => "HOTELS",
        "category"    => "stays",
        "image"       => "https://images.unsplash.com/photo-1566073771259-6a8506099945?q=80&w=600&auto=format&fit=crop",
        "badge"       => "LIMITED OFFER",
        "badgeColor"  => "bg-roamBronze text-white",
        "location"    => "Partner Stays",
        "description" => "Handpicked luxury resorts, social hostels, and boutique hotels globally."
    ],
    [
        "title"       => "INCENTIVE TOURS",
        "category"    => "corporate",
        "image"       => "https://images.unsplash.com/photo-1522202176988-66273c2fd55f?q=80&w=600&auto=format&fit=crop",
        "badge"       => "REWARD",
        "badgeColor"  => "bg-roamDark text-white",
        "location"    => "Corporate Travel",
        "description" => "Exclusive reward packages and motivating travel for high achievers."
    ],
    [
        "title"       => "CUSTOMIZED HOLIDAYS",
        "category"    => "leisure",
        "image"       => "https://images.unsplash.com/photo-1488646953014-85cb44e25828?q=80&w=600&auto=format&fit=crop",
        "badge"       => "EXCLUSIVE",
        "badgeColor"  => "bg-roamGold text-roamDark",
        "location"    => "Bespoke Desk",
        "description" => "Tailor-made travel itineraries crafted around your specific interests."
    ],
    [
        "title"       => "CRUISES",
        "category"    => "stays",
        "image"       => "https://images.unsplash.com/photo-1548574505-5e239809ee19?q=80&w=600&auto=format&fit=crop",
        "badge"       => "BEST VALUE",
        "badgeColor"  => "bg-roamBronze text-white",
        "location"    => "Cruise Desk",
        "description" => "Spectacular oceanic journeys, luxury liners, and scenic charters."
    ],
    [
        "title"       => "CONFERENCES",
        "category"    => "corporate",
        "image"       => "https://images.unsplash.com/photo-1475721027785-f74eccf877e2?q=80&w=600&auto=format&fit=crop",
        "badge"       => "GLOBAL",
        "badgeColor"  => "bg-roamDark text-white",
        "location"    => "Conference Desk",
        "description" => "Large-scale summits, international symposiums, and event planning."
    ],
    [
        "title"       => "EVENTS & EXHIBITIONS",
        "category"    => "corporate",
        "image"       => "https://images.unsplash.com/photo-1492684223066-81342ee5ff30?q=80&w=600&auto=format&fit=crop",
        "badge"       => "SPECTACULAR",
        "badgeColor"  => "bg-roamBronze text-white",
        "location"    => "Venue Desk",
        "description" => "End-to-end design, staging, and coordination of exhibition venues."
    ],
    [
        "title"       => "FAMILY HOLIDAYS",
        "category"    => "leisure",
        "image"       => "https://images.unsplash.com/photo-1502086223501-7ea6ecd79368?q=80&w=600&auto=format&fit=crop",
        "badge"       => "KIDS FREE",
        "badgeColor"  => "bg-roamGold text-roamDark",
        "location"    => "Family Travel",
        "description" => "Memorable, hassle-free vacations designed for kids and adults alike."
    ],
    [
        "title"       => "WEDDINGS",
        "category"    => "leisure",
        "image"       => "https://images.unsplash.com/photo-1519741497674-611481863552?q=80&w=600&auto=format&fit=crop",
        "badge"       => "ROMANTIC",
        "badgeColor"  => "bg-roamBronze text-white",
        "location"    => "Ceremony Desk",
        "description" => "Destination weddings, beautiful beach ceremonies, and planning."
    ],
    [
        "title"       => "STUDENT TOURS",
        "category"    => "leisure",
        "image"       => "https://images.unsplash.com/photo-1523240795612-9a054b0db644?q=80&w=600&auto=format&fit=crop",
        "badge"       => "EDUCATIONAL",
        "badgeColor"  => "bg-roamDark text-white",
        "location"    => "Youth Travel",
        "description" => "Fun, educational, and secure field trips and study tours."
    ],
    [
        "title"       => "VISA SERVICES",
        "category"    => "essentials",
        "image"       => "https://images.unsplash.com/photo-1544016768-982d1554f0b9?q=80&w=600&auto=format&fit=crop",
        "badge"       => "FAST TRACK",
        "badgeColor"  => "bg-roamGold text-roamDark",
        "location"    => "Visa Desk",
        "description" => "Hassle-free visa consultations, document filings, and processing."
    ],
    [
        "title"       => "SIGHTSEEING / EXCURSIONS",
        "category"    => "essentials",
        "image"       => "https://images.unsplash.com/photo-1527631746610-bca00a040d60?q=80&w=600&auto=format&fit=crop",
        "badge"       => "LOCAL VIBE",
        "badgeColor"  => "bg-roamBronze text-white",
        "location"    => "Local Guides",
        "description" => "Day excursions, expert-guided city walks, and heritage sights."
    ],
    [
        "title"       => "RELIGIOUS TOURS",
        "category"    => "leisure",
        "image"       => "https://images.unsplash.com/photo-1548625361-155de6c6f663?q=80&w=600&auto=format&fit=crop",
        "badge"       => "SPIRITUAL",
        "badgeColor"  => "bg-roamDark text-white",
        "location"    => "Pilgrimage Desk",
        "description" => "Spiritual journeys and holy pilgrimages to sacred historical sites."
    ],
    [
        "title"       => "TRAVEL INSURANCE",
        "category"    => "essentials",
        "image"       => "https://images.unsplash.com/photo-1454165804606-c3d57bc86b40?q=80&w=600&auto=format&fit=crop",
        "badge"       => "SECURE",
        "badgeColor"  => "bg-roamDark text-white",
        "location"    => "Travel Care",
        "description" => "Comprehensive travel protection policies for a worry-free trip."
    ],
    [
        "title"       => "CARS & COACHES WORLDWIDE",
        "category"    => "essentials",
        "image"       => "https://images.unsplash.com/photo-1549399542-7e3f8b79c341?q=80&w=600&auto=format&fit=crop",
        "badge"       => "COMFORT",
        "badgeColor"  => "bg-roamBronze text-white",
        "location"    => "Transport Desk",
        "description" => "Self-drive rentals, executive cars, and large group coaches."
    ],
    [
        "title"       => "ENTRANCE TICKETS",
        "category"    => "essentials",
        "image"       => "https://images.unsplash.com/photo-1550137590-7617b6a8cd6e?q=80&w=600&auto=format&fit=crop",
        "badge"       => "SKIP LINE",
        "badgeColor"  => "bg-roamGold text-roamDark",
        "location"    => "Booking Desk",
        "description" => "Instant digital passes to global theme parks and key attractions."
    ],
    [
        "title"       => "INTERNATIONAL RAIL TICKETS",
        "category"    => "essentials",
        "image"       => "https://images.unsplash.com/photo-1474487548417-781cb71495f3?q=80&w=600&auto=format&fit=crop",
        "badge"       => "CONVENIENT",
        "badgeColor"  => "bg-roamDark text-white",
        "location"    => "Rail Desk",
        "description" => "Eurail pass, JR Pass, and major fast train ticketing setups."
    ],
    [
        "title"       => "AIRPORT TRANSFERS",
        "category"    => "essentials",
        "image"       => "https://images.unsplash.com/photo-1569003339405-ea396a5a8a90?q=80&w=600&auto=format&fit=crop",
        "badge"       => "24/7 CALL",
        "badgeColor"  => "bg-roamBronze text-white",
        "location"    => "Transit Desk",
        "description" => "Reliable hotel drop-offs and terminal transfer assistance."
    ],
    [
        "title"       => "FOREX ASSISTANCE",
        "category"    => "essentials",
        "image"       => "https://images.unsplash.com/photo-1502920514313-52581002a659?q=80&w=600&auto=format&fit=crop",
        "badge"       => "BEST RATE",
        "badgeColor"  => "bg-roamGold text-roamDark",
        "location"    => "Exchange Desk",
        "description" => "Foreign currency exchange and multi-currency travel cards."
    ],
    [
        "title"       => "PASSPORT ASSISTANCE",
        "category"    => "essentials",
        "image"       => "https://images.unsplash.com/photo-1593113598332-cd288d649433?q=80&w=600&auto=format&fit=crop",
        "badge"       => "RELIABLE",
        "badgeColor"  => "bg-roamDark text-white",
        "location"    => "Support Desk",
        "description" => "Guidance for passport applications, renewals, and name edits."
    ],
    [
        "title"       => "LUXURY TRAIN JOURNEYS",
        "category"    => "stays",
        "image"       => "https://images.unsplash.com/photo-1519074002996-a69e7ac46a42?q=80&w=600&auto=format&fit=crop",
        "badge"       => "VIP ACCESS",
        "badgeColor"  => "bg-roamBronze text-white",
        "location"    => "Luxury Rail",
        "description" => "Scenic slow-travel rail expeditions in five-star rolling cabins."
    ],
    [
        "title"       => "PALACE ON WHEELS",
        "category"    => "stays",
        "image"       => "https://images.unsplash.com/photo-1524492412937-b28074a5d7da?q=80&w=600&auto=format&fit=crop",
        "badge"       => "ROYAL VIBE",
        "badgeColor"  => "bg-roamGold text-roamDark",
        "location"    => "Heritage Rail",
        "description" => "Enjoy royal treatment aboard India's legendary heritage train."
    ],
    [
        "title"       => "WEEKEND GETAWAYS",
        "category"    => "leisure",
        "image"       => "https://images.unsplash.com/photo-1510312305653-8ed496efae75?q=80&w=600&auto=format&fit=crop",
        "badge"       => "QUICK ESCAPE",
        "badgeColor"  => "bg-roamBronze text-white",
        "location"    => "Weekend Desk",
        "description" => "Short, rejuvenating weekend packages for rapid relaxation."
    ],
];

/* ── Card template ─────────────────────────────────────────────── */
foreach ($servicesList as $svc): ?>
    <div class="service-card-item bg-white rounded-3xl overflow-hidden shadow-[0_8px_30px_rgb(0,0,0,0.04)] border border-roamDark/5 transition-all duration-300 hover:-translate-y-2 hover:shadow-[0_20px_40px_rgba(0,45,53,0.1)] flex flex-col mb-4"
         data-category="<?php echo $svc['category']; ?>">

        <!-- Image Section -->
        <div class="relative overflow-hidden aspect-[1.3] bg-roamWarm">
            <img src="<?php echo $svc['image']; ?>"
                 alt="<?php echo $svc['title']; ?>"
                 class="w-full h-full object-cover transition-transform duration-700 hover:scale-110"
                 loading="lazy">

            <!-- Top Left Badge -->
            <div class="absolute top-4 left-4">
                <span class="<?php echo $svc['badgeColor']; ?> font-bold text-[9px] tracking-wider uppercase py-1 px-3 rounded-full shadow-md">
                    <?php echo $svc['badge']; ?>
                </span>
            </div>

            <!-- Bottom Left Pill (Location) -->
            <div class="absolute bottom-4 left-4 bg-[#E2F3EC] text-[#0A7F49] py-1.5 px-3 rounded-full flex items-center gap-1 shadow-sm border border-[#C6EBDB] text-[10px] font-bold">
                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                          d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                          d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                </svg>
                <?php echo $svc['location']; ?>
            </div>
        </div>

        <!-- Content Section -->
        <div class="p-6 flex-1 flex flex-col justify-between">
            <div class="mb-6">
                <h3 class="font-sans text-base font-black text-roamDark leading-tight mb-2 tracking-tight">
                    <?php echo $svc['title']; ?>
                </h3>
                <p class="text-[11px] md:text-xs text-gray-500 font-medium leading-relaxed">
                    <?php echo $svc['description']; ?>
                </p>
            </div>
            <!-- Action Button -->
            <a href="#contact"
               class="inline-flex items-center justify-between bg-roamDark text-white hover:bg-roamBronze font-bold text-[10px] tracking-wider uppercase py-3 px-5 rounded-xl transition-all duration-300 w-full group">
                <span>Learn More</span>
                <svg class="w-4 h-4 transform group-hover:translate-x-1 transition-transform"
                     fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                          d="M17 8l4 4m0 0l-4 4m4-4H3"></path>
                </svg>
            </a>
        </div>
    </div>
<?php endforeach;
