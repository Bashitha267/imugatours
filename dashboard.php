<?php
session_start();

// Redirect to login if not logged in
if (!isset($_SESSION['role'])) {
    header('Location: login.php');
    exit;
}

$role = $_SESSION['role'];
$username = $_SESSION['username'];

$packagesFile = 'packages.json';

// Helper function to read packages
function getPackages($file) {
    if (!file_exists($file)) {
        return [];
    }
    return json_decode(file_get_contents($file), true) ?? [];
}

// Helper function to write packages
function savePackages($file, $packages) {
    file_put_contents($file, json_encode(array_values($packages), JSON_PRETTY_PRINT));
}

// Handle Admin POST Actions (CRUD)
if ($role === 'admin' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    $packages = getPackages($packagesFile);

    if ($action === 'add') {
        $title = trim($_POST['title'] ?? '');
        $resort = trim($_POST['resort'] ?? '');
        $duration = trim($_POST['duration'] ?? '');
        $price = trim($_POST['price'] ?? '');
        $image = trim($_POST['image'] ?? '');
        $highlightsInput = trim($_POST['highlights'] ?? '');

        // Convert comma-separated highlights to array
        $highlights = array_filter(array_map('trim', explode(',', $highlightsInput)));

        if (!empty($title)) {
            $newId = 1;
            if (!empty($packages)) {
                $ids = array_column($packages, 'id');
                $newId = max($ids) + 1;
            }

            if (empty($image)) {
                $image = 'https://images.unsplash.com/photo-1514282401047-d79a71a590e8?q=80&w=600&auto=format&fit=crop';
            }

            $packages[] = [
                'id' => $newId,
                'title' => $title,
                'resort' => $resort,
                'duration' => $duration,
                'price' => $price,
                'image' => $image,
                'highlights' => $highlights
            ];

            savePackages($packagesFile, $packages);
            $_SESSION['success_msg'] = 'Package added successfully!';
        }
    } elseif ($action === 'edit') {
        $id = intval($_POST['id'] ?? 0);
        $title = trim($_POST['title'] ?? '');
        $resort = trim($_POST['resort'] ?? '');
        $duration = trim($_POST['duration'] ?? '');
        $price = trim($_POST['price'] ?? '');
        $image = trim($_POST['image'] ?? '');
        $highlightsInput = trim($_POST['highlights'] ?? '');

        $highlights = array_filter(array_map('trim', explode(',', $highlightsInput)));

        foreach ($packages as $key => $pkg) {
            if ($pkg['id'] === $id) {
                $packages[$key]['title'] = $title;
                $packages[$key]['resort'] = $resort;
                $packages[$key]['duration'] = $duration;
                $packages[$key]['price'] = $price;
                if (!empty($image)) {
                    $packages[$key]['image'] = $image;
                }
                $packages[$key]['highlights'] = $highlights;
                break;
            }
        }

        savePackages($packagesFile, $packages);
        $_SESSION['success_msg'] = 'Package updated successfully!';
    } elseif ($action === 'delete') {
        $id = intval($_POST['id'] ?? 0);
        $packages = array_filter($packages, function($pkg) use ($id) {
            return $pkg['id'] !== $id;
        });

        savePackages($packagesFile, $packages);
        $_SESSION['success_msg'] = 'Package deleted successfully!';
    }

    header('Location: dashboard.php');
    exit;
}

// Read packages for display
$packages = getPackages($packagesFile);

$successMsg = $_SESSION['success_msg'] ?? '';
unset($_SESSION['success_msg']);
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
        .card-zoom:hover img {
            transform: scale(1.06);
        }
    </style>
</head>
<body class="bg-roamMint text-roamDark min-h-screen flex flex-col justify-between font-sans">

    <!-- Navigation Header -->
    <header class="w-full p-6 md:p-8 flex justify-between items-center z-50 bg-roamDark text-white shadow-md">
        <a href="index.php" class="group">
            <span class="font-cinzel text-lg sm:text-xl md:text-2xl font-bold tracking-[0.2em] transition-all">IMUGAA TOURS</span>
        </a>
        
        <div class="flex items-center gap-4 md:gap-8">
            <div class="text-[10px] md:text-xs tracking-wider uppercase font-semibold text-roamGold">
                Hello, <?php echo htmlspecialchars($username); ?> (<?php echo strtoupper($role); ?>)
            </div>
            <a href="logout.php" class="text-[10px] md:text-xs tracking-[0.2em] border border-white/30 rounded-full px-4 py-1.5 hover:bg-white hover:text-roamDark transition-all">
                LOGOUT
            </a>
        </div>
    </header>

    <!-- Main Dashboard Body -->
    <main class="flex-grow py-16 px-6 max-w-7xl mx-auto w-full">
        
        <!-- Alerts -->
        <?php if (!empty($successMsg)): ?>
            <div class="bg-emerald-500/10 border border-emerald-500/50 text-emerald-800 text-xs rounded-2xl p-4 mb-8 flex justify-between items-center animate-[fadeIn_0.5s_ease-out]">
                <span><?php echo htmlspecialchars($successMsg); ?></span>
                <button onclick="this.parentElement.remove()" class="hover:text-emerald-950 font-bold">×</button>
            </div>
        <?php endif; ?>

        <!-- Welcome Banner -->
        <div class="text-center mb-16">
            <span class="text-roamGold font-semibold text-xs tracking-[0.3em] uppercase block mb-3">
                <?php echo $role === 'admin' ? 'SYSTEM ADMINISTRATION' : 'EXCLUSIVE TOUR OFFERS'; ?>
            </span>
            <h1 class="font-cinzel text-3xl md:text-5xl font-bold text-roamDark tracking-wide">
                <?php echo $role === 'admin' ? 'MANAGE PACKAGES' : 'CURATED MALDIVES ESCAPES'; ?>
            </h1>
            <div class="w-12 h-[1px] bg-roamTeal mx-auto mt-6"></div>
            
            <?php if ($role === 'admin'): ?>
                <button onclick="openModal('add-modal')" class="mt-8 bg-roamTeal text-white hover:bg-roamDark border border-roamTeal rounded-full px-8 py-3 text-xs font-semibold tracking-wider uppercase shadow-md transition-all">
                    + Add New Package
                </button>
            <?php endif; ?>
        </div>

        <!-- Packages Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            <?php if (empty($packages)): ?>
                <div class="col-span-full text-center text-gray-500 py-12">
                    No packages available. Please contact admin.
                </div>
            <?php else: ?>
                <?php foreach ($packages as $pkg): ?>
                    <div class="bg-white rounded-3xl overflow-hidden shadow-sm hover:shadow-xl transition-all duration-500 flex flex-col justify-between card-zoom group border border-roamTeal/5">
                        <div class="h-64 overflow-hidden relative">
                            <img src="<?php echo htmlspecialchars($pkg['image']); ?>" alt="<?php echo htmlspecialchars($pkg['title']); ?>" class="w-full h-full object-cover transition-transform duration-700 ease-out">
                            <div class="absolute inset-0 bg-gradient-to-t from-roamDark/60 to-transparent"></div>
                            
                            <!-- Price Badge -->
                            <span class="absolute top-4 left-4 bg-roamTeal text-white text-[10px] font-bold tracking-[0.15em] uppercase rounded-full px-3 py-1 shadow-md">
                                $<?php echo number_format($pkg['price']); ?> USD
                            </span>
                            
                            <!-- Duration Badge -->
                            <span class="absolute bottom-4 right-4 text-white text-[10px] font-medium tracking-wide bg-black/40 backdrop-blur-sm rounded-full px-3 py-1">
                                <?php echo htmlspecialchars($pkg['duration']); ?>
                            </span>
                        </div>
                        
                        <div class="p-8 flex-1 flex flex-col justify-between">
                            <div>
                                <span class="text-roamGold text-[10px] font-bold tracking-[0.15em] uppercase block mb-1">
                                    <?php echo htmlspecialchars($pkg['resort']); ?>
                                </span>
                                <h3 class="font-cinzel text-lg font-bold text-roamDark tracking-wider mb-4 group-hover:text-roamTeal transition-colors">
                                    <?php echo htmlspecialchars($pkg['title']); ?>
                                </h3>
                                
                                <ul class="space-y-2 mb-6">
                                    <?php foreach ($pkg['highlights'] as $hl): ?>
                                        <li class="flex items-start gap-2 text-xs text-gray-600 font-light">
                                            <span class="text-roamTeal mt-0.5">✔</span>
                                            <span><?php echo htmlspecialchars($hl); ?></span>
                                        </li>
                                    <?php endforeach; ?>
                                </ul>
                            </div>
                            
                            <!-- Controls -->
                            <div class="pt-4 border-t border-gray-100 flex gap-4">
                                <?php if ($role === 'admin'): ?>
                                    <button onclick="openEditModal(<?php echo htmlspecialchars(json_encode($pkg)); ?>)" class="flex-1 bg-white border border-roamGold text-roamGold hover:bg-roamGold hover:text-white rounded-full py-2.5 text-[10px] font-bold tracking-wider uppercase transition-all">
                                        Edit
                                    </button>
                                    <form method="POST" action="dashboard.php" onsubmit="return confirm('Are you sure you want to delete this package?')" class="flex-1">
                                        <input type="hidden" name="action" value="delete">
                                        <input type="hidden" name="id" value="<?php echo $pkg['id']; ?>">
                                        <button type="submit" class="w-full bg-rose-500 border border-rose-500 text-white hover:bg-rose-600 rounded-full py-2.5 text-[10px] font-bold tracking-wider uppercase transition-all">
                                            Delete
                                        </button>
                                    </form>
                                <?php else: ?>
                                    <button onclick="triggerInquiry('<?php echo addslashes($pkg['title']); ?>')" class="w-full bg-roamTeal border border-roamTeal text-white hover:bg-roamDark hover:border-roamDark rounded-full py-3 text-xs font-bold tracking-wider uppercase transition-all text-center">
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

    <!-- Admin Modals (Add / Edit) -->
    <?php if ($role === 'admin'): ?>
        <!-- Add Modal -->
        <div id="add-modal" class="fixed inset-0 z-[100] bg-black/60 backdrop-blur-sm hidden items-center justify-center p-6 transition-all duration-300">
            <div class="bg-white rounded-3xl max-w-lg w-full p-8 shadow-2xl relative max-h-[90vh] overflow-y-auto">
                <button onclick="closeModal('add-modal')" class="absolute top-6 right-6 text-gray-400 hover:text-gray-900 text-xl font-bold">✕</button>
                
                <span class="text-roamGold font-semibold text-[10px] tracking-[0.3em] uppercase block mb-2">CATALOG SYSTEM</span>
                <h2 class="font-cinzel text-xl font-bold text-roamDark tracking-wide mb-6">ADD TOUR PACKAGE</h2>
                
                <form method="POST" action="dashboard.php" class="space-y-4 text-left">
                    <input type="hidden" name="action" value="add">
                    
                    <div>
                        <label class="block text-[10px] font-bold text-gray-500 tracking-wider uppercase mb-1">Package Title</label>
                        <input type="text" name="title" required class="w-full bg-roamMint/20 border border-gray-200 rounded-xl px-4 py-2.5 text-xs text-roamDark focus:outline-none focus:border-roamTeal transition-all" placeholder="e.g. Ultra Luxury Water Villa Escape">
                    </div>
                    
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-[10px] font-bold text-gray-500 tracking-wider uppercase mb-1">Resort Name</label>
                            <input type="text" name="resort" required class="w-full bg-roamMint/20 border border-gray-200 rounded-xl px-4 py-2.5 text-xs text-roamDark focus:outline-none focus:border-roamTeal transition-all" placeholder="e.g. Soneva Jani">
                        </div>
                        <div>
                            <label class="block text-[10px] font-bold text-gray-500 tracking-wider uppercase mb-1">Duration</label>
                            <input type="text" name="duration" required class="w-full bg-roamMint/20 border border-gray-200 rounded-xl px-4 py-2.5 text-xs text-roamDark focus:outline-none focus:border-roamTeal transition-all" placeholder="e.g. 5 Nights / 6 Days">
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-[10px] font-bold text-gray-500 tracking-wider uppercase mb-1">Price (USD)</label>
                            <input type="number" name="price" required class="w-full bg-roamMint/20 border border-gray-200 rounded-xl px-4 py-2.5 text-xs text-roamDark focus:outline-none focus:border-roamTeal transition-all" placeholder="e.g. 4500">
                        </div>
                        <div>
                            <label class="block text-[10px] font-bold text-gray-500 tracking-wider uppercase mb-1">Image URL</label>
                            <input type="url" name="image" class="w-full bg-roamMint/20 border border-gray-200 rounded-xl px-4 py-2.5 text-xs text-roamDark focus:outline-none focus:border-roamTeal transition-all" placeholder="Leave empty for default">
                        </div>
                    </div>

                    <div>
                        <label class="block text-[10px] font-bold text-gray-500 tracking-wider uppercase mb-1">Highlights (Comma-Separated)</label>
                        <textarea name="highlights" required rows="3" class="w-full bg-roamMint/20 border border-gray-200 rounded-xl px-4 py-2.5 text-xs text-roamDark focus:outline-none focus:border-roamTeal transition-all" placeholder="Overwater Villa, Dolphin Cruise, Candlelight Dinner, Aroma Spa"></textarea>
                    </div>

                    <button type="submit" class="w-full bg-roamTeal text-white hover:bg-roamDark rounded-full py-3.5 text-xs font-semibold tracking-wider uppercase shadow-md transition-all duration-300 mt-4">
                        Save Package
                    </button>
                </form>
            </div>
        </div>

        <!-- Edit Modal -->
        <div id="edit-modal" class="fixed inset-0 z-[100] bg-black/60 backdrop-blur-sm hidden items-center justify-center p-6 transition-all duration-300">
            <div class="bg-white rounded-3xl max-w-lg w-full p-8 shadow-2xl relative max-h-[90vh] overflow-y-auto">
                <button onclick="closeModal('edit-modal')" class="absolute top-6 right-6 text-gray-400 hover:text-gray-900 text-xl font-bold">✕</button>
                
                <span class="text-roamGold font-semibold text-[10px] tracking-[0.3em] uppercase block mb-2">CATALOG SYSTEM</span>
                <h2 class="font-cinzel text-xl font-bold text-roamDark tracking-wide mb-6">EDIT TOUR PACKAGE</h2>
                
                <form method="POST" action="dashboard.php" class="space-y-4 text-left">
                    <input type="hidden" name="action" value="edit">
                    <input type="hidden" name="id" id="edit-id">
                    
                    <div>
                        <label class="block text-[10px] font-bold text-gray-500 tracking-wider uppercase mb-1">Package Title</label>
                        <input type="text" name="title" id="edit-title" required class="w-full bg-roamMint/20 border border-gray-200 rounded-xl px-4 py-2.5 text-xs text-roamDark focus:outline-none focus:border-roamTeal transition-all">
                    </div>
                    
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-[10px] font-bold text-gray-500 tracking-wider uppercase mb-1">Resort Name</label>
                            <input type="text" name="resort" id="edit-resort" required class="w-full bg-roamMint/20 border border-gray-200 rounded-xl px-4 py-2.5 text-xs text-roamDark focus:outline-none focus:border-roamTeal transition-all">
                        </div>
                        <div>
                            <label class="block text-[10px] font-bold text-gray-500 tracking-wider uppercase mb-1">Duration</label>
                            <input type="text" name="duration" id="edit-duration" required class="w-full bg-roamMint/20 border border-gray-200 rounded-xl px-4 py-2.5 text-xs text-roamDark focus:outline-none focus:border-roamTeal transition-all">
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-[10px] font-bold text-gray-500 tracking-wider uppercase mb-1">Price (USD)</label>
                            <input type="number" name="price" id="edit-price" required class="w-full bg-roamMint/20 border border-gray-200 rounded-xl px-4 py-2.5 text-xs text-roamDark focus:outline-none focus:border-roamTeal transition-all">
                        </div>
                        <div>
                            <label class="block text-[10px] font-bold text-gray-500 tracking-wider uppercase mb-1">Image URL</label>
                            <input type="url" name="image" id="edit-image" class="w-full bg-roamMint/20 border border-gray-200 rounded-xl px-4 py-2.5 text-xs text-roamDark focus:outline-none focus:border-roamTeal transition-all" placeholder="Keep current image">
                        </div>
                    </div>

                    <div>
                        <label class="block text-[10px] font-bold text-gray-500 tracking-wider uppercase mb-1">Highlights (Comma-Separated)</label>
                        <textarea name="highlights" id="edit-highlights" required rows="3" class="w-full bg-roamMint/20 border border-gray-200 rounded-xl px-4 py-2.5 text-xs text-roamDark focus:outline-none focus:border-roamTeal transition-all"></textarea>
                    </div>

                    <button type="submit" class="w-full bg-roamTeal text-white hover:bg-roamDark rounded-full py-3.5 text-xs font-semibold tracking-wider uppercase shadow-md transition-all duration-300 mt-4">
                        Update Package
                    </button>
                </form>
            </div>
        </div>
    <?php endif; ?>

    <!-- Footer -->
    <footer class="bg-roamDark text-white py-12 px-6 md:px-12">
        <div class="max-w-7xl mx-auto flex flex-col md:flex-row justify-between items-center gap-6 border-b border-white/10 pb-8">
            <div class="flex flex-col items-center md:items-start">
                <span class="font-cinzel text-xl font-bold tracking-[0.2em]">IMUGAA TOURS</span>
                <span class="text-[9px] tracking-[0.3em] opacity-50 uppercase -mt-1 text-roamGold">Curated Experiences</span>
            </div>
            <div class="text-[10px] text-white/40 font-medium">
                Designed for Luxury Travelers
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
            }
        }

        function closeModal(id) {
            const modal = document.getElementById(id);
            if (modal) {
                modal.classList.remove('flex');
                modal.classList.add('hidden');
            }
        }

        function openEditModal(pkg) {
            document.getElementById('edit-id').value = pkg.id;
            document.getElementById('edit-title').value = pkg.title;
            document.getElementById('edit-resort').value = pkg.resort;
            document.getElementById('edit-duration').value = pkg.duration;
            document.getElementById('edit-price').value = pkg.price;
            document.getElementById('edit-image').value = ''; // Leave blank if not changing
            document.getElementById('edit-highlights').value = pkg.highlights.join(', ');
            
            openModal('edit-modal');
        }

        function triggerInquiry(packageTitle) {
            alert("Thank you for your interest in the package: '" + packageTitle + "'.\n\nRedirecting you to our travel planning designers...");
            window.location.href = 'index.php#contact';
        }
    </script>
</body>
</html>
