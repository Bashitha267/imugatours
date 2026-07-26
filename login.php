<?php
session_start();
require_once 'config.php';

// If already logged in, redirect
if (isset($_SESSION['role'])) {
    if ($_SESSION['role'] === 'admin') {
        header('Location: dashboard.php');
    } else {
        header('Location: sri-lanka.php');
    }
    exit;
}

$error = '';
$username = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');

    if (!empty($username) && !empty($password)) {
        try {
            $stmt = $pdo->prepare("SELECT * FROM `users` WHERE `username` = ?");
            $stmt->execute([$username]);
            $user = $stmt->fetch();

            if ($user && password_verify($password, $user['password'])) {
                if (isset($user['status']) && $user['status'] !== 'approved') {
                    $error = 'Your registration request is pending admin approval. You cannot log in yet.';
                } else {
                    $_SESSION['role'] = $user['role'];
                    $_SESSION['username'] = $user['username'];
                    
                    if ($user['role'] === 'admin') {
                        header('Location: dashboard.php');
                    } else {
                        header('Location: sri-lanka.php'); // Members stay on website
                    }
                    exit;
                }
            } else {
                $error = 'Invalid username or password.';
            }
        } catch (PDOException $e) {
            $error = 'Database error: ' . $e->getMessage();
        }
    } else {
        $error = 'Please enter both username and password.';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Member Login - Imugaa Tours</title>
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
<body class="split-login-bg min-h-screen flex flex-col justify-between p-6 select-none font-sans overflow-hidden">

    <!-- Top Bar -->
    <header class="w-full flex justify-between items-center z-50">
        <!-- Date display (Dynamic PHP) -->
        <div class="flex items-center gap-2 text-white/80 text-[10px] sm:text-xs tracking-wider font-medium">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
            </svg>
            <span><?php echo date('d F Y, l'); ?></span>
        </div>

        <!-- Language Selector Mockup -->
        <div class="flex items-center gap-2 text-white/80 text-[10px] sm:text-xs tracking-wider font-medium">
            <span class="opacity-75">Languages:</span>
            <span class="inline-flex items-center gap-1.5 font-semibold bg-white/10 rounded-full px-3 py-1 cursor-pointer hover:bg-white/20 transition-all">
                🇺🇸 English
                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
            </span>
        </div>
    </header>

    <!-- Main Container -->
    <main class="flex-grow flex flex-col md:flex-row items-center justify-between max-w-7xl mx-auto w-full py-8 md:py-12 gap-12 z-10">
        
        <!-- Left Side: Luxury Narrative Container -->
        <div class="hidden md:block max-w-lg bg-roamDark/45 backdrop-blur-sm rounded-2xl p-10 border border-white/10 text-white animate-[fadeIn_0.6s_ease-out]">
            <h2 class="text-3xl lg:text-4xl font-light leading-snug mb-6">
                Embark on your luxury odyssey with <span class="font-bold text-roamGold font-cinzel block mt-1 tracking-wider">Imugaa Tours</span>
            </h2>
            <div class="w-16 h-[2px] bg-roamGold mb-6"></div>
            <p class="text-xs tracking-widest uppercase opacity-75 font-semibold">Don't miss your chance</p>
        </div>

        <!-- Right Side: Clean Login Card -->
        <div class="bg-white rounded-3xl w-full max-w-md p-10 md:p-12 shadow-2xl flex flex-col justify-center animate-[fadeIn_0.5s_ease-out]">
            
            <!-- Logo Section -->
            <div class="mb-10 text-center">
                <a href="index.php" class="inline-block">
                    <h1 class="font-cinzel text-3xl sm:text-4xl font-bold tracking-[0.25em] text-roamDark">IMUGAA</h1>
                    <div class="h-[2px] w-8 bg-roamGold mx-auto my-2"></div>
                    <p class="text-[9px] tracking-[0.4em] text-gray-400 uppercase font-bold">Tours</p>
                </a>
            </div>

            <!-- Error message if any -->
            <?php if (!empty($error)): ?>
                <div class="bg-rose-500/10 border border-rose-500/30 text-rose-700 text-xs rounded-xl p-3 mb-6 text-left">
                    <?php echo htmlspecialchars($error); ?>
                </div>
            <?php endif; ?>

            <!-- Login Form (Floating Labels) -->
            <form method="POST" action="login.php" class="space-y-6 text-left">
                <!-- Username -->
                <div class="relative z-0 w-full mb-6 group">
                    <input type="text" name="username" id="username" value="<?php echo htmlspecialchars($username); ?>" class="block py-3 px-0 w-full text-sm text-roamDark bg-transparent border-0 border-b border-gray-300 appearance-none focus:outline-none focus:ring-0 focus:border-roamTeal peer" placeholder=" " />
                    <label for="username" class="peer-focus:font-semibold absolute text-xs text-gray-400 duration-300 transform -translate-y-5 scale-75 top-3.5 -z-10 origin-[0] peer-focus:start-0 peer-focus:text-roamTeal peer-placeholder-shown:scale-100 peer-placeholder-shown:translate-y-0 peer-focus:scale-75 peer-focus:-translate-y-5 uppercase tracking-wider font-bold">Username or Email</label>
                </div>
                
                <!-- Password -->
                <div class="relative z-0 w-full mb-6 group">
                    <input type="password" name="password" id="password" class="block py-3 px-0 w-full text-sm text-roamDark bg-transparent border-0 border-b border-gray-300 appearance-none focus:outline-none focus:ring-0 focus:border-roamTeal peer" placeholder=" " />
                    <label for="password" class="peer-focus:font-semibold absolute text-xs text-gray-400 duration-300 transform -translate-y-5 scale-75 top-3.5 -z-10 origin-[0] peer-focus:start-0 peer-focus:text-roamTeal peer-placeholder-shown:scale-100 peer-placeholder-shown:translate-y-0 peer-focus:scale-75 peer-focus:-translate-y-5 uppercase tracking-wider font-bold">Password</label>
                    <div class="flex justify-between items-center mt-2">
                        <span class="text-[8px] text-gray-400 uppercase tracking-wider">* Password: admin123 (Admin) | member123 (Member)</span>
                        <a href="#" class="text-[9px] text-roamGold uppercase tracking-wider hover:underline">Forgot password?</a>
                    </div>
                </div>

                <!-- Access Button -->
                <button type="submit" class="w-full bg-roamTeal text-white hover:bg-roamDark rounded-md py-3.5 text-xs font-semibold tracking-widest uppercase shadow-md transition-all duration-300">
                    Access
                </button>
            </form>

            <!-- Register Section -->
            <div class="mt-8 text-center">
                <p class="text-[10px] text-gray-400 uppercase tracking-widest mb-3">New User?</p>
                <a href="register.php" class="inline-block w-full border border-gray-300 text-gray-600 hover:bg-gray-50 hover:text-roamDark rounded-md py-3 text-xs font-semibold tracking-widest uppercase transition-all">
                    Register
                </a>
            </div>
        </div>
    </main>

    <!-- Bottom Bar -->
    <footer class="w-full flex flex-col sm:flex-row justify-between items-center gap-3 z-50 text-[10px] sm:text-xs">
        <!-- Left: Instagram Link -->
        <a href="#" class="flex items-center gap-2 text-white/80 hover:text-roamGold tracking-wider transition-colors">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"></path>
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"></path>
            </svg>
            <span>Instagram</span>
        </a>

        <!-- Middle: Policy Links -->
        <div class="flex items-center gap-4 text-white/60 tracking-wider">
            <a href="#" class="hover:text-white transition-colors">Privacy</a>
            <span>|</span>
            <a href="#" class="hover:text-white transition-colors">Cookies</a>
        </div>
    </footer>

</body>
</html>
