<?php
session_start();
require_once 'admin/auth.php';
require_once 'config.php';

$successMsg = $_SESSION['success_msg'] ?? '';
$errorMsg = $_SESSION['error_msg'] ?? '';
unset($_SESSION['success_msg'], $_SESSION['error_msg']);

// Handle actions (delete, approve, reject)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    $action = $_POST['action'];
    $userId = intval($_POST['id'] ?? 0);
    if ($userId > 0) {
        try {
            if ($action === 'approve') {
                $stmt = $pdo->prepare("UPDATE `users` SET `status` = 'approved' WHERE `id` = ? AND `role` = 'member'");
                $stmt->execute([$userId]);
                $_SESSION['success_msg'] = 'Member registration approved successfully!';
            } elseif ($action === 'reject') {
                $stmt = $pdo->prepare("UPDATE `users` SET `status` = 'rejected' WHERE `id` = ? AND `role` = 'member'");
                $stmt->execute([$userId]);
                $_SESSION['success_msg'] = 'Member registration rejected.';
            } elseif ($action === 'delete') {
                $stmt = $pdo->prepare("DELETE FROM `users` WHERE `id` = ? AND `role` = 'member'");
                $stmt->execute([$userId]);
                $_SESSION['success_msg'] = 'Member deleted successfully!';
            }
        } catch (PDOException $e) {
            $_SESSION['error_msg'] = 'Operation failed: ' . $e->getMessage();
        }
    }
    header('Location: manage-users.php');
    exit;
}

// Fetch all members
try {
    $stmt = $pdo->query("SELECT * FROM `users` WHERE `role` = 'member' ORDER BY `id` DESC");
    $members = $stmt->fetchAll();
} catch (PDOException $e) {
    $members = [];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Members - Admin Panel</title>
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        roamWarm: '#F7F7F2',
                        roamBronze: '#F26135',
                        roamGold: '#D6DE31',
                        roamDark: '#002D35',
                    }
                }
            }
        }
    </script>
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@700;900&family=Plus+Jakarta+Sans:wght@400;500;600;750&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
    </style>
</head>
<body class="bg-roamWarm text-roamDark min-h-screen flex flex-col justify-between">

    <!-- Header -->
    <header class="w-full px-6 py-4 flex justify-between items-center z-50 bg-[#002D35] text-white shadow-lg sticky top-0">
        <div class="flex items-center gap-8">
            <a href="index.php" class="group flex flex-col">
                <span class="font-cinzel text-lg sm:text-xl md:text-2xl font-black tracking-[0.15em] text-white group-hover:text-roamGold transition-colors">IMUGAA TOURS</span>
                <span class="text-[9px] tracking-[0.3em] uppercase text-roamBronze font-bold -mt-1">Sri Lanka Adventures</span>
            </a>
            <nav class="hidden md:flex items-center gap-6 text-xs tracking-wider font-bold">
                <a href="dashboard.php" class="text-white/80 hover:text-roamGold transition-all">PACKAGES</a>
                <a href="manage-hotels.php" class="text-white/80 hover:text-roamGold transition-all">MANAGE HOTELS</a>
                <a href="manage-users.php" class="text-roamGold border-b border-roamGold pb-1">MANAGE MEMBERS</a>
            </nav>
        </div>
        <div class="flex items-center gap-4">
            <div class="text-[10px] md:text-xs tracking-wider uppercase font-semibold text-roamGold hidden sm:block">
                Hello, <span class="text-white">Admin</span> (ADMIN)
            </div>
            <a href="logout.php" class="text-[10px] md:text-xs font-bold tracking-[0.15em] border border-roamBronze rounded-full px-5 py-2 hover:bg-roamBronze hover:text-white transition-all duration-300">
                LOGOUT
            </a>
        </div>
    </header>

    <!-- Main Content -->
    <main class="flex-grow py-12 px-4 md:px-8 max-w-7xl mx-auto w-full">
        <!-- Welcoming title -->
        <div class="text-center mb-12">
            <span class="text-roamBronze font-extrabold text-[10px] md:text-xs tracking-[0.3em] uppercase block mb-3">System Administration</span>
            <h1 class="font-cinzel text-3xl md:text-5xl font-black text-roamDark tracking-wide leading-tight">Registered Members</h1>
            <div class="w-20 h-1 bg-roamBronze mx-auto mt-6 rounded-full"></div>
        </div>

        <!-- Alert messages -->
        <?php if (!empty($successMsg)): ?>
            <div class="bg-emerald-500/10 border border-emerald-500/50 text-emerald-800 text-xs md:text-sm rounded-2xl p-4 mb-8 flex justify-between items-center shadow-sm">
                <span class="font-medium">✔ <?php echo htmlspecialchars($successMsg); ?></span>
                <button onclick="this.parentElement.remove()" class="font-bold text-lg">×</button>
            </div>
        <?php endif; ?>
        <?php if (!empty($errorMsg)): ?>
            <div class="bg-rose-500/10 border border-rose-500/50 text-rose-800 text-xs md:text-sm rounded-2xl p-4 mb-8 flex justify-between items-center shadow-sm">
                <span class="font-medium">❌ <?php echo htmlspecialchars($errorMsg); ?></span>
                <button onclick="this.parentElement.remove()" class="font-bold text-lg">×</button>
            </div>
        <?php endif; ?>

        <!-- Members Table -->
        <div class="bg-white rounded-3xl overflow-hidden shadow-sm border border-gray-150 p-6 md:p-8">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs text-gray-500 font-medium">
                    <thead class="bg-roamWarm/50 text-[10px] text-gray-400 font-bold uppercase tracking-wider">
                        <tr>
                            <th class="px-6 py-4">Photo</th>
                            <th class="px-6 py-4">Name</th>
                            <th class="px-6 py-4">Username</th>
                            <th class="px-6 py-4">Contact Details</th>
                            <th class="px-6 py-4">NIC</th>
                            <th class="px-6 py-4">Joined Date</th>
                            <th class="px-6 py-4">Status</th>
                            <th class="px-6 py-4 text-center">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        <?php if (empty($members)): ?>
                            <tr>
                                <td colspan="8" class="px-6 py-8 text-center text-gray-400">No registered members found.</td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($members as $member): ?>
                                <tr class="hover:bg-gray-50/50 transition-colors">
                                    <!-- Photo -->
                                    <td class="px-6 py-4">
                                        <div class="w-10 h-10 rounded-full overflow-hidden bg-gray-100 border border-gray-200">
                                            <?php if (!empty($member['profile_pic'])): ?>
                                                <img src="<?php echo htmlspecialchars($member['profile_pic']); ?>" alt="Profile" class="w-full h-full object-cover">
                                            <?php else: ?>
                                                <div class="w-full h-full bg-roamBronze/10 text-roamBronze flex items-center justify-center font-bold text-sm">
                                                    <?php echo strtoupper(substr($member['name'], 0, 1)); ?>
                                                </div>
                                            <?php endif; ?>
                                        </div>
                                    </td>
                                    <!-- Name -->
                                    <td class="px-6 py-4 font-semibold text-roamDark">
                                        <?php echo htmlspecialchars($member['name']); ?>
                                    </td>
                                    <!-- Username -->
                                    <td class="px-6 py-4 font-semibold text-gray-600">
                                        @<?php echo htmlspecialchars($member['username']); ?>
                                    </td>
                                    <!-- Contact Details -->
                                    <td class="px-6 py-4">
                                        <?php echo htmlspecialchars($member['contact_number']); ?>
                                    </td>
                                    <!-- NIC -->
                                    <td class="px-6 py-4 text-gray-400">
                                        <?php echo !empty($member['nic']) ? htmlspecialchars($member['nic']) : '-'; ?>
                                    </td>
                                    <!-- Joined Date -->
                                    <td class="px-6 py-4 text-gray-400">
                                        <?php echo date('d M Y, H:i', strtotime($member['created_at'])); ?>
                                    </td>
                                    <!-- Status -->
                                    <td class="px-6 py-4">
                                        <?php if (($member['status'] ?? 'pending') === 'approved'): ?>
                                            <span class="bg-emerald-100 text-emerald-800 text-[9px] font-bold uppercase tracking-wider rounded-full px-2.5 py-1">Approved</span>
                                        <?php elseif (($member['status'] ?? 'pending') === 'rejected'): ?>
                                            <span class="bg-rose-100 text-rose-800 text-[9px] font-bold uppercase tracking-wider rounded-full px-2.5 py-1">Rejected</span>
                                        <?php else: ?>
                                            <span class="bg-amber-100 text-amber-800 text-[9px] font-bold uppercase tracking-wider rounded-full px-2.5 py-1 animate-pulse">Pending</span>
                                        <?php endif; ?>
                                    </td>
                                    <!-- Action -->
                                    <td class="px-6 py-4 text-center flex items-center justify-center gap-2">
                                        <?php if (($member['status'] ?? 'pending') !== 'approved'): ?>
                                            <form method="POST" action="manage-users.php" class="inline-block">
                                                <input type="hidden" name="action" value="approve">
                                                <input type="hidden" name="id" value="<?php echo $member['id']; ?>">
                                                <button type="submit" class="bg-emerald-600 hover:bg-emerald-700 text-white rounded-full px-4 py-2 text-[10px] font-bold uppercase tracking-wider transition-all duration-300">
                                                    Approve
                                                </button>
                                            </form>
                                        <?php endif; ?>
                                        <?php if (($member['status'] ?? 'pending') === 'pending'): ?>
                                            <form method="POST" action="manage-users.php" class="inline-block">
                                                <input type="hidden" name="action" value="reject">
                                                <input type="hidden" name="id" value="<?php echo $member['id']; ?>">
                                                <button type="submit" class="bg-amber-500 hover:bg-amber-600 text-white rounded-full px-4 py-2 text-[10px] font-bold uppercase tracking-wider transition-all duration-300">
                                                    Reject
                                                </button>
                                            </form>
                                        <?php endif; ?>
                                        <form method="POST" action="manage-users.php" onsubmit="return confirm('Are you sure you want to delete this member registration?')" class="inline-block">
                                            <input type="hidden" name="action" value="delete">
                                            <input type="hidden" name="id" value="<?php echo $member['id']; ?>">
                                            <button type="submit" class="bg-rose-500 hover:bg-rose-600 text-white rounded-full px-4 py-2 text-[10px] font-bold uppercase tracking-wider transition-all duration-300">
                                                Delete
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </main>

    <!-- Footer -->
    <footer class="bg-roamDark text-white/50 text-[10px] tracking-wider py-8 text-center border-t border-white/5 mt-12">
        <span>© <?php echo date("Y"); ?> Imugaa Tours. Admin panel member registry.</span>
    </footer>
</body>
</html>
