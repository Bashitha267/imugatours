<?php
/**
 * Best Hotels in Sri Lanka Data Source
 * Contains top 3 hotels for all 25 administrative districts in Sri Lanka
 */

$hotels = [
    // 1. COLOMBO
    [
        'id' => 'shangri-la-colombo',
        'name' => 'Shangri-La Colombo',
        'district' => 'colombo',
        'district_name' => 'Colombo',
        'location' => 'Galle Face Green, Colombo 02',
        'image' => 'https://images.unsplash.com/photo-1566073771259-6a8506099945?q=80&w=800&auto=format&fit=crop',
        'description' => 'Unparalleled luxury overlooking the Indian Ocean and Galle Face Green. Features state-of-the-art dining and serene Chi Spa treatments.',
        'activities' => ['Oceanfront Infinity Pool', 'Chi Spa Treatments', '7 Signature Restaurants', 'Sunset Rooftop Bar']
    ],
    [
        'id' => 'cinnamon-grand-colombo',
        'name' => 'Cinnamon Grand Colombo',
        'district' => 'colombo',
        'district_name' => 'Colombo',
        'location' => 'Galle Road, Colombo 03',
        'image' => 'https://images.unsplash.com/photo-1582719508461-905c673771fd?q=80&w=800&auto=format&fit=crop',
        'description' => 'An urban haven in the heart of Colombo offering world-class hospitality, lush garden pools, and exceptional dining experiences.',
        'activities' => ['Angsana Spa & Wellness', 'Courtyard Outdoor Pool', 'Seafood Market Dining', 'Fitness & Squash Courts']
    ],
    [
        'id' => 'the-kingsbury-colombo',
        'name' => 'The Kingsbury Colombo',
        'district' => 'colombo',
        'district_name' => 'Colombo',
        'location' => 'Janadhipathi Mawatha, Colombo 01',
        'image' => 'https://images.unsplash.com/photo-1542314831-068cd1dbfeeb?q=80&w=800&auto=format&fit=crop',
        'description' => 'Classic elegance meeting coastal charm. Enjoy panoramic ocean vistas from Sky Lounge and luxurious rooms in the historic port area.',
        'activities' => ['Sky Lounge Rooftop Bar', 'Poolside Deck Bar', 'High Tea Lounge', 'Oceanfront Dining']
    ],

    // 2. GAMPAHA
    [
        'id' => 'the-wallawwa-gampaha',
        'name' => 'The Wallawwa',
        'district' => 'gampaha',
        'district_name' => 'Gampaha',
        'location' => 'Kotugoda, Gampaha',
        'image' => 'https://images.unsplash.com/photo-1571896349842-33c89424de2d?q=80&w=800&auto=format&fit=crop',
        'description' => 'A restored 200-year-old manor house set within acres of tranquil tropical gardens, close to Colombo Airport.',
        'activities' => ['Z Spa Treatments', 'Jungle Garden Pool', 'Organic Farm Dining', 'Croquet Lawn']
    ],
    [
        'id' => 'heritance-negombo-gampaha',
        'name' => 'Heritance Negombo',
        'district' => 'gampaha',
        'district_name' => 'Gampaha',
        'location' => 'Lewis Place, Negombo, Gampaha',
        'image' => 'https://images.unsplash.com/photo-1520250497591-112f2f40a3f4?q=80&w=800&auto=format&fit=crop',
        'description' => 'Vibrant beachfront resort boasting wide coastal views, energetic bars, and relaxing poolside lounges.',
        'activities' => ['Beachfront Swimming Pool', 'Rooftop Lounge Bar', 'Catamaran Sailing', 'Seafood Grill']
    ],
    [
        'id' => 'amagi-aria-gampaha',
        'name' => 'Amagi Aria Lagoon Resort',
        'district' => 'gampaha',
        'district_name' => 'Gampaha',
        'location' => 'Negombo Lagoon, Gampaha',
        'image' => 'https://images.unsplash.com/photo-1540555700478-4be289fbecef?q=80&w=800&auto=format&fit=crop',
        'description' => 'Serene luxury resort overlooking the tranquil waters of Negombo Lagoon, ideal for sunset boat cruises and wellness.',
        'activities' => ['Lagoon View Pool', 'Private Boat Cruises', 'Moya Seafood Restaurant', 'Ayurvedic Spa']
    ],

    // 3. KALUTARA
    [
        'id' => 'anantara-kalutara',
        'name' => 'Anantara Kalutara Resort',
        'district' => 'kalutara',
        'district_name' => 'Kalutara',
        'location' => 'St. Sebastian’s Road, Kalutara',
        'image' => 'https://images.unsplash.com/photo-1618773928121-c32242e63f39?q=80&w=800&auto=format&fit=crop',
        'description' => 'Secluded sanctuary where Kalu River meets the Indian Ocean. Designed by Geoffrey Bawa with dual water vistas.',
        'activities' => ['Dual Ocean & River Pools', 'Anantara Spa', 'Water Sports Center', 'Italian Fine Dining']
    ],
    [
        'id' => 'avani-kalutara',
        'name' => 'Avani Kalutara Resort',
        'district' => 'kalutara',
        'district_name' => 'Kalutara',
        'location' => 'Kalu Ganga Mouth, Kalutara',
        'image' => 'https://images.unsplash.com/photo-1571003123894-1f0594d2b5d9?q=80&w=800&auto=format&fit=crop',
        'description' => 'Contemporary beach resort situated on a scenic lagoon peninsula with coconut palms and golden sands.',
        'activities' => ['Lagoon Kayaking', 'Beach Volleyball', 'Outdoor Pool', 'Pantry Buffet Restaurant']
    ],
    [
        'id' => 'tangerine-beach-kalutara',
        'name' => 'Tangerine Beach Hotel',
        'district' => 'kalutara',
        'district_name' => 'Kalutara',
        'location' => 'Waskaduwa, Kalutara',
        'image' => 'https://images.unsplash.com/photo-1590490360182-c33d57733427?q=80&w=800&auto=format&fit=crop',
        'description' => 'Spacious palm-fringed retreat featuring water gardens, statue fountains, and traditional Sri Lankan warmth.',
        'activities' => ['Ayurvedic Care Center', 'Large Palm Pool', 'Squash & Tennis Courts', 'Suwawaddhana Spa']
    ],

    // 4. KANDY
    [
        'id' => 'earls-regency-kandy',
        'name' => "Earl's Regency Hotel",
        'district' => 'kandy',
        'district_name' => 'Kandy',
        'location' => 'Tennekumbura, Kandy',
        'image' => 'https://images.unsplash.com/photo-1566665797739-1674de7a421a?q=80&w=800&auto=format&fit=crop',
        'description' => 'Nestled amidst lush hills and Mahaweli River, offering regal luxury, Ayurvedic therapy, and proximity to Temple of the Tooth.',
        'activities' => ['Mahaweli River View Pool', 'Luxury Ayurvedic Spa', 'Kandyan Cultural Shows', 'Tennis Courts']
    ],
    [
        'id' => 'grand-kandyan-hotel',
        'name' => 'The Grand Kandyan',
        'district' => 'kandy',
        'district_name' => 'Kandy',
        'location' => 'Peradeniya Road, Kandy',
        'image' => 'https://images.unsplash.com/photo-1584132967334-10e028bd69f7?q=80&w=800&auto=format&fit=crop',
        'description' => 'A 5-star hill capital haven surrounded by mountain ranges. Offers 360-degree skyline views and opulent interior architecture.',
        'activities' => ['360 Mountain View Pool', 'Rooftop Lounge', 'Authentic Kandyan Buffet', 'Fitness Center']
    ],
    [
        'id' => 'santani-wellness-kandy',
        'name' => 'Santani Wellness Kandy',
        'district' => 'kandy',
        'district_name' => 'Kandy',
        'location' => 'Werapitiya, Kandy Hills',
        'image' => 'https://images.unsplash.com/photo-1578683010236-d716f9a3f461?q=80&w=800&auto=format&fit=crop',
        'description' => 'Award-winning eco-wellness resort set in a former tea estate. Dedicated to holistic healing, yoga retreats, and organic dining.',
        'activities' => ['Yoga & Meditation', 'Thermal Salt Baths', 'Forest River Walks', 'Personalized Wellness Packages']
    ],

    // 5. MATALE
    [
        'id' => 'heritance-kandalama-matale',
        'name' => 'Heritance Kandalama',
        'district' => 'matale',
        'district_name' => 'Matale',
        'location' => 'Dambulla / Sigiriya, Matale District',
        'image' => 'https://images.unsplash.com/photo-1596394516093-501ba68a0ba6?q=80&w=800&auto=format&fit=crop',
        'description' => 'Architectural masterpiece draped in natural jungle vines over Kandalama Lake with views of Sigiriya Rock.',
        'activities' => ['Kandalama Lake Kayaking', 'Jungle Eco-Walks', 'Kachchan Infinity Pool', 'Six Senses Spa']
    ],
    [
        'id' => 'water-garden-sigiriya-matale',
        'name' => 'Water Garden Sigiriya',
        'district' => 'matale',
        'district_name' => 'Matale',
        'location' => 'Sigiriya, Matale District',
        'image' => 'https://images.unsplash.com/photo-1584132967334-10e028bd69f7?q=80&w=800&auto=format&fit=crop',
        'description' => 'Enchanting luxury resort surrounded by water canals and lily ponds with framed views of Sigiriya Rock Fortress.',
        'activities' => ['Private Villa Plunge Pools', 'Helicopter Tours', 'Organic Garden Dining', 'Sigiriya Rock Safaris']
    ],
    [
        'id' => 'aliya-resort-matale',
        'name' => 'Aliya Resort & Spa',
        'district' => 'matale',
        'district_name' => 'Matale',
        'location' => 'Audangawa, Matale District',
        'image' => 'https://images.unsplash.com/photo-1571896349842-33c89424de2d?q=80&w=800&auto=format&fit=crop',
        'description' => 'Themed around the Sri Lankan elephant, featuring infinity pools facing Sigiriya Fortress and paddy chalets.',
        'activities' => ['Fortress View Infinity Pool', 'Minneriya Wild Elephant Safari', 'Ayurvedic Healing Center', 'Paddy Dining']
    ],

    // 6. NUWARA ELIYA
    [
        'id' => 'grand-hotel-nuwara-eliya',
        'name' => 'The Grand Hotel Nuwara Eliya',
        'district' => 'nuwara-eliya',
        'district_name' => 'Nuwara Eliya',
        'location' => 'Grand Hotel Road, Nuwara Eliya',
        'image' => 'https://images.unsplash.com/photo-1566665797739-1674de7a421a?q=80&w=800&auto=format&fit=crop',
        'description' => 'Tudor-style British colonial heritage mansion famous for manicured rose gardens, high tea, and fireside lounges.',
        'activities' => ['Traditional Afternoon High Tea', 'Billiards Lounge', 'Temperature Controlled Pool', 'Rose Garden Walk']
    ],
    [
        'id' => 'heritance-tea-factory',
        'name' => 'Heritance Tea Factory',
        'district' => 'nuwara-eliya',
        'district_name' => 'Nuwara Eliya',
        'location' => 'Kandapola, Nuwara Eliya',
        'image' => 'https://images.unsplash.com/photo-1584132967334-10e028bd69f7?q=80&w=800&auto=format&fit=crop',
        'description' => 'Stay in a converted 19th-century tea factory situated 2,000 meters above sea level with tea plucking experiences.',
        'activities' => ['Tea Plucking Experience', 'TCK 668 Carriage Dining', 'Mist Mountain Treks', 'Six Senses Spa']
    ],
    [
        'id' => 'the-golden-ridge-hotel',
        'name' => 'The Golden Ridge Hotel',
        'district' => 'nuwara-eliya',
        'district_name' => 'Nuwara Eliya',
        'location' => 'Boralanda Road, Nuwara Eliya',
        'image' => 'https://images.unsplash.com/photo-1578683010236-d716f9a3f461?q=80&w=800&auto=format&fit=crop',
        'description' => 'Modern 5-star mountain resort perched on high slopes boasting heated indoor pools and tea plantation views.',
        'activities' => ['Heated Indoor Swimming Pool', 'Panoramic Mountain Dining', 'Wine Tasting Lounge', 'Wellness Spa']
    ],

    // 7. GALLE
    [
        'id' => 'amangalla-galle',
        'name' => 'Amangalla',
        'district' => 'galle',
        'district_name' => 'Galle',
        'location' => 'Dutch Fort, Galle',
        'image' => 'https://images.unsplash.com/photo-1618773928121-c32242e63f39?q=80&w=800&auto=format&fit=crop',
        'description' => 'Set inside UNESCO-listed 17th century Dutch Fort. Offers timeless colonial luxury and hydrotherapy baths.',
        'activities' => ['Galle Fort Heritage Walks', 'Hydrotherapy Baths', 'Colonial Verandah Dining', 'Ayurvedic Therapies']
    ],
    [
        'id' => 'jetwing-lighthouse-galle',
        'name' => 'Jetwing Lighthouse',
        'district' => 'galle',
        'district_name' => 'Galle',
        'location' => 'Dadella, Galle Coast',
        'image' => 'https://images.unsplash.com/photo-1571003123894-1f0594d2b5d9?q=80&w=800&auto=format&fit=crop',
        'description' => 'Designed by legendary architect Geoffrey Bawa. Perched on rocky ocean cliffs with sweeping Indian Ocean views.',
        'activities' => ['Cliffside Infinity Pools', 'Ocean Sunset Bar', 'Tennis Court', 'Nihonbashi Japanese Dining']
    ],
    [
        'id' => 'le-grand-galle',
        'name' => 'Le Grand Galle',
        'district' => 'galle',
        'district_name' => 'Galle',
        'location' => 'Park Road, Galle Fort View',
        'image' => 'https://images.unsplash.com/photo-1590490360182-c33d57733427?q=80&w=800&auto=format&fit=crop',
        'description' => 'Unrivaled views of the historic Galle Fort and crashing waves. Features private plunge pool suites.',
        'activities' => ['Plunge Pool Suites', 'Galle Fort Sunset Deck', 'Luxury Spa & Sauna', 'Fine Coastal Dining']
    ],

    // 8. MATARA
    [
        'id' => 'weligama-bay-marriott',
        'name' => 'Weligama Bay Marriott Resort',
        'district' => 'matara',
        'district_name' => 'Matara',
        'location' => 'Weligama Bypass Road, Matara',
        'image' => 'https://images.unsplash.com/photo-1540541338287-41700207dee6?q=80&w=800&auto=format&fit=crop',
        'description' => 'Towering 5-star beachfront resort in Weligama Bay offering panoramic ocean views and world-class surf spots.',
        'activities' => ['Quan Spa', '3 Outdoor Swimming Pools', 'Surf Lessons', 'Big Game Fishing']
    ],
    [
        'id' => 'cape-weligama-matara',
        'name' => 'Cape Weligama',
        'district' => 'matara',
        'district_name' => 'Matara',
        'location' => 'Abimanagama Road, Weligama, Matara',
        'image' => 'https://images.unsplash.com/photo-1512917774080-9991f1c4c750?q=80&w=800&auto=format&fit=crop',
        'description' => 'Cliffside Relais & Châteaux resort perched 40 meters above the Indian Ocean with crescent moon infinity pool.',
        'activities' => ['Crescent Moon Infinity Pool', 'Scuba Diving & Snorkeling', 'Whale Watching Tours', 'Ocean Spa Villas']
    ],
    [
        'id' => 'mirissa-hills-matara',
        'name' => 'Mirissa Hills Resort',
        'district' => 'matara',
        'district_name' => 'Matara',
        'location' => 'Henwale, Mirissa, Matara',
        'image' => 'https://images.unsplash.com/photo-1507525428034-b723cf961d3e?q=80&w=800&auto=format&fit=crop',
        'description' => 'Private estate on a cinnamon hill with 360-degree views over Mirissa coastline and lush rainforest canopy.',
        'activities' => ['Cinnamon Estate Walks', 'Hilltop Pool', 'Whale Excursions', 'Art Gallery Lounge']
    ],

    // 9. HAMBANTOTA
    [
        'id' => 'shangri-la-hambantota',
        'name' => 'Shangri-La Hambantota Golf Resort',
        'district' => 'hambantota',
        'district_name' => 'Hambantota',
        'location' => 'Sittrakala Estate, Hambantota',
        'image' => 'https://images.unsplash.com/photo-1566073771259-6a8506099945?q=80&w=800&auto=format&fit=crop',
        'description' => 'Sri Lanka’s premier golf resort with an 18-hole championship course, CHI Spa, and wild coastal beauty.',
        'activities' => ['18-Hole Golf Course', 'Trapeze & Aquapark', 'Chi Spa', 'Yala Safari Transfers']
    ],
    [
        'id' => 'wild-coast-tented-lodge',
        'name' => 'Wild Coast Tented Lodge',
        'district' => 'hambantota',
        'district_name' => 'Hambantota',
        'location' => 'Yala National Park Boundary, Hambantota',
        'image' => 'https://images.unsplash.com/photo-1540555700478-4be289fbecef?q=80&w=800&auto=format&fit=crop',
        'description' => 'Luxury cocoon safari lodges situated where the wild jungle meets the pristine Indian Ocean at Yala.',
        'activities' => ['Leopard Safari Drives', 'Jungle Cocoon Suites', 'Freeform Pool', 'Sundowner Beach Drinks']
    ],
    [
        'id' => 'anantara-peace-haven-tangalle',
        'name' => 'Anantara Peace Haven Tangalle',
        'district' => 'hambantota',
        'district_name' => 'Hambantota',
        'location' => 'Goyambokka Estate, Tangalle, Hambantota',
        'image' => 'https://images.unsplash.com/photo-1582719508461-905c673771fd?q=80&w=800&auto=format&fit=crop',
        'description' => 'Secluded resort on a rocky outcrop along Sri Lanka’s southern coastline, amid coconut plantations.',
        'activities' => ['Cliffside Wine Cellar', 'Ayurvedic Sanctuary', 'Surfing & Turtle Watching', 'Poolside Villas']
    ],

    // 10. JAFFNA
    [
        'id' => 'jetwing-jaffna',
        'name' => 'Jetwing Jaffna',
        'district' => 'jaffna',
        'district_name' => 'Jaffna',
        'location' => 'Mahatma Gandhi Road, Jaffna',
        'image' => 'https://images.unsplash.com/photo-1542314831-068cd1dbfeeb?q=80&w=800&auto=format&fit=crop',
        'description' => 'Modern 5-star hotel in the heart of Jaffna town, reflecting Northern culture and warm Tamil hospitality.',
        'activities' => ['Sky Lounge City Bar', 'Peninsula Heritage Tours', 'Authentic Jaffna Crab Curry', 'Nallur Temple Visits']
    ],
    [
        'id' => 'fox-resort-jaffna',
        'name' => 'Fox Resort Jaffna',
        'district' => 'jaffna',
        'district_name' => 'Jaffna',
        'location' => 'Kokuvil, Jaffna',
        'image' => 'https://images.unsplash.com/photo-1571896349842-33c89424de2d?q=80&w=800&auto=format&fit=crop',
        'description' => 'Boutique heritage resort set in lush gardens featuring underground art bunkers and Northern cuisine.',
        'activities' => ['Underground Art Bunker Museum', 'Garden Pool', 'Cycling Tours', 'Traditional Culinary Classes']
    ],
    [
        'id' => 'north-gate-jaffna',
        'name' => 'North Gate Hotel Jaffna',
        'district' => 'jaffna',
        'district_name' => 'Jaffna',
        'location' => 'Station Road, Jaffna',
        'image' => 'https://images.unsplash.com/photo-1520250497591-112f2f40a3f4?q=80&w=800&auto=format&fit=crop',
        'description' => 'Upscale contemporary hotel conveniently adjacent to Jaffna Railway Station with rooftop pool views.',
        'activities' => ['Rooftop Pool', 'Fitness Club', 'Multicuisine Restaurant', 'Delft Island Excursions']
    ],

    // 11. KILINOCHCHI
    [
        'id' => 'iranamadu-eco-resort',
        'name' => 'Iranamadu Eco Resort',
        'district' => 'kilinochchi',
        'district_name' => 'Kilinochchi',
        'location' => 'Iranamadu Tank Road, Kilinochchi',
        'image' => 'https://images.unsplash.com/photo-1596394516093-501ba68a0ba6?q=80&w=800&auto=format&fit=crop',
        'description' => 'Tranquil eco-lodge situated near the historic Iranamadu Reservoir with birdwatching and nature trails.',
        'activities' => ['Reservoir Boating', 'Bird Watching Tours', 'Paddy Field Walks', 'Freshwater Fish Grill']
    ],
    [
        'id' => 'kilinochchi-green-hotel',
        'name' => 'Kilinochchi Green Resort',
        'district' => 'kilinochchi',
        'district_name' => 'Kilinochchi',
        'location' => 'A9 Highway, Kilinochchi',
        'image' => 'https://images.unsplash.com/photo-1578683010236-d716f9a3f461?q=80&w=800&auto=format&fit=crop',
        'description' => 'Modern comfort hotel located along the A9 route, perfect for Northern peninsula explorers.',
        'activities' => ['Landscaped Gardens', 'Local Northern Buffet', 'Conference Lounge', 'Sightseeing Transfers']
    ],
    [
        'id' => 'palmyra-haven-kilinochchi',
        'name' => 'Palmyra Haven Resort',
        'district' => 'kilinochchi',
        'district_name' => 'Kilinochchi',
        'location' => 'Kanakarayankulam, Kilinochchi',
        'image' => 'https://images.unsplash.com/photo-1618773928121-c32242e63f39?q=80&w=800&auto=format&fit=crop',
        'description' => 'Peaceful countryside retreat surrounded by palmyra groves and pristine rural landscapes.',
        'activities' => ['Palmyra Craft Tours', 'Outdoor Swimming Pool', 'Traditional Barbecue', 'Bicycle Rentals']
    ],

    // 12. MANNAR
    [
        'id' => 'shell-coast-mannar',
        'name' => 'Shell Coast Resort Mannar',
        'district' => 'mannar',
        'district_name' => 'Mannar',
        'location' => 'Talaimannar Road, Mannar Island',
        'image' => 'https://images.unsplash.com/photo-1571003123894-1f0594d2b5d9?q=80&w=800&auto=format&fit=crop',
        'description' => 'Cozy coastal getaway famous for views of the Adam’s Bridge sandbanks, flamingos, and Baobab trees.',
        'activities' => ['Flamingo Watching Safaris', 'Adam’s Bridge Tours', 'Kitesurfing', 'Fresh Seafood Dining']
    ],
    [
        'id' => 'the-palms-mannar',
        'name' => 'The Palms Hotel Mannar',
        'district' => 'mannar',
        'district_name' => 'Mannar',
        'location' => 'Mannar Town Center',
        'image' => 'https://images.unsplash.com/photo-1590490360182-c33d57733427?q=80&w=800&auto=format&fit=crop',
        'description' => 'Boutique stay offering easy access to historic Portuguese/Dutch Mannar Fort and sacred Madhu Church.',
        'activities' => ['Mannar Fort Walks', 'Baobab Tree Excursions', 'Chirp & Bird Sanctuary Tours', 'Courtyard Pool']
    ],
    [
        'id' => 'baobab-hotel-mannar',
        'name' => 'Baobab Coast Resort',
        'district' => 'mannar',
        'district_name' => 'Mannar',
        'location' => 'Pesalai Beach, Mannar',
        'image' => 'https://images.unsplash.com/photo-1540541338287-41700207dee6?q=80&w=800&auto=format&fit=crop',
        'description' => 'Charming beachside chalets nestled along the serene fishing shores of Pesalai, Mannar.',
        'activities' => ['Pesalai Fishing Experience', 'Kite Boarding', 'Sunset Lagoon Cruises', 'Beach Barbecue']
    ],

    // 13. VAVUNIYA
    [
        'id' => 'hotel-o2-vavuniya',
        'name' => 'Hotel O2 Vavuniya',
        'district' => 'vavuniya',
        'district_name' => 'Vavuniya',
        'location' => 'Kandy Road, Vavuniya',
        'image' => 'https://images.unsplash.com/photo-1512917774080-9991f1c4c750?q=80&w=800&auto=format&fit=crop',
        'description' => 'Top-tier hospitality hotel in Vavuniya offering stylish suites, outdoor pool, and event spaces.',
        'activities' => ['Outdoor Swimming Pool', 'Multicuisine Restaurant', 'Vavuniya Tank Excursions', 'Cocktail Lounge']
    ],
    [
        'id' => 'grand-villa-vavuniya',
        'name' => 'The Grand Villa Vavuniya',
        'district' => 'vavuniya',
        'district_name' => 'Vavuniya',
        'location' => 'Inner Ring Road, Vavuniya',
        'image' => 'https://images.unsplash.com/photo-1507525428034-b723cf961d3e?q=80&w=800&auto=format&fit=crop',
        'description' => 'Quiet villa retreat surrounded by private gardens, offering personalized Northern Sri Lankan meals.',
        'activities' => ['Lush Garden Lounge', 'Archaeological Site Visits', 'Authentic Home Dining', 'Bicycle Tours']
    ],
    [
        'id' => 'thambu-lodge-vavuniya',
        'name' => 'The Thambu Lodge',
        'district' => 'vavuniya',
        'district_name' => 'Vavuniya',
        'location' => 'Station Road, Vavuniya',
        'image' => 'https://images.unsplash.com/photo-1566073771259-6a8506099945?q=80&w=800&auto=format&fit=crop',
        'description' => 'Warm heritage lodge providing comfortable modern rooms and quick access to Northern transit hubs.',
        'activities' => ['Family Dining Room', 'City Sightseeing', 'Car Rental Assistance', 'Free Wi-Fi Lounge']
    ],

    // 14. MULLAITIVU
    [
        'id' => 'mullaitivu-lagoon-resort',
        'name' => 'Mullaitivu Lagoon Resort',
        'district' => 'mullaitivu',
        'district_name' => 'Mullaitivu',
        'location' => 'Lagoon Road, Mullaitivu',
        'image' => 'https://images.unsplash.com/photo-1582719508461-905c673771fd?q=80&w=800&auto=format&fit=crop',
        'description' => 'Serene eco-friendly resort overlooking the calm waters of Nanthikadal Lagoon.',
        'activities' => ['Nanthikadal Lagoon Kayaking', 'Sunset Watch Tower', 'Seafood Barbecue', 'Nature Trails']
    ],
    [
        'id' => 'sea-breeze-mullaitivu',
        'name' => 'Sea Breeze Hotel Mullaitivu',
        'district' => 'mullaitivu',
        'district_name' => 'Mullaitivu',
        'location' => 'Beach Road, Mullaitivu',
        'image' => 'https://images.unsplash.com/photo-1542314831-068cd1dbfeeb?q=80&w=800&auto=format&fit=crop',
        'description' => 'Unspoiled coastal hotel offering pristine ocean breezes, sandy shores, and serene relaxation.',
        'activities' => ['Beach Walks', 'Fresh Catch Seafood', 'Coastal Cycling', 'Sunbathing Deck']
    ],
    [
        'id' => 'maritime-park-mullaitivu',
        'name' => 'Maritime Park Resort',
        'district' => 'mullaitivu',
        'district_name' => 'Mullaitivu',
        'location' => 'Puthukkudiyiruppu, Mullaitivu',
        'image' => 'https://images.unsplash.com/photo-1571896349842-33c89424de2d?q=80&w=800&auto=format&fit=crop',
        'description' => 'Tranquil countryside park resort featuring private chalets and lush green lawns.',
        'activities' => ['Lawn Games', 'Outdoor Buffet', 'Historical Landmark Tours', 'Garden Coffee Lounge']
    ],

    // 15. TRINCOMALEE
    [
        'id' => 'jungle-beach-trincomalee',
        'name' => 'Jungle Beach by Uga Escapes',
        'district' => 'trincomalee',
        'district_name' => 'Trincomalee',
        'location' => 'Kuchchaveli, Trincomalee',
        'image' => 'https://images.unsplash.com/photo-1520250497591-112f2f40a3f4?q=80&w=800&auto=format&fit=crop',
        'description' => 'Ultra-luxury eco-resort nestled between a dense jungle canopy and pristine private beach in Kuchchaveli.',
        'activities' => ['Private Beach Dining', 'Whale & Dolphin Watching', 'Pigeon Island Snorkeling', 'Jungle Spa']
    ],
    [
        'id' => 'trinco-blu-cinnamon',
        'name' => 'Trinco Blu by Cinnamon',
        'district' => 'trincomalee',
        'district_name' => 'Trincomalee',
        'location' => 'Sampalthivu Post, Trincomalee',
        'image' => 'https://images.unsplash.com/photo-1540555700478-4be289fbecef?q=80&w=800&auto=format&fit=crop',
        'description' => 'Retro 70s retro-chic resort on Uppuveli beach, famous for whale watching excursions and oceanfront dining.',
        'activities' => ['Whale Excursion Cruises', 'Crab & Seafood Grill', 'Ocean View Pool', 'Deep Sea Fishing']
    ],
    [
        'id' => 'anilana-nilaveli',
        'name' => 'Anilana Nilaveli',
        'district' => 'trincomalee',
        'district_name' => 'Trincomalee',
        'location' => 'Nilaveli Beach, Trincomalee',
        'image' => 'https://images.unsplash.com/photo-1618773928121-c32242e63f39?q=80&w=800&auto=format&fit=crop',
        'description' => 'Stylish design hotel located directly on Nilaveli Beach facing the clear waters of Pigeon Island.',
        'activities' => ['Pigeon Island Boat Transfers', 'Cascading Swimming Pools', 'Beachside Grill', 'Rooftop Bar']
    ],

    // 16. BATTICALOA
    [
        'id' => 'uga-bay-pasikuda',
        'name' => 'Uga Bay by Uga Escapes',
        'district' => 'batticaloa',
        'district_name' => 'Batticaloa',
        'location' => 'Pasikuda Bay, Batticaloa',
        'image' => 'https://images.unsplash.com/photo-1571003123894-1f0594d2b5d9?q=80&w=800&auto=format&fit=crop',
        'description' => 'Mediterranean-style beach luxury resort set on the shallow turquoise bay of Pasikuda.',
        'activities' => ['Shallow Bay Swimming', 'Underground Spa', 'Jet Skiing & Kayaking', 'Beachfront Dining']
    ],
    [
        'id' => 'sunrise-open-skies-pasikuda',
        'name' => 'Sunrise By Jetwing',
        'district' => 'batticaloa',
        'district_name' => 'Batticaloa',
        'location' => 'Pasikuda Coast, Batticaloa',
        'image' => 'https://images.unsplash.com/photo-1590490360182-c33d57733427?q=80&w=800&auto=format&fit=crop',
        'description' => 'Expansive beach resort featuring one of Sri Lanka’s longest swimming pools overlooking Pasikuda Bay.',
        'activities' => ['100m Infinity Pool', 'Batticaloa Fort Tours', 'Water Skiing', 'Open Air Bar']
    ],
    [
        'id' => 'pasikuda-bay-resort',
        'name' => 'Amaya Beach Pasikudah',
        'district' => 'batticaloa',
        'district_name' => 'Batticaloa',
        'location' => 'National Holiday Resort, Pasikuda',
        'image' => 'https://images.unsplash.com/photo-1566665797739-1674de7a421a?q=80&w=800&auto=format&fit=crop',
        'description' => 'Family-friendly 5-star haven with soft white sands, calm waters, and vibrant kids activities.',
        'activities' => ['Kids Club & Aquapark', 'Sense Spa', 'Windsurfing', 'Reef Snorkeling']
    ],

    // 17. AMPARA
    [
        'id' => 'jetwing-surf-arugambay',
        'name' => 'Jetwing Surf Arugam Bay',
        'district' => 'ampara',
        'district_name' => 'Ampara',
        'location' => 'Pottuvil Point, Arugam Bay, Ampara',
        'image' => 'https://images.unsplash.com/photo-1584132967334-10e028bd69f7?q=80&w=800&auto=format&fit=crop',
        'description' => 'Eco-luxury cabanas crafted from woven palm and bamboo, located near world-famous surf point Arugam Bay.',
        'activities' => ['World Class Surf Breaks', 'Poolside Bar', 'Pottuvil Lagoon Safari', 'Yoga Deck']
    ],
    [
        'id' => 'hideaway-resort-arugambay',
        'name' => 'Hideaway Resort Arugam Bay',
        'district' => 'ampara',
        'district_name' => 'Ampara',
        'location' => 'Main Street, Arugam Bay, Ampara',
        'image' => 'https://images.unsplash.com/photo-1578683010236-d716f9a3f461?q=80&w=800&auto=format&fit=crop',
        'description' => 'Family-run boutique resort nestled in private gardens with organic farm-to-table dining and surf vibe.',
        'activities' => ['Farm-to-Table Dining', 'Surfing Coaching', 'Garden Pool', 'Ayurvedic Massage']
    ],
    [
        'id' => 'pottuvil-lagoon-lodge',
        'name' => 'Pottuvil Eco Lodge',
        'district' => 'ampara',
        'district_name' => 'Ampara',
        'location' => 'Pottuvil Lagoon, Ampara',
        'image' => 'https://images.unsplash.com/photo-1540541338287-41700207dee6?q=80&w=800&auto=format&fit=crop',
        'description' => 'Eco-friendly lodge overlooking Pottuvil Lagoon, home to wild Asian elephants, crocodiles, and migratory birds.',
        'activities' => ['Lagoon Canoe Safari', 'Elephant Spotting', 'Mangrove Kayaking', 'Campfire Dinners']
    ],

    // 18. KURUNEGALA
    [
        'id' => 'kandyan-reach-kurunegala',
        'name' => 'The Kandyan Reach Hotel',
        'district' => 'kurunegala',
        'district_name' => 'Kurunegala',
        'location' => 'Colombo Road, Kurunegala',
        'image' => 'https://images.unsplash.com/photo-1512917774080-9991f1c4c750?q=80&w=800&auto=format&fit=crop',
        'description' => 'Premier hospitality hotel set against the backdrop of Kurunegala’s iconic Ethagala (Elephant Rock).',
        'activities' => ['Ethagala Rock Views', 'Large Outdoor Pool', 'Orchid Banquet Lounge', 'Fine Ceylon Dining']
    ],
    [
        'id' => 'ethugala-ridge-hotel',
        'name' => 'Ethugala Ridge Resort',
        'district' => 'kurunegala',
        'district_name' => 'Kurunegala',
        'location' => 'Circular Road, Kurunegala',
        'image' => 'https://images.unsplash.com/photo-1507525428034-b723cf961d3e?q=80&w=800&auto=format&fit=crop',
        'description' => 'Scenic hilltop hotel overlooking Kurunegala Lake and the rock capital skyline.',
        'activities' => ['Hilltop Skyline Pool', 'Lake View Dining', 'Trekking to Buddha Statue', 'Cocktail Bar']
    ],
    [
        'id' => 'bright-hotel-kurunegala',
        'name' => 'Bright Hotel & Resort',
        'district' => 'kurunegala',
        'district_name' => 'Kurunegala',
        'location' => 'Negombo Road, Kurunegala',
        'image' => 'https://images.unsplash.com/photo-1566073771259-6a8506099945?q=80&w=800&auto=format&fit=crop',
        'description' => 'Comfortable modern hotel providing easy access to Ancient Rock Fortresses and Coconut estates.',
        'activities' => ['Garden Lounge', 'Local Culinary Tours', 'Coconut Estate Excursions', 'Wi-Fi Lounge']
    ],

    // 19. PUTTALAM
    [
        'id' => 'bar-reef-resort-kalpitiya',
        'name' => 'Bar Reef Resort Kalpitiya',
        'district' => 'puttalam',
        'district_name' => 'Puttalam',
        'location' => 'Alankuda Beach, Kalpitiya, Puttalam',
        'image' => 'https://images.unsplash.com/photo-1582719508461-905c673771fd?q=80&w=800&auto=format&fit=crop',
        'description' => 'Rustic luxury eco-lodge on Alankuda Beach, famous for dolphin watching cruises and kitesurfing.',
        'activities' => ['Dolphin Watching Safaris', 'Kitesurfing School', 'Saltwater Pool', 'Beach Cabana Dining']
    ],
    [
        'id' => 'dolphin-beach-resort',
        'name' => 'Dolphin Beach Resort',
        'district' => 'puttalam',
        'district_name' => 'Puttalam',
        'location' => 'Alankuda, Kalpitiya, Puttalam',
        'image' => 'https://images.unsplash.com/photo-1542314831-068cd1dbfeeb?q=80&w=800&auto=format&fit=crop',
        'description' => 'Unique safari-tented beach resort nestled along the pristine coast of Kalpitiya peninsula.',
        'activities' => ['Safari Tents', 'Whale & Dolphin Trips', 'Lagoon Kiteboarding', 'Seafood Grill']
    ],
    [
        'id' => 'kitesurfing-lanka-resort',
        'name' => 'Kitesurfing Lanka Resort',
        'district' => 'puttalam',
        'district_name' => 'Puttalam',
        'location' => 'Kandakuliya, Kalpitiya, Puttalam',
        'image' => 'https://images.unsplash.com/photo-1571896349842-33c89424de2d?q=80&w=800&auto=format&fit=crop',
        'description' => 'World-famous kite spot resort surrounded by palms, flat-water lagoons, and ocean waves.',
        'activities' => ['Pro Kiteboarding Academy', 'Massage & Yoga Studio', 'Beach Campfires', 'Catamaran Tours']
    ],

    // 20. ANURADHAPURA
    [
        'id' => 'ulagalla-by-uga-escapes',
        'name' => 'Ulagalla by Uga Escapes',
        'district' => 'anuradhapura',
        'district_name' => 'Anuradhapura',
        'location' => 'Thirappane, Anuradhapura',
        'image' => 'https://images.unsplash.com/photo-1520250497591-112f2f40a3f4?q=80&w=800&auto=format&fit=crop',
        'description' => '58-acre eco-resort centered around a 150-year-old chieftain mansion with private plunge pool villas.',
        'activities' => ['Private Plunge Pools', 'Horseback Riding', 'Ancient Stupa Cycling', 'Archery & Kayaking']
    ],
    [
        'id' => 'forest-rock-garden',
        'name' => 'The Forest Rock Garden Resort',
        'district' => 'anuradhapura',
        'district_name' => 'Anuradhapura',
        'location' => 'Andarawewa, Anuradhapura',
        'image' => 'https://images.unsplash.com/photo-1540555700478-4be289fbecef?q=80&w=800&auto=format&fit=crop',
        'description' => 'Recreation of an ancient stone city built elevated above the rainforest canopy to preserve wildlife paths.',
        'activities' => ['Elevated Forest Walkways', 'Ayurvedic Wellness', 'Vegetarian Gourmet Dining', 'Meditation Decks']
    ],
    [
        'id' => 'heritage-hotel-anuradhapura',
        'name' => 'Heritage Hotel Anuradhapura',
        'district' => 'anuradhapura',
        'district_name' => 'Anuradhapura',
        'location' => 'Tissa Wewa Reservoir, Anuradhapura',
        'image' => 'https://images.unsplash.com/photo-1618773928121-c32242e63f39?q=80&w=800&auto=format&fit=crop',
        'description' => 'Tranquil resort overlooking historic Tissa Wewa reservoir and sacred ancient ruins.',
        'activities' => ['Tissa Wewa Reservoir Views', 'Sacred City Heritage Tours', 'Outdoor Swimming Pool', 'Bicycle Rentals']
    ],

    // 21. POLONNARUWA
    [
        'id' => 'ekho-lake-house-polonnaruwa',
        'name' => 'EKHO Lake House Polonnaruwa',
        'district' => 'polonnaruwa',
        'district_name' => 'Polonnaruwa',
        'location' => 'Parakrama Samudra, Polonnaruwa',
        'image' => 'https://images.unsplash.com/photo-1571003123894-1f0594d2b5d9?q=80&w=800&auto=format&fit=crop',
        'description' => 'Historic rest house once used by Queen Elizabeth II, set directly on the banks of Parakrama Samudra.',
        'activities' => ['Parakrama Samudra Sunset Views', 'Queen’s Suite High Tea', 'Ancient Kingdom Tours', 'Outdoor Pool']
    ],
    [
        'id' => 'hotel-sudu-araliya',
        'name' => 'Hotel Sudu Araliya',
        'district' => 'polonnaruwa',
        'district_name' => 'Polonnaruwa',
        'location' => 'New Town, Polonnaruwa',
        'image' => 'https://images.unsplash.com/photo-1590490360182-c33d57733427?q=80&w=800&auto=format&fit=crop',
        'description' => 'Spacious 4-star resort overlooking the vast waters of Parakrama Samudra with manicured gardens.',
        'activities' => ['Lake View Infinity Pool', 'Ayurvedic Center', 'Cultural Bicycle Tours', 'Lakefront Dining']
    ],
    [
        'id' => 'wooden-cottage-polonnaruwa',
        'name' => 'The Wooden Cottage Resort',
        'district' => 'polonnaruwa',
        'district_name' => 'Polonnaruwa',
        'location' => 'Hospital Junction, Polonnaruwa',
        'image' => 'https://images.unsplash.com/photo-1566665797739-1674de7a421a?q=80&w=800&auto=format&fit=crop',
        'description' => 'Eco-friendly wooden chalets tucked into a quiet countryside garden near ancient ruins.',
        'activities' => ['Eco Wooden Chalets', 'Organic Garden Meals', 'Bicycle Safari', 'Barbecue Nights']
    ],

    // 22. BADULLA
    [
        'id' => '98-acres-resort-badulla',
        'name' => '98 Acres Resort & Spa',
        'district' => 'badulla',
        'district_name' => 'Badulla',
        'location' => 'Ella, Badulla District',
        'image' => 'https://images.unsplash.com/photo-1540541338287-41700207dee6?q=80&w=800&auto=format&fit=crop',
        'description' => 'Stunning eco-luxury resort built on a scenic 98-acre tea estate directly facing Ella Rock.',
        'activities' => ['Ravana Zip-lining', 'Ella Gap Infinity Pool', 'Helipad Excursions', 'Tea Garden Spa']
    ],
    [
        'id' => 'mountain-heavens-badulla',
        'name' => 'Mountain Heavens Ella',
        'district' => 'badulla',
        'district_name' => 'Badulla',
        'location' => 'Ella, Badulla District',
        'image' => 'https://images.unsplash.com/photo-1507525428034-b723cf961d3e?q=80&w=800&auto=format&fit=crop',
        'description' => 'Boutique hotel perched on mountain edges with infinity pool views straight into the Ella Gap.',
        'activities' => ['Gap View Infinity Pool', 'Sunrise Breakfast Deck', 'Nine Arch Bridge Tours', 'Cocktail Bar']
    ],
    [
        'id' => 'melheim-resort-badulla',
        'name' => 'Melheim Resort & Spa Beragala',
        'district' => 'badulla',
        'district_name' => 'Badulla',
        'location' => 'Beragala, Badulla District',
        'image' => 'https://images.unsplash.com/photo-1512917774080-9991f1c4c750?q=80&w=800&auto=format&fit=crop',
        'description' => 'Perched on the cliff Edge of Haputale mountain range with dramatic valley views and heated pool.',
        'activities' => ['Heated Valley Infinity Pool', 'Haputale Gap Treks', 'Fine Highland Dining', 'Spa Treatments']
    ],

    // 23. MONARAGALA
    [
        'id' => 'gal-oya-lodge-monaragala',
        'name' => 'Gal Oya Lodge',
        'district' => 'monaragala',
        'district_name' => 'Monaragala',
        'location' => 'Gal Oya National Park, Monaragala',
        'image' => 'https://images.unsplash.com/photo-1596394516093-501ba68a0ba6?q=80&w=800&auto=format&fit=crop',
        'description' => 'Unique wildlife lodge offering boat safaris to see swimming wild Asian elephants in Senanayake Samudra.',
        'activities' => ['Boat Safari with Swimming Elephants', 'Vedda Indigenous Tribe Walks', 'Forest Bungalows', 'Jungle Dining']
    ],
    [
        'id' => 'jetwing-yala-monaragala',
        'name' => 'Jetwing Yala',
        'district' => 'monaragala',
        'district_name' => 'Monaragala Boundary',
        'location' => 'Yala Boundary, Monaragala',
        'image' => 'https://images.unsplash.com/photo-1584132967334-10e028bd69f7?q=80&w=800&auto=format&fit=crop',
        'description' => 'Extensive resort combining wilderness adventure with luxury amenities at Yala National Park.',
        'activities' => ['Yala Wildlife Safaris', 'Huge Outdoor Pool', 'Beach Barbecue', 'Dune Dining']
    ],
    [
        'id' => 'kataragama-rest-monaragala',
        'name' => 'Mandara Rosen Kataragama',
        'district' => 'monaragala',
        'district_name' => 'Monaragala',
        'location' => 'Kataragama, Monaragala',
        'image' => 'https://images.unsplash.com/photo-1578683010236-d716f9a3f461?q=80&w=800&auto=format&fit=crop',
        'description' => 'Luxury hotel located near sacred Kataragama Shrine and Yala Block 1 entrance.',
        'activities' => ['Underwater Music Pool', 'Kataragama Temple Visits', 'Wild Safari Drives', 'Ayurveda Spa']
    ],

    // 24. RATNAPURA
    [
        'id' => 'sinharaja-rainforest-eco-lodge',
        'name' => 'Sinharaja Rain Forest Eco Lodge',
        'district' => 'ratnapura',
        'district_name' => 'Ratnapura',
        'location' => 'Enaselwatta, Deniyaya / Ratnapura',
        'image' => 'https://images.unsplash.com/photo-1571896349842-33c89424de2d?q=80&w=800&auto=format&fit=crop',
        'description' => 'Eco-certified chalet lodge set inside UNESCO Sinharaja World Heritage Rainforest canopy.',
        'activities' => ['Sinharaja Rainforest Treks', 'Bird Watching Excursions', 'Natural Waterfall Baths', 'Organic Ceylon Tea']
    ],
    [
        'id' => 'sapphire-holiday-resort',
        'name' => 'Sapphire Holiday Resort',
        'district' => 'ratnapura',
        'district_name' => 'Ratnapura',
        'location' => 'Main Street, Ratnapura',
        'image' => 'https://images.unsplash.com/photo-1520250497591-112f2f40a3f4?q=80&w=800&auto=format&fit=crop',
        'description' => 'Gateway hotel in the City of Gems (Ratnapura) near Sri Pada (Adam’s Peak) trekking routes.',
        'activities' => ['Gem Mine Excursions', 'Adam’s Peak Trekking Transfers', 'Swimming Pool', 'Local Cuisine']
    ],
    [
        'id' => 'rathna-hotel-ratnapura',
        'name' => 'The Rathna Hotel Ratnapura',
        'district' => 'ratnapura',
        'district_name' => 'Ratnapura',
        'location' => 'Colombo Road, Ratnapura',
        'image' => 'https://images.unsplash.com/photo-1540555700478-4be289fbecef?q=80&w=800&auto=format&fit=crop',
        'description' => 'Scenic mountain view hotel offering comfortable accommodation and gem museum visits.',
        'activities' => ['Gem Museum Tours', 'Kalu Ganga Boat Rides', 'Hilltop Dining', 'Garden Lounge']
    ],

    // 25. KEGALLE
    [
        'id' => 'rosendale-manor-pinnawala',
        'name' => 'Rosendale Manor Pinnawala',
        'district' => 'kegalle',
        'district_name' => 'Kegalle',
        'location' => 'Pinnawala, Kegalle',
        'image' => 'https://images.unsplash.com/photo-1618773928121-c32242e63f39?q=80&w=800&auto=format&fit=crop',
        'description' => 'Boutique colonial manor located near Pinnawala Elephant Orphanage along the Ma Oya River.',
        'activities' => ['Ma Oya Elephant Bathing Views', 'Heritage Manor Dining', 'Garden Swimming Pool', 'Spice Garden Walks']
    ],
    [
        'id' => 'elephant-bay-pinnawala',
        'name' => 'Hotel Elephant Bay',
        'district' => 'kegalle',
        'district_name' => 'Kegalle',
        'location' => 'Pinnawala, Kegalle',
        'image' => 'https://images.unsplash.com/photo-1571003123894-1f0594d2b5d9?q=80&w=800&auto=format&fit=crop',
        'description' => 'Perched directly on Ma Oya riverbanks with balcony views of elephants bathing in the river.',
        'activities' => ['Direct Elephant Bathing View', 'Riverfront Pool', 'Open Air Restaurant', 'Souvenir Shopping']
    ],
    [
        'id' => 'maheshi-villa-kegalle',
        'name' => 'Maheshi Villa Kegalle',
        'district' => 'kegalle',
        'district_name' => 'Kegalle',
        'location' => 'Bandaranayake Mawatha, Kegalle',
        'image' => 'https://images.unsplash.com/photo-1590490360182-c33d57733427?q=80&w=800&auto=format&fit=crop',
        'description' => 'Peaceful hillside villa in Kegalle surrounded by rubber plantations and spice gardens.',
        'activities' => ['Spice Plantation Walks', 'Hilltop Sun Deck', 'Ayurvedic Massage', 'Local Curry Feasts']
    ]
];

return $hotels;
