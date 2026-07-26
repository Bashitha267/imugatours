<?php
// manage-hotels.php
require_once 'admin/auth.php'; // Gatekeeper: redirects if not admin
require_once 'config.php';

$successMsg = $_SESSION['success_msg'] ?? '';
$errorMsg = $_SESSION['error_msg'] ?? '';
unset($_SESSION['success_msg'], $_SESSION['error_msg']);

// Districts list
$districts = [
    'colombo' => 'Colombo',
    'gampaha' => 'Gampaha',
    'kalutara' => 'Kalutara',
    'kandy' => 'Kandy',
    'matale' => 'Matale',
    'nuwara-eliya' => 'Nuwara Eliya',
    'galle' => 'Galle',
    'matara' => 'Matara',
    'hambantota' => 'Hambantota',
    'jaffna' => 'Jaffna',
    'kilinochchi' => 'Kilinochchi',
    'mannar' => 'Mannar',
    'vavuniya' => 'Vavuniya',
    'mullaitivu' => 'Mullaitivu',
    'trincomalee' => 'Trincomalee',
    'batticaloa' => 'Batticaloa',
    'ampara' => 'Ampara',
    'kurunegala' => 'Kurunegala',
    'puttalam' => 'Puttalam',
    'anuradhapura' => 'Anuradhapura',
    'polonnaruwa' => 'Polonnaruwa',
    'badulla' => 'Badulla',
    'monaragala' => 'Monaragala',
    'ratnapura' => 'Ratnapura',
    'kegalle' => 'Kegalle'
];

// Handle Form Submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    if ($action === 'add') {
        $name = trim($_POST['name'] ?? '');
        $district = trim($_POST['district'] ?? '');
        $location = trim($_POST['location'] ?? '');
        $description = trim($_POST['description'] ?? '');
        $activities = trim($_POST['activities'] ?? '');
        $district_name = $districts[$district] ?? ucfirst($district);
        $hotel_id = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $name)));

        // Image upload handling
        $imagePath = '';
        if (isset($_FILES['image_file']) && $_FILES['image_file']['error'] === UPLOAD_ERR_OK) {
            $fileTmpPath = $_FILES['image_file']['tmp_name'];
            $fileName = $_FILES['image_file']['name'];
            $fileExtension = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
            
            // Validate extension
            $allowedExtensions = ['jpg', 'jpeg', 'png', 'webp', 'gif'];
            if (in_array($fileExtension, $allowedExtensions)) {
                $newFileName = time() . '_' . uniqid() . '.' . $fileExtension;
                $uploadFileDir = __DIR__ . '/uploads/';
                
                if (!is_dir($uploadFileDir)) {
                    mkdir($uploadFileDir, 0755, true);
                }
                
                $dest_path = $uploadFileDir . $newFileName;
                if (move_uploaded_file($fileTmpPath, $dest_path)) {
                    $imagePath = 'uploads/' . $newFileName;
                }
            }
        }

        if (empty($imagePath)) {
            $_SESSION['error_msg'] = 'Failed to upload image. Allowed formats: jpg, jpeg, png, webp, gif.';
        } else {
            try {
                $stmt = $pdo->prepare("
                    INSERT INTO `hotels` (`hotel_id`, `name`, `district`, `district_name`, `location`, `image`, `description`, `activities`, `status`)
                    VALUES (:hotel_id, :name, :district, :district_name, :location, :image, :description, :activities, 1)
                ");
                $stmt->execute([
                    ':hotel_id' => $hotel_id,
                    ':name' => $name,
                    ':district' => $district,
                    ':district_name' => $district_name,
                    ':location' => $location,
                    ':image' => $imagePath,
                    ':description' => $description,
                    ':activities' => $activities
                ]);
                $_SESSION['success_msg'] = 'Hotel added successfully!';
            } catch (PDOException $e) {
                $_SESSION['error_msg'] = 'Error adding hotel: ' . $e->getMessage();
            }
        }
        header('Location: manage-hotels.php');
        exit;
    }

    if ($action === 'edit') {
        $id = intval($_POST['id'] ?? 0);
        $name = trim($_POST['name'] ?? '');
        $district = trim($_POST['district'] ?? '');
        $location = trim($_POST['location'] ?? '');
        $description = trim($_POST['description'] ?? '');
        $activities = trim($_POST['activities'] ?? '');
        $district_name = $districts[$district] ?? ucfirst($district);

        // Check if a new image was uploaded
        $imagePath = '';
        if (isset($_FILES['image_file']) && $_FILES['image_file']['error'] === UPLOAD_ERR_OK) {
            $fileTmpPath = $_FILES['image_file']['tmp_name'];
            $fileName = $_FILES['image_file']['name'];
            $fileExtension = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
            
            $allowedExtensions = ['jpg', 'jpeg', 'png', 'webp', 'gif'];
            if (in_array($fileExtension, $allowedExtensions)) {
                $newFileName = time() . '_' . uniqid() . '.' . $fileExtension;
                $uploadFileDir = __DIR__ . '/uploads/';
                $dest_path = $uploadFileDir . $newFileName;
                if (move_uploaded_file($fileTmpPath, $dest_path)) {
                    $imagePath = 'uploads/' . $newFileName;
                }
            }
        }

        try {
            if (!empty($imagePath)) {
                // Update with new image
                $stmt = $pdo->prepare("
                    UPDATE `hotels`
                    SET `name` = :name, `district` = :district, `district_name` = :district_name, `location` = :location, `image` = :image, `description` = :description, `activities` = :activities
                    WHERE `id` = :id
                ");
                $stmt->execute([
                    ':name' => $name,
                    ':district' => $district,
                    ':district_name' => $district_name,
                    ':location' => $location,
                    ':image' => $imagePath,
                    ':description' => $description,
                    ':activities' => $activities,
                    ':id' => $id
                ]);
            } else {
                // Update without changing image
                $stmt = $pdo->prepare("
                    UPDATE `hotels`
                    SET `name` = :name, `district` = :district, `district_name` = :district_name, `location` = :location, `description` = :description, `activities` = :activities
                    WHERE `id` = :id
                ");
                $stmt->execute([
                    ':name' => $name,
                    ':district' => $district,
                    ':district_name' => $district_name,
                    ':location' => $location,
                    ':description' => $description,
                    ':activities' => $activities,
                    ':id' => $id
                ]);
            }
            $_SESSION['success_msg'] = 'Hotel updated successfully!';
        } catch (PDOException $e) {
            $_SESSION['error_msg'] = 'Error updating hotel: ' . $e->getMessage();
        }
        header('Location: manage-hotels.php');
        exit;
    }

    if ($action === 'delete') {
        $id = intval($_POST['id'] ?? 0);
        try {
            $stmt = $pdo->prepare("DELETE FROM `hotels` WHERE `id` = ?");
            $stmt->execute([$id]);
            $_SESSION['success_msg'] = 'Hotel deleted successfully!';
        } catch (PDOException $e) {
            $_SESSION['error_msg'] = 'Error deleting hotel: ' . $e->getMessage();
        }
        header('Location: manage-hotels.php');
        exit;
    }

    if ($action === 'toggle_hide') {
        $id = intval($_POST['id'] ?? 0);
        $status = intval($_POST['status'] ?? 1);
        $newStatus = $status === 1 ? 0 : 1;
        try {
            $stmt = $pdo->prepare("UPDATE `hotels` SET `status` = ? WHERE `id` = ?");
            $stmt->execute([$newStatus, $id]);
            $_SESSION['success_msg'] = $newStatus === 1 ? 'Hotel is now visible!' : 'Hotel is now hidden!';
        } catch (PDOException $e) {
            $_SESSION['error_msg'] = 'Error changing visibility: ' . $e->getMessage();
        }
        header('Location: manage-hotels.php');
        exit;
    }
}

// Fetch all hotels
try {
    $stmt = $pdo->query("SELECT * FROM `hotels` ORDER BY `id` DESC");
    $hotelsList = $stmt->fetchAll();
} catch (PDOException $e) {
    $hotelsList = [];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Sri Lankan Hotels - Imugaa Tours</title>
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
                        outfit: ['Outfit', 'sans-serif'],
                    }
                }
            }
        }
    </script>
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@400;700;900&family=Outfit:wght@300;400;600;700&family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
        }
        .filter-btn-active {
            background-color: #F26135;
            color: #ffffff;
            border-color: #F26135;
            box-shadow: 0 4px 14px rgba(242, 97, 53, 0.4);
        }
    </style>
</head>
<body class="bg-roamWarm text-roamDark min-h-screen flex flex-col justify-between selection:bg-roamBronze selection:text-white">

    <!-- Toast Notification Container -->
    <div id="toast-container" class="fixed top-24 right-6 z-[120] flex flex-col gap-3 pointer-events-none"></div>

    <!-- Navigation Header -->
    <header class="w-full px-6 py-4 flex justify-between items-center z-50 bg-[#002D35] text-white shadow-lg sticky top-0">
        <div class="flex items-center gap-8">
            <a href="index.php" class="group flex flex-col">
                <span class="font-cinzel text-lg sm:text-xl md:text-2xl font-black tracking-[0.15em] text-white group-hover:text-roamGold transition-colors">IMUGAA TOURS</span>
                <span class="text-[9px] tracking-[0.3em] uppercase text-roamBronze font-bold -mt-1">Sri Lanka Adventures</span>
            </a>
            
            <nav class="hidden md:flex items-center gap-6 text-xs tracking-wider font-bold">
                 <a href="dashboard.php" class="text-white/85 hover:text-roamGold transition-all">PACKAGES</a>
                 <a href="manage-hotels.php" class="text-roamGold border-b border-roamGold pb-1">MANAGE HOTELS</a>
                 <a href="manage-users.php" class="text-white/85 hover:text-roamGold transition-all">MANAGE MEMBERS</a>
             </nav>
        </div>
        
        <div class="flex items-center gap-4 md:gap-6">
            <div class="text-[10px] md:text-xs tracking-wider uppercase font-semibold text-roamGold hidden sm:block">
                Hello, <span class="text-white"><?php echo htmlspecialchars($_SESSION['username']); ?></span> (ADMIN)
            </div>
            <a href="logout.php" class="text-[10px] md:text-xs font-bold tracking-[0.15em] border border-roamBronze rounded-full px-5 py-2 hover:bg-roamBronze hover:text-white transition-all duration-300">
                LOGOUT
            </a>
        </div>
    </header>

    <!-- Main Content -->
    <main class="flex-grow py-12 px-4 md:px-8 max-w-7xl mx-auto w-full">
        
        <!-- Welcome Title & Add Button -->
        <div class="flex flex-col md:flex-row justify-between items-center gap-6 mb-12">
            <div class="text-center md:text-left">
                <span class="text-roamBronze font-extrabold text-[10px] md:text-xs tracking-[0.3em] uppercase block mb-2">HOTELS INVENTORY</span>
                <h1 class="font-cinzel text-3xl md:text-5xl font-black text-roamDark tracking-wide leading-tight">MANAGE HOTELS</h1>
                <div class="w-16 h-1 bg-roamBronze mt-4 rounded-full mx-auto md:mx-0"></div>
            </div>
            <button onclick="openModal('add-hotel-modal')" class="bg-roamBronze hover:bg-roamDark border border-roamBronze text-white hover:text-roamGold rounded-full px-8 py-3.5 text-xs font-bold tracking-wider uppercase shadow-lg hover:shadow-xl transition-all duration-300 transform hover:-translate-y-0.5">
                + Add New Hotel
            </button>
        </div>

        <!-- Filter Panel -->
        <div class="bg-white rounded-3xl p-6 md:p-8 shadow-sm border border-gray-100 mb-12">
            <div class="flex flex-col gap-6">
                <div class="flex flex-col md:flex-row justify-between items-center gap-4">
                    <div class="relative w-full md:w-96">
                        <input type="text" id="hotel-search" onkeyup="searchHotels()" placeholder="Search hotel name, location..." class="w-full bg-roamWarm/50 border border-gray-200 rounded-full px-6 py-3 pl-12 text-xs text-roamDark font-medium focus:outline-none focus:border-roamBronze focus:bg-white transition-all shadow-inner">
                        <span class="absolute left-5 top-3.5 text-gray-400">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                        </span>
                    </div>

                    <!-- Mobile Select filter -->
                    <div class="w-full md:hidden">
                        <select onchange="filterDistrict(this.value)" class="w-full bg-roamWarm border border-gray-200 text-roamDark text-xs font-bold uppercase tracking-wider rounded-full py-3 px-6 focus:outline-none focus:border-roamBronze shadow-sm">
                            <option value="all">All Districts</option>
                            <?php foreach ($districts as $slug => $name): ?>
                                <option value="<?php echo $slug; ?>"><?php echo htmlspecialchars($name); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>

                <!-- Desktop Pills filter -->
                <div class="hidden md:flex flex-wrap gap-2 pt-2 border-t border-gray-100">
                    <button onclick="filterDistrict('all')" id="filter-btn-all" class="district-filter-btn filter-btn-active border border-gray-200 rounded-full px-4 py-1.5 text-[11px] font-bold uppercase tracking-wider transition-all duration-300 hover:border-roamBronze">
                        All Districts
                    </button>
                    <?php foreach ($districts as $slug => $name): ?>
                        <button onclick="filterDistrict('<?php echo $slug; ?>')" id="filter-btn-<?php echo $slug; ?>" class="district-filter-btn border border-gray-200 rounded-full px-4 py-1.5 text-[11px] font-bold uppercase tracking-wider transition-all duration-300 hover:border-roamBronze">
                            <?php echo htmlspecialchars($name); ?>
                        </button>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>

        <!-- Hotels Grid -->
        <div id="hotels-container" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            <?php if (empty($hotelsList)): ?>
                <div class="col-span-full text-center text-gray-500 py-16">
                    No hotels registered. Click Add New Hotel to seed.
                </div>
            <?php else: ?>
                <?php foreach ($hotelsList as $hotel): ?>
                    <div class="hotel-card bg-white rounded-3xl overflow-hidden shadow-sm hover:shadow-xl transition-all duration-500 flex flex-col justify-between group border border-gray-100 <?php echo $hotel['status'] == 0 ? 'opacity-65' : ''; ?>"
                         data-district="<?php echo htmlspecialchars($hotel['district']); ?>"
                         data-title="<?php echo htmlspecialchars(strtolower($hotel['name'])); ?>"
                         data-location="<?php echo htmlspecialchars(strtolower($hotel['location'])); ?>">
                        
                        <div>
                            <div class="h-56 overflow-hidden relative">
                                <img src="<?php echo htmlspecialchars($hotel['image']); ?>" alt="<?php echo htmlspecialchars($hotel['name']); ?>" class="w-full h-full object-cover transition-transform duration-700 ease-out group-hover:scale-105">
                                <div class="absolute inset-0 bg-gradient-to-t from-[#002D35]/80 via-transparent to-transparent"></div>
                                
                                <span class="absolute top-4 left-4 bg-roamBronze text-white text-[9px] font-bold tracking-wider uppercase rounded-full px-3 py-1 shadow-md">
                                    <?php echo htmlspecialchars($hotel['district_name']); ?>
                                </span>

                                <?php if ($hotel['status'] == 0): ?>
                                    <span class="absolute top-4 right-4 bg-gray-500 text-white text-[9px] font-bold tracking-wider uppercase rounded-full px-3 py-1 shadow-md">
                                        HIDDEN
                                    </span>
                                <?php endif; ?>
                            </div>

                            <div class="p-6 md:p-8">
                                <span class="text-roamBronze text-[10px] font-extrabold tracking-wider uppercase block mb-1">
                                    📍 <?php echo htmlspecialchars($hotel['location']); ?>
                                </span>
                                <h3 class="font-cinzel text-lg font-black text-roamDark tracking-wide mb-3">
                                    <?php echo htmlspecialchars($hotel['name']); ?>
                                </h3>
                                <p class="text-xs text-gray-500 leading-relaxed font-light mb-4">
                                    <?php echo htmlspecialchars($hotel['description']); ?>
                                </p>
                                
                                <div class="flex flex-wrap gap-1 mt-2">
                                    <?php 
                                    $acts = array_filter(array_map('trim', explode(',', $hotel['activities'])));
                                    foreach ($acts as $act): 
                                    ?>
                                        <span class="bg-roamWarm border border-gray-200 text-roamDark text-[9px] font-medium px-2 py-0.5 rounded-full">
                                            ✨ <?php echo htmlspecialchars($act); ?>
                                        </span>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                        </div>

                        <!-- Admin Operations -->
                        <div class="p-6 md:p-8 pt-0 mt-auto border-t border-gray-50 flex gap-2">
                            <button onclick="openEditModal(<?php echo htmlspecialchars(json_encode($hotel)); ?>)" class="flex-1 bg-white border border-[#002D35] text-[#002D35] hover:bg-[#002D35] hover:text-white rounded-full py-2.5 text-[10px] font-bold tracking-wider uppercase transition-all duration-300">
                                Edit
                            </button>
                            
                            <!-- Toggle Hide -->
                            <form method="POST" action="manage-hotels.php" onsubmit="return confirmHide(<?php echo $hotel['status']; ?>, '<?php echo addslashes($hotel['name']); ?>')">
                                <input type="hidden" name="action" value="toggle_hide">
                                <input type="hidden" name="id" value="<?php echo $hotel['id']; ?>">
                                <input type="hidden" name="status" value="<?php echo $hotel['status']; ?>">
                                <button type="submit" class="bg-gray-100 border border-gray-300 text-gray-700 hover:bg-gray-200 rounded-full px-4 py-2.5 text-[10px] font-bold tracking-wider uppercase transition-all duration-300">
                                    <?php echo $hotel['status'] == 1 ? 'Hide' : 'Show'; ?>
                                </button>
                            </form>

                            <!-- Delete -->
                            <form method="POST" action="manage-hotels.php" onsubmit="return confirmDelete('<?php echo addslashes($hotel['name']); ?>')">
                                <input type="hidden" name="action" value="delete">
                                <input type="hidden" name="id" value="<?php echo $hotel['id']; ?>">
                                <button type="submit" class="bg-rose-500 border border-rose-500 text-white hover:bg-rose-600 rounded-full px-4 py-2.5 text-[10px] font-bold tracking-wider uppercase transition-all duration-300">
                                    Delete
                                </button>
                            </form>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </main>

    <!-- Modal Add Hotel -->
    <div id="add-hotel-modal" class="fixed inset-0 z-[100] bg-black/60 backdrop-blur-sm hidden items-center justify-center p-6 transition-all duration-300">
        <div class="bg-white rounded-3xl max-w-lg w-full p-8 shadow-2xl relative max-h-[90vh] overflow-y-auto">
            <button onclick="closeModal('add-hotel-modal')" class="absolute top-6 right-6 text-gray-400 hover:text-gray-900 text-xl font-bold">✕</button>
            <span class="text-roamBronze font-extrabold text-[10px] tracking-[0.3em] uppercase block mb-2">HOTELS INVENTORY</span>
            <h2 class="font-cinzel text-xl font-black text-roamDark tracking-wide mb-6">ADD NEW HOTEL</h2>

            <form method="POST" action="manage-hotels.php" enctype="multipart/form-data" class="space-y-4 text-left">
                <input type="hidden" name="action" value="add">

                <div>
                    <label class="block text-[10px] font-bold text-gray-500 tracking-wider uppercase mb-1">Hotel Name</label>
                    <input type="text" name="name" required class="w-full bg-roamWarm/50 border border-gray-200 rounded-xl px-4 py-2.5 text-xs text-roamDark focus:outline-none focus:border-roamBronze transition-all" placeholder="e.g. Cinnamon Citadel">
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-[10px] font-bold text-gray-500 tracking-wider uppercase mb-1">District</label>
                        <select name="district" required class="w-full bg-roamWarm/50 border border-gray-200 rounded-xl px-4 py-2.5 text-xs text-roamDark focus:outline-none focus:border-roamBronze transition-all">
                            <?php foreach ($districts as $slug => $name): ?>
                                <option value="<?php echo $slug; ?>"><?php echo htmlspecialchars($name); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div>
                        <label class="block text-[10px] font-bold text-gray-500 tracking-wider uppercase mb-1">Specific Location</label>
                        <input type="text" name="location" required class="w-full bg-roamWarm/50 border border-gray-200 rounded-xl px-4 py-2.5 text-xs text-roamDark focus:outline-none focus:border-roamBronze transition-all" placeholder="e.g. Kandy Lake, Kandy">
                    </div>
                </div>

                <div>
                    <label class="block text-[10px] font-bold text-gray-500 tracking-wider uppercase mb-1">Upload Image (File)</label>
                    <input type="file" name="image_file" required accept="image/*" class="w-full bg-roamWarm/50 border border-gray-200 rounded-xl px-4 py-2 text-xs text-roamDark focus:outline-none focus:border-roamBronze transition-all">
                </div>

                <div>
                    <label class="block text-[10px] font-bold text-gray-500 tracking-wider uppercase mb-1">Description</label>
                    <textarea name="description" required rows="3" class="w-full bg-roamWarm/50 border border-gray-200 rounded-xl px-4 py-2.5 text-xs text-roamDark focus:outline-none focus:border-roamBronze transition-all" placeholder="Brief summary of the hotel's luxury elements..."></textarea>
                </div>

                <div>
                    <label class="block text-[10px] font-bold text-gray-500 tracking-wider uppercase mb-1">Amenities & Experiences (Comma-Separated)</label>
                    <input type="text" name="activities" required class="w-full bg-roamWarm/50 border border-gray-200 rounded-xl px-4 py-2.5 text-xs text-roamDark focus:outline-none focus:border-roamBronze transition-all" placeholder="e.g. Infinity Pool, Ayurvedic Spa, Tea Estate Tour">
                </div>

                <button type="submit" class="w-full bg-roamBronze text-white hover:bg-[#002D35] rounded-full py-3.5 text-xs font-bold tracking-wider uppercase shadow-md transition-all duration-300 mt-4">
                    Save Hotel
                </button>
            </form>
        </div>
    </div>

    <!-- Modal Edit Hotel -->
    <div id="edit-hotel-modal" class="fixed inset-0 z-[100] bg-black/60 backdrop-blur-sm hidden items-center justify-center p-6 transition-all duration-300">
        <div class="bg-white rounded-3xl max-w-lg w-full p-8 shadow-2xl relative max-h-[90vh] overflow-y-auto">
            <button onclick="closeModal('edit-hotel-modal')" class="absolute top-6 right-6 text-gray-400 hover:text-gray-900 text-xl font-bold">✕</button>
            <span class="text-roamBronze font-extrabold text-[10px] tracking-[0.3em] uppercase block mb-2">HOTELS INVENTORY</span>
            <h2 class="font-cinzel text-xl font-black text-roamDark tracking-wide mb-6">EDIT HOTEL</h2>

            <form method="POST" action="manage-hotels.php" enctype="multipart/form-data" class="space-y-4 text-left">
                <input type="hidden" name="action" value="edit">
                <input type="hidden" name="id" id="edit-id">

                <div>
                    <label class="block text-[10px] font-bold text-gray-500 tracking-wider uppercase mb-1">Hotel Name</label>
                    <input type="text" name="name" id="edit-name" required class="w-full bg-roamWarm/50 border border-gray-200 rounded-xl px-4 py-2.5 text-xs text-roamDark focus:outline-none focus:border-roamBronze transition-all">
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-[10px] font-bold text-gray-500 tracking-wider uppercase mb-1">District</label>
                        <select name="district" id="edit-district" required class="w-full bg-roamWarm/50 border border-gray-200 rounded-xl px-4 py-2.5 text-xs text-roamDark focus:outline-none focus:border-roamBronze transition-all">
                            <?php foreach ($districts as $slug => $name): ?>
                                <option value="<?php echo $slug; ?>"><?php echo htmlspecialchars($name); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div>
                        <label class="block text-[10px] font-bold text-gray-500 tracking-wider uppercase mb-1">Specific Location</label>
                        <input type="text" name="location" id="edit-location" required class="w-full bg-roamWarm/50 border border-gray-200 rounded-xl px-4 py-2.5 text-xs text-roamDark focus:outline-none focus:border-roamBronze transition-all">
                    </div>
                </div>

                <div>
                    <label class="block text-[10px] font-bold text-gray-500 tracking-wider uppercase mb-1">Change Image (File Upload)</label>
                    <input type="file" name="image_file" accept="image/*" class="w-full bg-roamWarm/50 border border-gray-200 rounded-xl px-4 py-2 text-xs text-roamDark focus:outline-none focus:border-roamBronze transition-all">
                    <span class="text-[9px] text-gray-400 mt-1 block">Leave empty to keep existing image.</span>
                </div>

                <div>
                    <label class="block text-[10px] font-bold text-gray-500 tracking-wider uppercase mb-1">Description</label>
                    <textarea name="description" id="edit-description" required rows="3" class="w-full bg-roamWarm/50 border border-gray-200 rounded-xl px-4 py-2.5 text-xs text-roamDark focus:outline-none focus:border-roamBronze transition-all"></textarea>
                </div>

                <div>
                    <label class="block text-[10px] font-bold text-gray-500 tracking-wider uppercase mb-1">Amenities & Experiences (Comma-Separated)</label>
                    <input type="text" name="activities" id="edit-activities" required class="w-full bg-roamWarm/50 border border-gray-200 rounded-xl px-4 py-2.5 text-xs text-roamDark focus:outline-none focus:border-roamBronze transition-all">
                </div>

                <button type="submit" class="w-full bg-roamBronze text-white hover:bg-[#002D35] rounded-full py-3.5 text-xs font-bold tracking-wider uppercase shadow-md transition-all duration-300 mt-4">
                    Update Hotel
                </button>
            </form>
        </div>
    </div>

    <!-- Footer -->
    <footer class="bg-[#002D35] text-white py-12 px-6 mt-12">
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

    <!-- Scripts -->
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

        function openEditModal(hotel) {
            document.getElementById('edit-id').value = hotel.id;
            document.getElementById('edit-name').value = hotel.name;
            document.getElementById('edit-district').value = hotel.district;
            document.getElementById('edit-location').value = hotel.location;
            document.getElementById('edit-description').value = hotel.description;
            document.getElementById('edit-activities').value = hotel.activities;
            
            openModal('edit-hotel-modal');
        }

        // Action confirmations
        function confirmDelete(name) {
            return confirm("⚠️ CRITICAL ACTION: Are you sure you want to PERMANENTLY DELETE '" + name + "'? This operation is irreversible.");
        }

        function confirmHide(currentStatus, name) {
            const action = currentStatus == 1 ? "HIDE" : "SHOW";
            return confirm("Are you sure you want to " + action + " '" + name + "'? " + (currentStatus == 1 ? "It will disappear from the public catalog." : "It will be visible to everyone."));
        }

        // District filter
        let activeDistrict = 'all';
        function filterDistrict(district) {
            activeDistrict = district;

            // Pills active class
            document.querySelectorAll('.district-filter-btn').forEach(btn => {
                btn.classList.remove('filter-btn-active');
            });
            const activeBtn = document.getElementById('filter-btn-' + district);
            if (activeBtn) {
                activeBtn.classList.add('filter-btn-active');
            }

            // Sync with mobile dropdown
            const mobileSelect = document.querySelector('select');
            if (mobileSelect) {
                mobileSelect.value = district;
            }

            applyFilters();
        }

        // Apply search + district filter
        function applyFilters() {
            const query = document.getElementById('hotel-search').value.toLowerCase().trim();
            const cards = document.querySelectorAll('.hotel-card');

            cards.forEach(card => {
                const district = card.getAttribute('data-district');
                const title = card.getAttribute('data-title');
                const location = card.getAttribute('data-location');

                const matchesDistrict = (activeDistrict === 'all' || district === activeDistrict);
                const matchesQuery = !query || title.includes(query) || location.includes(query);

                if (matchesDistrict && matchesQuery) {
                    card.style.display = 'flex';
                } else {
                    card.style.display = 'none';
                }
            });
        }

        function searchHotels() {
            applyFilters();
        }

        // Toast alert builder
        function showToast(message, type = 'success') {
            const container = document.getElementById('toast-container');
            const toast = document.createElement('div');
            
            const bgClass = type === 'success' ? 'bg-emerald-600' : 'bg-rose-600';
            
            toast.className = `flex items-center gap-3 text-white text-xs px-5 py-4 rounded-2xl shadow-xl transition-all duration-500 transform translate-x-12 opacity-0 font-semibold pointer-events-auto ${bgClass}`;
            toast.innerHTML = `
                <span>${type === 'success' ? '✔' : '⚠'}</span>
                <span>${message}</span>
            `;
            
            container.appendChild(toast);
            
            // Trigger animation
            setTimeout(() => {
                toast.classList.remove('translate-x-12', 'opacity-0');
            }, 10);
            
            // Remove after 4s
            setTimeout(() => {
                toast.classList.add('translate-x-12', 'opacity-0');
                setTimeout(() => {
                    toast.remove();
                }, 500);
            }, 4000);
        }

        // Show session toasts from PHP
        <?php if (!empty($successMsg)): ?>
            showToast(<?php echo json_encode($successMsg); ?>, 'success');
        <?php endif; ?>
        <?php if (!empty($errorMsg)): ?>
            showToast(<?php echo json_encode($errorMsg); ?>, 'error');
        <?php endif; ?>
    </script>
</body>
</html>
