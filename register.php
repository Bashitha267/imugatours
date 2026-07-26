<?php
session_start();
require_once 'config.php';

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $contact = trim($_POST['contact_number'] ?? '');
    $nic = trim($_POST['nic'] ?? '');
    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');
    
    // Handle Profile Picture upload
    $profilePicPath = null;
    if (isset($_FILES['profile_pic']) && $_FILES['profile_pic']['error'] === UPLOAD_ERR_OK) {
        $fileTmpPath = $_FILES['profile_pic']['tmp_name'];
        $fileName = $_FILES['profile_pic']['name'];
        $fileExtension = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
        
        $allowedExtensions = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
        if (in_array($fileExtension, $allowedExtensions)) {
            $uploadFileDir = 'uploads/';
            if (!is_dir($uploadFileDir)) {
                mkdir($uploadFileDir, 0777, true);
            }
            $newFileName = md5(time() . $fileName) . '.' . $fileExtension;
            $dest_path = $uploadFileDir . $newFileName;
            
            if (move_uploaded_file($fileTmpPath, $dest_path)) {
                $profilePicPath = $dest_path;
            }
        }
    }

    if (!empty($name) && !empty($contact) && !empty($username) && !empty($password)) {
        try {
            // Check if username already exists
            $stmt = $pdo->prepare("SELECT COUNT(*) FROM `users` WHERE `username` = ?");
            $stmt->execute([$username]);
            if ($stmt->fetchColumn() > 0) {
                $error = 'Username is already taken. Please choose another one.';
            } else {
                $hashedPw = password_hash($password, PASSWORD_DEFAULT);
                $stmtInsert = $pdo->prepare("INSERT INTO `users` (`name`, `contact_number`, `nic`, `profile_pic`, `username`, `password`, `role`, `status`) VALUES (?, ?, ?, ?, ?, ?, 'member', 'pending')");
                $stmtInsert->execute([$name, $contact, !empty($nic) ? $nic : null, $profilePicPath, $username, $hashedPw]);
                
                $success = 'Registration successful! Your request is pending admin approval.';
                header('Refresh: 3; URL=login.php');
            }
        } catch (PDOException $e) {
            $error = 'Registration failed: ' . $e->getMessage();
        }
    } else {
        $error = 'Please fill out all required fields.';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Member Registration - Imugaa Tours</title>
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
        .split-login-bg {
            background-image: linear-gradient(rgba(18, 48, 42, 0.4), rgba(18, 48, 42, 0.45)), url('https://images.unsplash.com/photo-1514282401047-d79a71a590e8?q=80&w=1600&auto=format&fit=crop');
            background-size: cover;
            background-position: center;
        }
    </style>
</head>
<body class="split-login-bg min-h-screen flex flex-col justify-between p-6 font-sans">

    <!-- Top Bar -->
    <header class="w-full flex justify-between items-center z-50">
        <div class="flex items-center gap-2 text-white/80 text-[10px] sm:text-xs tracking-wider font-medium">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
            </svg>
            <span><?php echo date('d F Y, l'); ?></span>
        </div>
        <div class="flex items-center gap-2 text-white/80 text-[10px] sm:text-xs tracking-wider font-medium">
            <span class="opacity-75">Languages:</span>
            <span class="inline-flex items-center gap-1.5 font-semibold bg-white/10 rounded-full px-3 py-1 cursor-pointer hover:bg-white/20 transition-all">
                🇺🇸 English
                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
            </span>
        </div>
    </header>

    <!-- Main Container -->
    <main class="flex-grow flex flex-col md:flex-row items-center justify-between max-w-7xl mx-auto w-full py-6 md:py-10 gap-12 z-10">
        
        <!-- Left Side: Luxury Narrative Container -->
        <div class="hidden md:block max-w-lg bg-roamDark/45 backdrop-blur-sm rounded-2xl p-10 border border-white/10 text-white">
            <h2 class="text-3xl lg:text-4xl font-light leading-snug mb-6">
                Register as a Member to enjoy <span class="font-bold text-roamGold font-cinzel block mt-1 tracking-wider">Exclusive Prices</span>
            </h2>
            <div class="w-16 h-[2px] bg-roamGold mb-6"></div>
            <p class="text-xs tracking-widest uppercase opacity-75 font-semibold">Special rates on Sri Lankan Adventures</p>
        </div>

        <!-- Right Side: Registration Card -->
        <div class="bg-white rounded-3xl w-full max-w-lg p-8 md:p-10 shadow-2xl flex flex-col justify-center">
            
            <!-- Logo Section -->
            <div class="mb-6 text-center">
                <a href="index.php" class="inline-block">
                    <h1 class="font-cinzel text-2xl sm:text-3xl font-bold tracking-[0.25em] text-roamDark">JOIN IMUGAA</h1>
                    <div class="h-[2px] w-8 bg-roamGold mx-auto my-2"></div>
                    <p class="text-[9px] tracking-[0.4em] text-gray-400 uppercase font-bold">Member Account</p>
                </a>
            </div>

            <!-- Toast / Message Box -->
            <?php if (!empty($error)): ?>
                <div class="bg-rose-500/10 border border-rose-500/30 text-rose-700 text-xs rounded-xl p-3 mb-4 text-left">
                    <?php echo htmlspecialchars($error); ?>
                </div>
            <?php endif; ?>
            <?php if (!empty($success)): ?>
                <div class="bg-emerald-500/10 border border-emerald-500/30 text-emerald-700 text-xs rounded-xl p-3 mb-4 text-left font-semibold">
                    <?php echo htmlspecialchars($success); ?>
                </div>
            <?php endif; ?>

            <!-- Registration Form -->
            <form method="POST" action="register.php" enctype="multipart/form-data" class="space-y-4 text-left">
                <!-- Full Name -->
                <div>
                    <label class="block text-[10px] font-bold text-gray-500 tracking-wider uppercase mb-1">Full Name *</label>
                    <input type="text" name="name" required class="w-full bg-roamMint/30 border border-gray-200 rounded-xl px-4 py-2.5 text-xs text-roamDark focus:outline-none focus:border-roamTeal transition-all" placeholder="Enter full name">
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <!-- Contact Number -->
                    <div>
                        <label class="block text-[10px] font-bold text-gray-500 tracking-wider uppercase mb-1">Contact Number *</label>
                        <input type="text" name="contact_number" required class="w-full bg-roamMint/30 border border-gray-200 rounded-xl px-4 py-2.5 text-xs text-roamDark focus:outline-none focus:border-roamTeal transition-all" placeholder="e.g. 0771234567">
                    </div>
                    <!-- NIC (Optional) -->
                    <div>
                        <label class="block text-[10px] font-bold text-gray-500 tracking-wider uppercase mb-1">NIC (Optional)</label>
                        <input type="text" name="nic" class="w-full bg-roamMint/30 border border-gray-200 rounded-xl px-4 py-2.5 text-xs text-roamDark focus:outline-none focus:border-roamTeal transition-all" placeholder="e.g. 199912345678">
                    </div>
                </div>

                <!-- Username & Password -->
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-[10px] font-bold text-gray-500 tracking-wider uppercase mb-1">Username *</label>
                        <input type="text" name="username" required class="w-full bg-roamMint/30 border border-gray-200 rounded-xl px-4 py-2.5 text-xs text-roamDark focus:outline-none focus:border-roamTeal transition-all" placeholder="Enter username">
                    </div>
                    <div>
                        <label class="block text-[10px] font-bold text-gray-500 tracking-wider uppercase mb-1">Password *</label>
                        <input type="password" name="password" required class="w-full bg-roamMint/30 border border-gray-200 rounded-xl px-4 py-2.5 text-xs text-roamDark focus:outline-none focus:border-roamTeal transition-all" placeholder="Enter password">
                    </div>
                </div>

                <!-- Profile Pic (Optional) -->
                <div>
                    <label class="block text-[10px] font-bold text-gray-500 tracking-wider uppercase mb-1">Profile Photo (Optional)</label>
                    <input type="file" name="profile_pic" accept="image/*" class="w-full bg-roamMint/30 border border-gray-200 rounded-xl px-4 py-2 text-xs text-roamDark focus:outline-none focus:border-roamTeal transition-all file:mr-4 file:py-1 file:px-3 file:rounded-full file:border-0 file:text-[10px] file:font-semibold file:bg-roamTeal file:text-white hover:file:bg-roamDark file:cursor-pointer">
                </div>

                <!-- Register Button -->
                <button type="submit" class="w-full bg-roamTeal hover:bg-roamDark text-white rounded-full py-3.5 text-xs font-bold tracking-widest uppercase shadow-md transition-all duration-300 mt-2">
                    Create Account
                </button>
            </form>

            <div class="mt-4 text-center">
                <span class="text-[10px] text-gray-400 uppercase tracking-widest">Already have an account?</span>
                <a href="login.php" class="text-[10px] text-roamTeal font-bold uppercase tracking-wider hover:underline ml-1">Login</a>
            </div>
        </div>
    </main>

    <!-- Bottom Bar -->
    <footer class="w-full flex flex-col sm:flex-row justify-between items-center gap-3 z-50 text-[10px] sm:text-xs">
        <a href="#" class="flex items-center gap-2 text-white/80 hover:text-roamGold tracking-wider transition-colors">
            <span>Instagram</span>
        </a>
        <div class="flex items-center gap-4 text-white/60 tracking-wider">
            <a href="#" class="hover:text-white transition-colors">Privacy Policy</a>
        </div>
    </footer>

</body>
</html>
