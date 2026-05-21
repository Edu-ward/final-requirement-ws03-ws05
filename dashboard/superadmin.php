<?php
session_start();


if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'superadmin') {
    header('Location: ../index.php');
    exit();
}
require '../vendor/autoload.php';
require '../dbconn.php';

use Hashids\Hashids;

$hashids = new Hashids('my_secret_salt', 8);

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$csrf_token = $_SESSION['csrf_token'];

$sql = "SELECT COUNT(*) as total FROM users WHERE user_status = 'active' AND user_role = 'admin'";
$total_active = $conn->query($sql)->fetch_assoc()['total'];
$items_per_page = 10;
$current_page = isset($_GET['page']) ? max(1, intval($_GET['page'])) : 1;
$offset = ($current_page - 1) * $items_per_page;
$total_pages = ceil($total_active / $items_per_page);

$sql = "SELECT user_id, user_name, user_role FROM users WHERE user_status = 'active' AND user_role = 'admin' LIMIT $items_per_page OFFSET $offset";
$activeUsers = $conn->query($sql);
$activeCount = $total_active;

$sql = "SELECT user_id, user_name, user_role FROM users WHERE user_status = 'archived' AND user_role = 'admin'";
$archivedUsers = $conn->query($sql);
$archivedCount = $archivedUsers->num_rows;

$page_title = "Superadmin Dashboard";
include '../layout_header.php';
?>

<div x-data="{ 
    addAdminModalOpen: false,
    archiveModalOpen: <?php echo isset($_GET['modal']) && $_GET['modal'] === 'archive' ? 'true' : 'false'; ?>,
    resetPasswordModal: { open: false, userId: '', username: '' },
    selectedArchivedAdmins: []
}">
    <div class="flex justify-between items-center mb-10">
        <div>
            <h1 class="text-3xl font-bold text-white tracking-tight">Admin Management</h1>
            <p class="text-slate-500 mt-1">Manage system administrators and their access.</p>
        </div>
        <button @click="addAdminModalOpen = true" class="bg-primary hover:bg-primary/90 text-white font-bold py-3 px-6 rounded-2xl shadow-lg shadow-primary/30 transition-all transform hover:-translate-y-1 flex items-center gap-2">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
            </svg>
            Add Admin
        </button>
    </div>

    
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-10">
        <div class="glass-card p-6 rounded-2xl relative overflow-hidden group">
            <div class="absolute top-[-20%] right-[-10%] w-32 h-32 bg-green-500/10 blur-[40px] rounded-full group-hover:bg-green-500/20 transition-colors"></div>
            <div class="flex items-center gap-4 relative z-10">
                <div class="w-12 h-12 bg-green-500/20 rounded-2xl flex items-center justify-center text-green-400">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
                <div>
                    <p class="text-slate-500 text-sm font-semibold uppercase tracking-wider">Active Admins</p>
                    <p class="text-3xl font-bold text-white"><?php echo $activeCount; ?></p>
                </div>
            </div>
        </div>

        <div @click="archiveModalOpen = true" class="glass-card p-6 rounded-2xl relative overflow-hidden group cursor-pointer hover:bg-white/[0.08] transition-all">
            <div class="absolute top-[-20%] right-[-10%] w-32 h-32 bg-amber-500/10 blur-[40px] rounded-full group-hover:bg-amber-500/20 transition-colors"></div>
            <div class="flex items-center gap-4 relative z-10">
                <div class="w-12 h-12 bg-amber-500/20 rounded-2xl flex items-center justify-center text-amber-400">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4" />
                    </svg>
                </div>
                <div>
                    <p class="text-slate-500 text-sm font-semibold uppercase tracking-wider">Archived Admins</p>
                    <p class="text-3xl font-bold text-white"><?php echo $archivedCount; ?></p>
                </div>
            </div>
        </div>
    </div>

    
    <div class="glass-card rounded-3xl overflow-hidden mb-10">
        <div class="px-6 py-4 border-b border-white/5 bg-white/5 flex items-center justify-between">
            <h2 class="text-xl font-bold text-white">Active Administrators</h2>
            <span class="px-3 py-1 bg-green-500/10 text-green-400 text-xs font-bold rounded-full border border-green-500/20 uppercase tracking-widest">In Service</span>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Username</th>
                        <th>Role</th>
                        <th class="text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-white/5">
                    <?php
                    if ($activeUsers->num_rows > 0) {
                        while ($row = $activeUsers->fetch_assoc()) {
                            $hashed_id = $hashids->encode($row["user_id"]);
                            echo "<tr class='hover:bg-white/[0.02] transition-colors'>";
                            echo "<td><span class='text-slate-500 font-mono'>#" . htmlspecialchars($row["user_id"]) . "</span></td>";
                            echo "<td><div class='flex items-center gap-3'><div class='w-8 h-8 rounded-full bg-primary/10 flex items-center justify-center text-primary text-xs font-bold'>" . strtoupper(substr($row["user_name"], 0, 1)) . "</div><span class='font-medium text-white'>" . htmlspecialchars($row["user_name"]) . "</span></div></td>";
                            echo "<td><span class='inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-primary/10 text-primary border border-primary/20'>" . htmlspecialchars($row["user_role"]) . "</span></td>";
                            echo "<td class='text-right space-x-3'>";
                            echo "<button @click=\"resetPasswordModal.userId = '" . $hashed_id . "'; resetPasswordModal.username = '" . addslashes($row["user_name"]) . "'; resetPasswordModal.open = true\" class='text-slate-400 hover:text-primary transition-colors text-xs font-bold uppercase tracking-wider'>Reset Password</button>";
                            echo "<button @click=\"triggerConfirm('Deactivate Admin', 'Deactivate this administrator?', '../handlers/superadmin/delete_admin.php?user_id=" . $hashed_id . "&token=" . $csrf_token . "')\" class='text-slate-400 hover:text-red-400 transition-colors text-xs font-bold uppercase tracking-wider'>Deactivate</button>";
                            echo "</td>";
                            echo "</tr>";
                            }
                        } else {
                            echo "<tr><td colspan='4' class='text-center py-10 text-slate-500'>No active administrators found</td></tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
            
            
            <?php if ($total_pages > 1): ?>
            <div class="px-6 py-4 border-t border-white/5 bg-white/[0.02] flex items-center justify-between">
                <div class="text-sm text-slate-500">
                    Page <span class="text-white font-medium"><?php echo $current_page; ?></span> of <span class="text-white font-medium"><?php echo $total_pages; ?></span>
                </div>
                <div class="flex gap-2">
                    <?php if ($current_page > 1): ?>
                        <a href="?page=<?php echo $current_page - 1; ?>" 
                           class="px-4 py-2 rounded-xl bg-white/5 hover:bg-white/10 text-white text-sm font-bold transition-all border border-white/10">
                            Previous
                        </a>
                    <?php endif; ?>
                    
                    <?php if ($current_page < $total_pages): ?>
                        <a href="?page=<?php echo $current_page + 1; ?>" 
                           class="px-4 py-2 rounded-xl bg-primary hover:bg-primary/90 text-white text-sm font-bold transition-all shadow-lg shadow-primary/30">
                            Next
                        </a>
                    <?php endif; ?>
                </div>
            </div>
            <?php endif; ?>
        </div>

    
    <?php 
    require_once '../views/modals.php';
    renderAddAdminModal($csrf_token);
    renderResetPasswordModal($csrf_token, 'admins', '../handlers/superadmin/resetpw.php');
    renderArchivedAdminsModal($archivedUsers, $hashids, $csrf_token);
    ?>
</div>

<?php include '../layout_footer.php'; ?>