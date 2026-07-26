<?php
session_start();

// Redirect to login if not logged in
if (!isset($_SESSION['role'])) {
    header('Location: login.php');
    exit;
}

$role = $_SESSION['role'];
$username = $_SESSION['username'];

require_once 'config.php';

// Fetch Sri Lankan hotels count if admin
$hotelsCount = 0;
if ($role === 'admin') {
    try {
        $stmt = $pdo->query("SELECT COUNT(*) FROM `hotels`");
        $hotelsCount = $stmt->fetchColumn();
    } catch (PDOException $e) {
        // Fallback or ignore
    }
}

// Handle Admin POST Actions (CRUD)
if ($role === 'admin' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    if ($action === 'add') {
        $destination = trim($_POST['destination'] ?? 'sri-lanka');
        $title = trim($_POST['title'] ?? '');
        $resort = trim($_POST['resort'] ?? '');
        $duration = trim($_POST['duration'] ?? '');
        $price = floatval($_POST['price'] ?? 0);
        $member_price = trim($_POST['member_price'] ?? '');
        if ($member_price === '') {
            $member_price = round($price * 0.90);
        } else {
            $member_price = floatval($member_price);
        }
        $image = trim($_POST['image'] ?? '');
        $category = trim($_POST['category'] ?? 'adventure');
        $highlightsInput = trim($_POST['highlights'] ?? '');

        if (empty($image)) {
            $image = 'https://res.cloudinary.com/dnfbik3if/image/upload/v1782327438/sigiria_i9mige.jpg';
        }
        $pkgId = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $title)));

        if (!empty($title)) {
            try {
                $stmt = $pdo->prepare("INSERT INTO `packages` (`pkg_id`, `destination`, `title`, `resort`, `duration`, `price`, `member_price`, `category`, `image`, `highlights`) VALUES (:pkg_id, :destination, :title, :resort, :duration, :price, :member_price, :category, :image, :highlights)");
                $stmt->execute([
                    ':pkg_id' => $pkgId,
                    ':destination' => $destination,
                    ':title' => $title,
                    ':resort' => $resort,
                    ':duration' => $duration,
                    ':price' => $price,
                    ':member_price' => $member_price,
                    ':category' => $category,
                    ':image' => $image,
                    ':highlights' => $highlightsInput
                ]);
                $_SESSION['success_msg'] = 'Package added successfully!';
            } catch (PDOException $e) {
                $_SESSION['error_msg'] = 'Error adding package: ' . $e->getMessage();
            }
        }
    } elseif ($action === 'edit') {
        $id = intval($_POST['id'] ?? 0);
        $destination = trim($_POST['destination'] ?? 'sri-lanka');
        $title = trim($_POST['title'] ?? '');
        $resort = trim($_POST['resort'] ?? '');
        $duration = trim($_POST['duration'] ?? '');
        $price = floatval($_POST['price'] ?? 0);
        $member_price = floatval($_POST['member_price'] ?? ($price * 0.90));
        $image = trim($_POST['image'] ?? '');
        $category = trim($_POST['category'] ?? 'adventure');
        $highlightsInput = trim($_POST['highlights'] ?? '');

        try {
            if (!empty($image)) {
                $stmt = $pdo->prepare("UPDATE `packages` SET `destination` = :destination, `title` = :title, `resort` = :resort, `duration` = :duration, `price` = :price, `member_price` = :member_price, `category` = :category, `image` = :image, `highlights` = :highlights WHERE `id` = :id");
                $stmt->execute([
                    ':destination' => $destination,
                    ':title' => $title,
                    ':resort' => $resort,
                    ':duration' => $duration,
                    ':price' => $price,
                    ':member_price' => $member_price,
                    ':category' => $category,
                    ':image' => $image,
                    ':highlights' => $highlightsInput,
                    ':id' => $id
                ]);
            } else {
                $stmt = $pdo->prepare("UPDATE `packages` SET `destination` = :destination, `title` = :title, `resort` = :resort, `duration` = :duration, `price` = :price, `member_price` = :member_price, `category` = :category, `highlights` = :highlights WHERE `id` = :id");
                $stmt->execute([
                    ':destination' => $destination,
                    ':title' => $title,
                    ':resort' => $resort,
                    ':duration' => $duration,
                    ':price' => $price,
                    ':member_price' => $member_price,
                    ':category' => $category,
                    ':highlights' => $highlightsInput,
                    ':id' => $id
                ]);
            }
            $_SESSION['success_msg'] = 'Package updated successfully!';
        } catch (PDOException $e) {
            $_SESSION['error_msg'] = 'Error updating package: ' . $e->getMessage();
        }
    } elseif ($action === 'delete') {
        $id = intval($_POST['id'] ?? 0);
        try {
            $stmt = $pdo->prepare("DELETE FROM `packages` WHERE `id` = ?");
            $stmt->execute([$id]);
            $_SESSION['success_msg'] = 'Package deleted successfully!';
        } catch (PDOException $e) {
            $_SESSION['error_msg'] = 'Error deleting package: ' . $e->getMessage();
        }
    }

    header('Location: dashboard.php');
    exit;
}

// Read packages for display from DB
try {
    $stmt = $pdo->query("SELECT * FROM `packages` ORDER BY `id` DESC");
    $dbPackages = $stmt->fetchAll();
    $packages = [];
    foreach ($dbPackages as $pkg) {
        $highlightsArray = array_filter(array_map('trim', explode(',', $pkg['highlights'])));
        $packages[] = [
            'id' => $pkg['id'],
            'pkg_id' => $pkg['pkg_id'],
            'destination' => $pkg['destination'],
            'title' => $pkg['title'],
            'resort' => $pkg['resort'],
            'duration' => $pkg['duration'],
            'price' => $pkg['price'],
            'member_price' => $pkg['member_price'],
            'category' => $pkg['category'],
            'image' => $pkg['image'],
            'highlights' => $highlightsArray
        ];
    }
} catch (PDOException $e) {
    $packages = [];
}

$successMsg = $_SESSION['success_msg'] ?? '';
$errorMsg = $_SESSION['error_msg'] ?? '';
unset($_SESSION['success_msg'], $_SESSION['error_msg']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $role === 'admin' ? 'Admin Dashboard' : 'Tour Packages'; ?> - Imugaa Tours</title>
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        roamWarm: '#F7F7F2',       /* Soft Warm Cream */
                        roamBronze: '#F26135',     /* Vibrant Orange Accent */
                        roamGold: '#D6DE31',       /* Electric Lime Accent */
                        roamDark: '#002D35',       /* Deep Charcoal Teal */
                    },
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'sans-serif'],
                        cinzel: ['Cinzel', 'serif'],
                        syne: ['Syne', 'sans-serif'],
                        outfit: ['Outfit', 'sans-serif'],
                    }
                }
            }
        }
    </script>
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@400;700;900&family=Outfit:wght@300;400;600;700&family=Plus+Jakarta+Sans:wght@300;400;500;600;700&family=Syne:wght@400;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
        }
        .card-zoom:hover img {
            transform: scale(1.06);
        }
        .filter-btn-active {
            background-color: #F26135;
            color: #ffffff;
            border-color: #F26135;
            box-shadow: 0 4px 14px rgba(242, 97, 53, 0.4);
        }
        /* Custom scrollbar */
        ::-webkit-scrollbar {
            width: 8px;
        }
        ::-webkit-scrollbar-track {
            background: #F7F7F2;
        }
        ::-webkit-scrollbar-thumb {
            background: #002D35;
            border-radius: 4px;
        }
        ::-webkit-scrollbar-thumb:hover {
            background: #F26135;
        }
    </style>
</head>
<body class="bg-roamWarm text-roamDark min-h-screen flex flex-col justify-between selection:bg-roamBronze selection:text-white">

    <!-- Navigation Header -->
    <header class="w-full px-6 py-4 flex justify-between items-center z-50 bg-[#002D35] text-white shadow-lg sticky top-0">
        <div class="flex items-center gap-8">
            <a href="index.php" class="group flex flex-col">
                <span class="font-cinzel text-lg sm:text-xl md:text-2xl font-black tracking-[0.15em] text-white group-hover:text-roamGold transition-colors">IMUGAA TOURS</span>
                <span class="text-[9px] tracking-[0.3em] uppercase text-roamBronze font-bold -mt-1">Sri Lanka Adventures</span>
            </a>
            
            <?php if ($role === 'admin'): ?>
                <nav class="hidden md:flex items-center gap-6 text-xs tracking-wider font-bold">
                    <a href="dashboard.php" class="text-roamGold border-b border-roamGold pb-1">PACKAGES</a>
                    <a href="manage-hotels.php" class="text-white/80 hover:text-roamGold transition-all">MANAGE HOTELS</a>
                    <a href="manage-users.php" class="text-white/80 hover:text-roamGold transition-all">MANAGE MEMBERS</a>
                </nav>
            <?php endif; ?>
        </div>
        
        <div class="flex items-center gap-4 md:gap-6">
            <div class="text-[10px] md:text-xs tracking-wider uppercase font-semibold text-roamGold hidden sm:block">
                Hello, <span class="text-white"><?php echo htmlspecialchars($username); ?></span> (<?php echo strtoupper($role); ?>)
            </div>
            <a href="logout.php" class="text-[10px] md:text-xs font-bold tracking-[0.15em] border border-roamBronze rounded-full px-5 py-2 hover:bg-roamBronze hover:text-white transition-all duration-300">
                LOGOUT
            </a>
        </div>
    </header>

    <!-- Main Dashboard Body -->
    <main class="flex-grow py-12 px-4 md:px-8 max-w-7xl mx-auto w-full">
        
        <!-- Alerts -->
        <?php if (!empty($successMsg)): ?>
            <div id="success-alert" class="bg-emerald-500/10 border border-emerald-500/50 text-emerald-800 text-xs md:text-sm rounded-2xl p-4 mb-8 flex justify-between items-center shadow-sm animate-bounce-short">
                <span class="flex items-center gap-2 font-medium">
                    <span class="text-lg">✔</span> <?php echo htmlspecialchars($successMsg); ?>
                </span>
                <button onclick="this.parentElement.remove()" class="hover:text-emerald-950 font-bold text-lg">×</button>
            </div>
        <?php endif; ?>

        <!-- Welcome Banner -->
        <div class="text-center mb-12">
            <span class="text-roamBronze font-extrabold text-[10px] md:text-xs tracking-[0.3em] uppercase block mb-3">
                <?php echo $role === 'admin' ? 'SYSTEM ADMINISTRATION' : 'EXCLUSIVE ACTIVE EXPEDITIONS'; ?>
            </span>
            <h1 class="font-cinzel text-3xl md:text-5xl font-black text-roamDark tracking-wide leading-tight">
                <?php echo $role === 'admin' ? 'MANAGE ALL PACKAGES' : 'CURATED TRAVEL ESCAPES'; ?>
            </h1>
            <div class="w-20 h-1 bg-roamBronze mx-auto mt-6 rounded-full"></div>
            
            <?php if ($role === 'admin'): ?>
                <!-- Stats Summary -->
                <div class="flex justify-center gap-6 mt-8 mb-6">
                    <div class="bg-white rounded-2xl px-6 py-4 shadow-sm border border-gray-150 flex flex-col items-center min-w-[150px]">
                        <span class="text-[9px] font-bold text-gray-400 uppercase tracking-widest">Total Packages</span>
                        <span class="text-2xl font-black text-roamDark mt-1"><?php echo count($packages); ?></span>
                    </div>
                    <div class="bg-white rounded-2xl px-6 py-4 shadow-sm border border-gray-150 flex flex-col items-center min-w-[150px]">
                        <span class="text-[9px] font-bold text-gray-400 uppercase tracking-widest">Sri Lankan Hotels</span>
                        <span class="text-2xl font-black text-roamDark mt-1"><?php echo $hotelsCount; ?></span>
                    </div>
                </div>

                <button onclick="openModal('add-modal')" class="mt-2 bg-roamBronze hover:bg-roamDark border border-roamBronze text-white hover:text-roamGold rounded-full px-8 py-3.5 text-xs font-bold tracking-wider uppercase shadow-lg hover:shadow-xl transition-all duration-300 transform hover:-translate-y-0.5">
                    + Add New Package
                </button>
            <?php endif; ?>
        </div>

        <!-- Filter Controls & Search Box -->
        <div class="bg-white rounded-3xl p-6 md:p-8 shadow-sm border border-gray-100 mb-12">
            <div class="flex flex-col md:flex-row justify-between items-center gap-6">
                <!-- Filter Pills -->
                <div class="flex flex-wrap gap-2.5 justify-center md:justify-start w-full md:w-auto">
                    <button onclick="filterCategory('all')" id="filter-all" class="category-filter-btn filter-btn-active border border-gray-200 rounded-full px-5 py-2 text-xs font-bold uppercase tracking-wider transition-all duration-300 hover:border-roamBronze">
                        All Tours
                    </button>
                    <button onclick="filterCategory('cycling')" id="filter-cycling" class="category-filter-btn border border-gray-200 rounded-full px-5 py-2 text-xs font-bold uppercase tracking-wider transition-all duration-300 hover:border-roamBronze">
                        Cycling
                    </button>
                    <button onclick="filterCategory('hiking')" id="filter-hiking" class="category-filter-btn border border-gray-200 rounded-full px-5 py-2 text-xs font-bold uppercase tracking-wider transition-all duration-300 hover:border-roamBronze">
                        Hiking
                    </button>
                    <button onclick="filterCategory('kayaking')" id="filter-kayaking" class="category-filter-btn border border-gray-200 rounded-full px-5 py-2 text-xs font-bold uppercase tracking-wider transition-all duration-300 hover:border-roamBronze">
                        Kayaking
                    </button>
                    <button onclick="filterCategory('adventure')" id="filter-adventure" class="category-filter-btn border border-gray-200 rounded-full px-5 py-2 text-xs font-bold uppercase tracking-wider transition-all duration-300 hover:border-roamBronze">
                        Adventure
                    </button>
                </div>

                <!-- Search Input -->
                <div class="relative w-full md:w-80">
                    <input type="text" id="package-search" onkeyup="searchPackages()" placeholder="Search packages, features..." class="w-full bg-roamWarm/50 border border-gray-200 rounded-full px-6 py-3 pl-12 text-xs text-roamDark font-medium focus:outline-none focus:border-roamBronze focus:bg-white transition-all shadow-inner">
                    <span class="absolute left-5 top-3.5 text-gray-400">
                        <!-- Search Icon -->
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                    </span>
                </div>
            </div>
        </div>

        <!-- Packages Grid -->
        <div id="packages-container" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            <?php if (empty($packages)): ?>
                <div class="col-span-full text-center text-gray-500 py-16">
                    No packages available. Please contact admin.
                </div>
            <?php else: ?>
                <?php foreach ($packages as $pkg): ?>
                    <div class="package-card bg-white rounded-3xl overflow-hidden shadow-sm hover:shadow-xl transition-all duration-500 flex flex-col justify-between card-zoom group border border-gray-100" 
                         data-category="<?php echo htmlspecialchars($pkg['category'] ?? 'adventure'); ?>" 
                         data-title="<?php echo htmlspecialchars(strtolower($pkg['title'])); ?>" 
                         data-highlights="<?php echo htmlspecialchars(strtolower(implode(' ', $pkg['highlights']))); ?>">
                        
                        <div class="h-64 overflow-hidden relative">
                            <img src="<?php echo htmlspecialchars($pkg['image']); ?>" alt="<?php echo htmlspecialchars($pkg['title']); ?>" class="w-full h-full object-cover transition-transform duration-700 ease-out">
                            <div class="absolute inset-0 bg-gradient-to-t from-[#002D35]/80 via-[#002D35]/15 to-transparent"></div>
                            
                            <!-- Price Badge -->
                             <span class="absolute top-4 left-4 bg-roamBronze text-white text-[10px] font-extrabold tracking-[0.15em] uppercase rounded-full px-4 py-1.5 shadow-md flex gap-2">
                                 <span class="line-through text-white/70">$<?php echo number_format($pkg['price']); ?></span>
                                 <span class="text-roamGold font-black">$<?php echo number_format($pkg['member_price']); ?> USD (Mem)</span>
                             </span>
                            
                            <!-- Destination Badge -->
                            <span class="absolute top-12 left-4 bg-[#002D35] text-white text-[8px] font-extrabold tracking-[0.15em] uppercase rounded-full px-3 py-1 shadow-md opacity-90">
                                📍 <?php echo htmlspecialchars($pkg['destination'] ?? 'sri-lanka'); ?>
                            </span>
                            
                            <!-- Category Badge -->
                            <span class="absolute top-4 right-4 bg-roamGold text-roamDark text-[9px] font-extrabold tracking-[0.2em] uppercase rounded-full px-3 py-1 shadow-sm">
                                <?php echo htmlspecialchars($pkg['category'] ?? 'adventure'); ?>
                            </span>

                            <!-- Duration Badge -->
                            <span class="absolute bottom-4 right-4 text-white text-[10px] font-bold tracking-wide bg-black/45 backdrop-blur-sm rounded-full px-3 py-1">
                                📅 <?php echo htmlspecialchars($pkg['duration']); ?>
                            </span>
                        </div>
                        
                        <div class="p-6 md:p-8 flex-1 flex flex-col justify-between">
                            <div>
                                <span class="text-roamBronze text-[10px] font-extrabold tracking-[0.15em] uppercase block mb-1">
                                    <?php echo htmlspecialchars($pkg['resort']); ?>
                                </span>
                                <h3 class="font-cinzel text-lg font-black text-roamDark tracking-wide mb-4 group-hover:text-roamBronze transition-colors">
                                    <?php echo htmlspecialchars($pkg['title']); ?>
                                </h3>
                                
                                <ul class="space-y-3 mb-6">
                                    <?php foreach ($pkg['highlights'] as $hl): ?>
                                        <li class="flex items-start gap-2 text-xs text-gray-600 font-medium leading-relaxed">
                                            <span class="text-emerald-600 font-bold mt-0.5">✔</span>
                                            <span><?php echo htmlspecialchars($hl); ?></span>
                                        </li>
                                    <?php endforeach; ?>
                                </ul>
                            </div>
                            
                            <!-- Controls -->
                            <div class="pt-5 border-t border-gray-100 flex gap-4">
                                <?php if ($role === 'admin'): ?>
                                    <button onclick="openEditModal(<?php echo htmlspecialchars(json_encode($pkg)); ?>)" class="flex-1 bg-white border border-[#002D35] text-[#002D35] hover:bg-[#002D35] hover:text-white rounded-full py-2.5 text-[10px] font-bold tracking-wider uppercase transition-all duration-300">
                                        Edit
                                    </button>
                                    <form method="POST" action="dashboard.php" onsubmit="return confirm('Are you sure you want to delete this package?')" class="flex-1">
                                        <input type="hidden" name="action" value="delete">
                                        <input type="hidden" name="id" value="<?php echo $pkg['id']; ?>">
                                        <button type="submit" class="w-full bg-rose-500 border border-rose-500 text-white hover:bg-rose-600 rounded-full py-2.5 text-[10px] font-bold tracking-wider uppercase transition-all duration-300">
                                            Delete
                                        </button>
                                    </form>
                                <?php else: ?>
                                    <button onclick="triggerInquiryModal('<?php echo addslashes($pkg['title']); ?>', '<?php echo htmlspecialchars($pkg['duration']); ?>', '<?php echo number_format($role === 'member' ? $pkg['member_price'] : $pkg['price']); ?>')" class="w-full bg-[#002D35] hover:bg-roamBronze border border-[#002D35] hover:border-roamBronze text-white rounded-full py-3.5 text-xs font-extrabold tracking-wider uppercase transition-all duration-300 text-center shadow-md">
                                        Book / Inquire Now
                                    </button>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </main>

    <!-- Inquiry Modal (Member Only) -->
    <div id="inquiry-modal" class="fixed inset-0 z-[100] bg-black/60 backdrop-blur-sm hidden items-center justify-center p-6 transition-all duration-300">
        <div class="bg-white rounded-3xl max-w-lg w-full p-8 shadow-2xl relative max-h-[90vh] overflow-y-auto">
            <button onclick="closeModal('inquiry-modal')" class="absolute top-6 right-6 text-gray-400 hover:text-gray-900 text-xl font-bold">✕</button>
            
            <span class="text-roamBronze font-extrabold text-[10px] tracking-[0.3em] uppercase block mb-2">Sri Lanka Expeditions</span>
            <h2 class="font-cinzel text-2xl font-black text-roamDark tracking-wide mb-2" id="inquiry-package-title">PLAN YOUR TRIP</h2>
            <p class="text-xs text-gray-500 mb-6 font-medium" id="inquiry-package-details"></p>
            
            <form onsubmit="submitInquiryForm(event)" class="space-y-4 text-left">
                <div>
                    <label class="block text-[10px] font-bold text-gray-500 tracking-wider uppercase mb-1">Your Full Name</label>
                    <input type="text" id="inquiry-name" required class="w-full bg-roamWarm/50 border border-gray-200 rounded-xl px-4 py-3 text-xs text-roamDark focus:outline-none focus:border-roamBronze transition-all" placeholder="Enter name">
                </div>
                <div>
                    <label class="block text-[10px] font-bold text-gray-500 tracking-wider uppercase mb-1">Your Email Address</label>
                    <input type="email" id="inquiry-email" required class="w-full bg-roamWarm/50 border border-gray-200 rounded-xl px-4 py-3 text-xs text-roamDark focus:outline-none focus:border-roamBronze transition-all" placeholder="Enter email">
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-[10px] font-bold text-gray-500 tracking-wider uppercase mb-1">Travel Date</label>
                        <input type="date" id="inquiry-date" required class="w-full bg-roamWarm/50 border border-gray-200 rounded-xl px-4 py-3 text-xs text-roamDark focus:outline-none focus:border-roamBronze transition-all">
                    </div>
                    <div>
                        <label class="block text-[10px] font-bold text-gray-500 tracking-wider uppercase mb-1">Guests Count</label>
                        <input type="number" id="inquiry-guests" min="1" max="50" value="2" required class="w-full bg-roamWarm/50 border border-gray-200 rounded-xl px-4 py-3 text-xs text-roamDark focus:outline-none focus:border-roamBronze transition-all">
                    </div>
                </div>
                <div>
                    <label class="block text-[10px] font-bold text-gray-500 tracking-wider uppercase mb-1">Special Requirements</label>
                    <textarea id="inquiry-notes" rows="3" class="w-full bg-roamWarm/50 border border-gray-200 rounded-xl px-4 py-3 text-xs text-roamDark focus:outline-none focus:border-roamBronze transition-all" placeholder="Specify food preferences, cycling experience levels, E-bike upgrades, etc."></textarea>
                </div>

                <button type="submit" class="w-full bg-roamBronze hover:bg-[#002D35] text-white rounded-full py-4 text-xs font-bold tracking-wider uppercase shadow-lg transition-all duration-300 mt-4">
                    Send My Inquiry
                </button>
            </form>
        </div>
    </div>

    <?php if ($role === 'admin'): ?>
        <!-- Add Modal -->
        <div id="add-modal" class="fixed inset-0 z-[100] bg-black/60 backdrop-blur-sm hidden items-center justify-center p-6 transition-all duration-300">
            <div class="bg-white rounded-3xl max-w-lg w-full p-8 shadow-2xl relative max-h-[90vh] overflow-y-auto">
                <button onclick="closeModal('add-modal')" class="absolute top-6 right-6 text-gray-400 hover:text-gray-900 text-xl font-bold">✕</button>
                
                <span class="text-roamBronze font-extrabold text-[10px] tracking-[0.3em] uppercase block mb-2">CATALOG MANAGER</span>
                <h2 class="font-cinzel text-xl font-black text-roamDark tracking-wide mb-6">ADD NEW PACKAGE</h2>
                
                <form method="POST" action="dashboard.php" class="space-y-4 text-left">
                    <input type="hidden" name="action" value="add">
                    
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-[10px] font-bold text-gray-500 tracking-wider uppercase mb-1">Destination</label>
                            <select name="destination" required class="w-full bg-roamWarm/50 border border-gray-200 rounded-xl px-4 py-2.5 text-xs text-roamDark focus:outline-none focus:border-roamBronze transition-all">
                                <option value="sri-lanka">Sri Lanka</option>
                                <!-- <option value="maldives">Maldives</option> -->
                                <option value="india">India</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-[10px] font-bold text-gray-500 tracking-wider uppercase mb-1">Package Title</label>
                            <input type="text" name="title" required class="w-full bg-roamWarm/50 border border-gray-200 rounded-xl px-4 py-2.5 text-xs text-roamDark focus:outline-none focus:border-roamBronze transition-all" placeholder="e.g. Ella & Southern Beach Explorer">
                        </div>
                    </div>
                    
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-[10px] font-bold text-gray-500 tracking-wider uppercase mb-1">Accommodation / Resort</label>
                            <input type="text" name="resort" required class="w-full bg-roamWarm/50 border border-gray-200 rounded-xl px-4 py-2.5 text-xs text-roamDark focus:outline-none focus:border-roamBronze transition-all" placeholder="e.g. 3-Star Hotels & Camps">
                        </div>
                        <div>
                            <label class="block text-[10px] font-bold text-gray-500 tracking-wider uppercase mb-1">Duration</label>
                            <input type="text" name="duration" required class="w-full bg-roamWarm/50 border border-gray-200 rounded-xl px-4 py-2.5 text-xs text-roamDark focus:outline-none focus:border-roamBronze transition-all" placeholder="e.g. 10 Days">
                        </div>
                    </div>

                    <div class="grid grid-cols-4 gap-4">
                        <div>
                            <label class="block text-[10px] font-bold text-gray-500 tracking-wider uppercase mb-1">Price (USD)</label>
                            <input type="number" name="price" required class="w-full bg-roamWarm/50 border border-gray-200 rounded-xl px-4 py-2.5 text-xs text-roamDark focus:outline-none focus:border-roamBronze transition-all" placeholder="e.g. 2900">
                        </div>
                        <div>
                            <label class="block text-[10px] font-bold text-gray-500 tracking-wider uppercase mb-1">Member Price</label>
                            <input type="number" name="member_price" class="w-full bg-roamWarm/50 border border-gray-200 rounded-xl px-4 py-2.5 text-xs text-roamDark focus:outline-none focus:border-roamBronze transition-all" placeholder="e.g. 2610">
                        </div>
                        <div>
                            <label class="block text-[10px] font-bold text-gray-500 tracking-wider uppercase mb-1">Category</label>
                            <select name="category" required class="w-full bg-roamWarm/50 border border-gray-200 rounded-xl px-4 py-2.5 text-xs text-roamDark focus:outline-none focus:border-roamBronze transition-all">
                                <option value="cycling">Cycling</option>
                                <option value="hiking">Hiking</option>
                                <option value="kayaking">Kayaking</option>
                                <option value="adventure">Adventure</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-[10px] font-bold text-gray-500 tracking-wider uppercase mb-1">Image URL</label>
                            <input type="url" name="image" class="w-full bg-roamWarm/50 border border-gray-200 rounded-xl px-4 py-2.5 text-xs text-roamDark focus:outline-none focus:border-roamBronze transition-all" placeholder="Optional URL">
                        </div>
                    </div>

                    <div>
                        <label class="block text-[10px] font-bold text-gray-500 tracking-wider uppercase mb-1">Highlights (Comma-Separated)</label>
                        <textarea name="highlights" required rows="3" class="w-full bg-roamWarm/50 border border-gray-200 rounded-xl px-4 py-2.5 text-xs text-roamDark focus:outline-none focus:border-roamBronze transition-all" placeholder="Enter key items e.g., Cycle 50km daily, Water rafting, Stay in luxury camps"></textarea>
                    </div>

                    <button type="submit" class="w-full bg-roamBronze text-white hover:bg-[#002D35] rounded-full py-3.5 text-xs font-bold tracking-wider uppercase shadow-md transition-all duration-300 mt-4">
                        Save Package
                    </button>
                </form>
            </div>
        </div>

        <!-- Edit Modal -->
        <div id="edit-modal" class="fixed inset-0 z-[100] bg-black/60 backdrop-blur-sm hidden items-center justify-center p-6 transition-all duration-300">
            <div class="bg-white rounded-3xl max-w-lg w-full p-8 shadow-2xl relative max-h-[90vh] overflow-y-auto">
                <button onclick="closeModal('edit-modal')" class="absolute top-6 right-6 text-gray-400 hover:text-gray-900 text-xl font-bold">✕</button>
                
                <span class="text-roamBronze font-extrabold text-[10px] tracking-[0.3em] uppercase block mb-2">CATALOG MANAGER</span>
                <h2 class="font-cinzel text-xl font-black text-roamDark tracking-wide mb-6">EDIT PACKAGE</h2>
                
                <form method="POST" action="dashboard.php" class="space-y-4 text-left">
                    <input type="hidden" name="action" value="edit">
                    <input type="hidden" name="id" id="edit-id">
                    
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-[10px] font-bold text-gray-500 tracking-wider uppercase mb-1">Destination</label>
                            <select name="destination" id="edit-destination" required class="w-full bg-roamWarm/50 border border-gray-200 rounded-xl px-4 py-2.5 text-xs text-roamDark focus:outline-none focus:border-roamBronze transition-all">
                                <option value="sri-lanka">Sri Lanka</option>
                                <!-- <option value="maldives">Maldives</option> -->
                                <option value="india">India</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-[10px] font-bold text-gray-500 tracking-wider uppercase mb-1">Package Title</label>
                            <input type="text" name="title" id="edit-title" required class="w-full bg-roamWarm/50 border border-gray-200 rounded-xl px-4 py-2.5 text-xs text-roamDark focus:outline-none focus:border-roamBronze transition-all">
                        </div>
                    </div>
                    
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-[10px] font-bold text-gray-500 tracking-wider uppercase mb-1">Accommodation / Resort</label>
                            <input type="text" name="resort" id="edit-resort" required class="w-full bg-roamWarm/50 border border-gray-200 rounded-xl px-4 py-2.5 text-xs text-roamDark focus:outline-none focus:border-roamBronze transition-all">
                        </div>
                        <div>
                            <label class="block text-[10px] font-bold text-gray-500 tracking-wider uppercase mb-1">Duration</label>
                            <input type="text" name="duration" id="edit-duration" required class="w-full bg-roamWarm/50 border border-gray-200 rounded-xl px-4 py-2.5 text-xs text-roamDark focus:outline-none focus:border-roamBronze transition-all">
                        </div>
                    </div>

                    <div class="grid grid-cols-4 gap-4">
                        <div>
                            <label class="block text-[10px] font-bold text-gray-500 tracking-wider uppercase mb-1">Price (USD)</label>
                            <input type="number" name="price" id="edit-price" required class="w-full bg-roamWarm/50 border border-gray-200 rounded-xl px-4 py-2.5 text-xs text-roamDark focus:outline-none focus:border-roamBronze transition-all">
                        </div>
                        <div>
                            <label class="block text-[10px] font-bold text-gray-500 tracking-wider uppercase mb-1">Member Price</label>
                            <input type="number" name="member_price" id="edit-member-price" required class="w-full bg-roamWarm/50 border border-gray-200 rounded-xl px-4 py-2.5 text-xs text-roamDark focus:outline-none focus:border-roamBronze transition-all">
                        </div>
                        <div>
                            <label class="block text-[10px] font-bold text-gray-500 tracking-wider uppercase mb-1">Category</label>
                            <select name="category" id="edit-category" required class="w-full bg-roamWarm/50 border border-gray-200 rounded-xl px-4 py-2.5 text-xs text-roamDark focus:outline-none focus:border-roamBronze transition-all">
                                <option value="cycling">Cycling</option>
                                <option value="hiking">Hiking</option>
                                <option value="kayaking">Kayaking</option>
                                <option value="adventure">Adventure</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-[10px] font-bold text-gray-500 tracking-wider uppercase mb-1">Image URL</label>
                            <input type="url" name="image" id="edit-image" class="w-full bg-roamWarm/50 border border-gray-200 rounded-xl px-4 py-2.5 text-xs text-roamDark focus:outline-none focus:border-roamBronze transition-all" placeholder="Keep current image">
                        </div>
                    </div>

                    <div>
                        <label class="block text-[10px] font-bold text-gray-500 tracking-wider uppercase mb-1">Highlights (Comma-Separated)</label>
                        <textarea name="highlights" id="edit-highlights" required rows="3" class="w-full bg-roamWarm/50 border border-gray-200 rounded-xl px-4 py-2.5 text-xs text-roamDark focus:outline-none focus:border-roamBronze transition-all"></textarea>
                    </div>

                    <button type="submit" class="w-full bg-roamBronze text-white hover:bg-[#002D35] rounded-full py-3.5 text-xs font-bold tracking-wider uppercase shadow-md transition-all duration-300 mt-4">
                        Update Package
                    </button>
                </form>
            </div>
        </div>
    <?php endif; ?>

    <!-- Footer -->
    <footer class="bg-[#002D35] text-white py-12 px-6">
        <div class="max-w-7xl mx-auto flex flex-col md:flex-row justify-between items-center gap-6 border-b border-white/10 pb-8">
            <div class="flex flex-col items-center md:items-start">
                <span class="font-cinzel text-xl font-black tracking-[0.15em]">IMUGAA TOURS</span>
                <span class="text-[9px] tracking-[0.3em] uppercase text-roamBronze font-bold -mt-1">Sri Lanka Adventures</span>
            </div>
            <div class="text-[10px] text-white/40 font-semibold tracking-wider">
                EXPLORE. EXPERIENCE. EMBARK.
            </div>
        </div>
        <div class="max-w-7xl mx-auto pt-6 text-center md:text-left text-[10px] text-white/40">
            © <?php echo date("Y"); ?> Imugaa Tours. Proudly Sri Lankan. All Rights Reserved.
        </div>
    </footer>

    <!-- JS Controllers -->
    <script>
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

        function openEditModal(pkg) {
            document.getElementById('edit-id').value = pkg.id;
            document.getElementById('edit-destination').value = pkg.destination || 'sri-lanka';
            document.getElementById('edit-title').value = pkg.title;
            document.getElementById('edit-resort').value = pkg.resort;
            document.getElementById('edit-duration').value = pkg.duration;
            document.getElementById('edit-price').value = pkg.price;
            document.getElementById('edit-member-price').value = pkg.member_price;
            document.getElementById('edit-category').value = pkg.category || 'adventure';
            document.getElementById('edit-image').value = ''; // Leave blank if not changing
            document.getElementById('edit-highlights').value = pkg.highlights.join(', ');
            
            openModal('edit-modal');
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
            
            // Reset form
            event.target.reset();
        }

        // JS Category Filter
        function filterCategory(category) {
            // Update filter button styling
            const buttons = document.querySelectorAll('.category-filter-btn');
            buttons.forEach(btn => btn.classList.remove('filter-btn-active'));
            
            document.getElementById('filter-' + category).classList.add('filter-btn-active');

            // Filter package cards
            const cards = document.querySelectorAll('.package-card');
            cards.forEach(card => {
                const cardCategory = card.getAttribute('data-category');
                if (category === 'all' || cardCategory === category) {
                    card.style.display = 'flex';
                } else {
                    card.style.display = 'none';
                }
            });
            // Clear search field when changing filters
            document.getElementById('package-search').value = '';
        }

        // JS search function
        function searchPackages() {
            const query = document.getElementById('package-search').value.toLowerCase().trim();
            const cards = document.querySelectorAll('.package-card');

            // Reset active filter button back to 'all'
            const buttons = document.querySelectorAll('.category-filter-btn');
            buttons.forEach(btn => btn.classList.remove('filter-btn-active'));
            document.getElementById('filter-all').classList.add('filter-btn-active');

            cards.forEach(card => {
                const title = card.getAttribute('data-title');
                const highlights = card.getAttribute('data-highlights');
                if (title.includes(query) || highlights.includes(query)) {
                    card.style.display = 'flex';
                } else {
                    card.style.display = 'none';
                }
            });
        }
    </script>
</body>
</html>
