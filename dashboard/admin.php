<?php
session_start();


if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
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

$sql = $conn->prepare("SELECT i.*, u.user_name as requester_name FROM items i LEFT JOIN users u ON i.created_by = u.user_id WHERE i.item_status = 'pending'");
$sql->execute();
$pendingItems = $sql->get_result();
$pendingCount = $pendingItems->num_rows;

$sql = $conn->prepare("SELECT * FROM items WHERE item_status = 'active'");
$sql->execute();
$activeItems = $sql->get_result();
$activeCount = $activeItems->num_rows;

$sql = $conn->prepare("SELECT * FROM items WHERE item_status = 'archived'");
$sql->execute();
$archivedItems = $sql->get_result();
$archivedItemCount = $archivedItems->num_rows;

$u_items_per_page = 10;
$u_current_page = isset($_GET['upage']) ? max(1, intval($_GET['upage'])) : 1;
$u_offset = ($u_current_page - 1) * $u_items_per_page;

$sql = $conn->prepare("SELECT * FROM users WHERE user_role = 'regular' AND user_status = 'active'");
$sql->execute();
$allUsersCount = $sql->get_result()->num_rows;
$total_u_pages = ceil($allUsersCount / $u_items_per_page);
$userCount = $allUsersCount; 

$sql = $conn->prepare("SELECT * FROM users WHERE user_role = 'regular' AND user_status = 'active' LIMIT ? OFFSET ?");
$sql->bind_param("ii", $u_items_per_page, $u_offset);
$sql->execute();
$users = $sql->get_result();

$sql = $conn->prepare("SELECT * FROM users WHERE user_role = 'regular' AND user_status = 'archived'");
$sql->execute();
$archivedUsers = $sql->get_result();

$search = isset($_GET['search']) ? trim($_GET['search']) : '';
$items_per_page = 10;
$current_page = isset($_GET['page']) ? max(1, intval($_GET['page'])) : 1;
$offset = ($current_page - 1) * $items_per_page;

if (!empty($search)) {
    $searchParam = "%" . $search . "%";
    $count_sql = "SELECT COUNT(*) as total FROM items WHERE item_status = 'active' AND (item_name LIKE ? OR item_category LIKE ?)";
    $count_stmt = $conn->prepare($count_sql);
    $count_stmt->bind_param("ss", $searchParam, $searchParam);
    $count_stmt->execute();
    $total_items = $count_stmt->get_result()->fetch_assoc()['total'];
    $total_pages = ceil($total_items / $items_per_page);

    $sql = "SELECT item_id, item_name, item_qty, item_category FROM items WHERE item_status = 'active' AND (item_name LIKE ? OR item_category LIKE ?) LIMIT ? OFFSET ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssii", $searchParam, $searchParam, $items_per_page, $offset);
    $stmt->execute();
    $result = $stmt->get_result();
} else {
    $total_items = $activeCount;
    $total_pages = ceil($total_items / $items_per_page);

    $sql = "SELECT item_id, item_name, item_qty, item_category FROM items WHERE item_status = 'active' LIMIT ? OFFSET ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ii", $items_per_page, $offset);
    $stmt->execute();
    $result = $stmt->get_result();
}

$page_title = "Admin Dashboard";
include '../layout_header.php';
?>

<?php
$active_tab = isset($_GET['tab']) ? $_GET['tab'] : 'inventory';
?>

<div x-data="{ 
    addUserModalOpen: false, 
    addItemModalOpen: false, 
    pendingModalOpen: <?php echo isset($_GET['modal']) && $_GET['modal'] === 'pending' ? 'true' : 'false'; ?>,
    archiveModalOpen: <?php echo isset($_GET['modal']) && $_GET['modal'] === 'archive' ? 'true' : 'false'; ?>,
    userArchiveModalOpen: <?php echo isset($_GET['modal']) && $_GET['modal'] === 'user_archive' ? 'true' : 'false'; ?>,
    resetPasswordModal: { open: false, userId: '', username: '' },
    editItemModal: { open: false, id: '', name: '', qty: '', category: '' },
    activeTab: '<?php echo $active_tab; ?>',
    selectedPending: [],
    selectedArchived: [],
    selectedArchivedUsers: []
}">
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-10 gap-6">
        <div>
            <h1 class="text-3xl font-bold text-white tracking-tight" x-text="activeTab === 'inventory' ? 'Inventory Management' : 'User Management'"></h1>
            <p class="text-slate-500 mt-1" x-text="activeTab === 'inventory' ? 'Monitor stock levels, approve requests, and manage items.' : 'Manage active users and their account access.'"></p>
        </div>
        <div class="flex gap-4 w-full md:w-auto">
            <button x-show="activeTab === 'users'" @click="addUserModalOpen = true" class="flex-1 md:flex-none bg-primary hover:bg-primary/90 text-white font-bold py-3 px-6 rounded-2xl shadow-lg shadow-primary/30 transition-all transform hover:-translate-y-1 flex items-center justify-center gap-2">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z" />
                </svg>
                Add User
            </button>
            <button x-show="activeTab === 'inventory'" @click="addItemModalOpen = true" class="flex-1 md:flex-none bg-primary hover:bg-primary/90 text-white font-bold py-3 px-6 rounded-2xl shadow-lg shadow-primary/30 transition-all transform hover:-translate-y-1 flex items-center justify-center gap-2">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                </svg>
                Add Item
            </button>
        </div>
    </div>

    
    <div x-show="activeTab === 'inventory'" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 mb-10 animate-fade-in">
        
        <div class="glass-card p-6 rounded-2xl relative overflow-hidden group border border-white/5 shadow-xl shadow-black/20">
            <div class="absolute top-[-20%] right-[-10%] w-32 h-32 bg-blue-500/10 blur-[40px] rounded-full"></div>
            <div class="flex flex-col gap-1 relative z-10">
                <p class="text-slate-500 text-xs font-bold uppercase tracking-widest">Active Items</p>
                <div class="flex items-end justify-between">
                    <p class="text-3xl font-bold text-white"><?php echo $activeCount; ?></p>
                    <div class="p-2 bg-blue-500/10 rounded-lg text-blue-400">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                        </svg>
                    </div>
                </div>
            </div>
        </div>

        
        <div @click="pendingModalOpen = true" class="glass-card p-6 rounded-2xl relative overflow-hidden group cursor-pointer hover:bg-white/[0.08] transition-all border border-white/5 shadow-xl shadow-black/20">
            <div class="absolute top-[-20%] right-[-10%] w-32 h-32 bg-amber-500/10 blur-[40px] rounded-full group-hover:bg-amber-500/20 transition-colors"></div>
            <div class="flex flex-col gap-1 relative z-10">
                <p class="text-slate-500 text-xs font-bold uppercase tracking-widest">Pending Requests</p>
                <div class="flex items-end justify-between">
                    <p class="text-3xl font-bold text-white"><?php echo $pendingCount; ?></p>
                    <div class="p-2 bg-amber-500/10 rounded-lg text-amber-400">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                </div>
            </div>
        </div>

        
        <div @click="archiveModalOpen = true" class="glass-card p-6 rounded-2xl relative overflow-hidden group cursor-pointer hover:bg-white/[0.08] transition-all border border-white/5 shadow-xl shadow-black/20">
            <div class="absolute top-[-20%] right-[-10%] w-32 h-32 bg-slate-500/10 blur-[40px] rounded-full group-hover:bg-slate-500/20 transition-colors"></div>
            <div class="flex flex-col gap-1 relative z-10">
                <p class="text-slate-500 text-xs font-bold uppercase tracking-widest">Archived Items</p>
                <div class="flex items-end justify-between">
                    <p class="text-3xl font-bold text-white"><?php echo $archivedItemCount; ?></p>
                    <div class="p-2 bg-slate-500/10 rounded-lg text-slate-400">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                        </svg>
                    </div>
                </div>
            </div>
        </div>
    </div>

    
    <div x-show="activeTab === 'users'" class="grid grid-cols-1 sm:grid-cols-2 gap-6 mb-10 animate-fade-in">
        
        <div class="glass-card p-6 rounded-2xl relative overflow-hidden group border border-white/5 shadow-xl shadow-black/20">
            <div class="absolute top-[-20%] right-[-10%] w-32 h-32 bg-purple-500/10 blur-[40px] rounded-full"></div>
            <div class="flex flex-col gap-1 relative z-10">
                <p class="text-slate-500 text-xs font-bold uppercase tracking-widest">Active Users</p>
                <div class="flex items-end justify-between">
                    <p class="text-3xl font-bold text-white"><?php echo $userCount; ?></p>
                    <div class="p-2 bg-purple-500/10 rounded-lg text-purple-400">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                        </svg>
                    </div>
                </div>
            </div>
        </div>

        
        <div @click="userArchiveModalOpen = true" class="glass-card p-6 rounded-2xl relative overflow-hidden group cursor-pointer hover:bg-white/[0.08] transition-all border border-white/5 shadow-xl shadow-black/20">
            <div class="absolute top-[-20%] right-[-10%] w-32 h-32 bg-slate-500/10 blur-[40px] rounded-full group-hover:bg-slate-500/20 transition-colors"></div>
            <div class="flex flex-col gap-1 relative z-10">
                <p class="text-slate-500 text-xs font-bold uppercase tracking-widest">Archived Users</p>
                <div class="flex items-end justify-between">
                    <p class="text-3xl font-bold text-white"><?php echo $archivedUsers->num_rows; ?></p>
                    <div class="p-2 bg-slate-500/10 rounded-lg text-slate-400">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                        </svg>
                    </div>
                </div>
            </div>
        </div>
    </div>

    
    <div class="space-y-10">
        
        <div x-show="activeTab === 'inventory'" class="space-y-10 animate-fade-in">
            
            <div class="glass-card rounded-2xl overflow-hidden">
                <div class="px-6 py-4 border-b border-white/5 bg-white/5 flex flex-col sm:flex-row justify-between items-center gap-4">
                    <h2 class="text-xl font-bold text-white">Active Inventory</h2>

                    <form action="" method="get" class="flex gap-2 w-full sm:w-auto">
                        <input type="hidden" name="tab" value="inventory">
                        <div class="relative flex-grow">
                            <input type="text" name="search" value="<?php echo htmlspecialchars($search); ?>" placeholder="Search items..."
                                class="w-full sm:w-64 pl-10 pr-4 py-2 rounded-xl bg-white/5 border border-white/10 text-sm focus:ring-2 focus:ring-primary/50 transition-all">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-slate-500 absolute left-3 top-1/2 -translate-y-1/2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                            </svg>
                        </div>
                        <button type="submit" class="bg-white/10 hover:bg-white/20 text-white px-4 py-2 rounded-xl text-sm font-bold transition-all">Search</button>
                        <?php if (!empty($search)): ?>
                            <a href="?tab=inventory" class="bg-red-500/10 hover:bg-red-500/20 text-red-400 px-4 py-2 rounded-xl text-sm font-bold transition-all flex items-center">Clear</a>
                        <?php endif; ?>
                    </form>
                </div>
                <div class="overflow-x-auto">
                    <table class="min-w-full">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Item Name</th>
                                <th>Quantity</th>
                                <th>Category</th>
                                <th class="text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-white/5">
                            <?php
                            if ($result->num_rows > 0) {
                                while ($row = $result->fetch_assoc()) {
                                    $hashed_id = $hashids->encode($row["item_id"]);
                                    echo "<tr class='hover:bg-white/[0.02] transition-colors'>";
                                    echo "<td><span class='text-slate-500 font-mono'>#" . htmlspecialchars($row["item_id"]) . "</span></td>";
                                    echo "<td><span class='font-medium text-white'>" . htmlspecialchars($row["item_name"]) . "</span></td>";
                                    echo "<td><span class='px-2.5 py-0.5 rounded-full text-xs font-medium bg-slate-500/10 text-slate-300 border border-white/10'>" . htmlspecialchars($row["item_qty"]) . "</span></td>";
                                    echo "<td><span class='inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-500/10 text-blue-400 border border-blue-500/20'>" . htmlspecialchars($row["item_category"]) . "</span></td>";
                                    echo "<td class='text-right space-x-4'>";
                                    echo "<button @click=\"editItemModal = { open: true, id: '" . $hashed_id . "', name: '" . addslashes($row["item_name"]) . "', qty: '" . $row["item_qty"] . "', category: '" . addslashes($row["item_category"]) . "' }\" class='text-primary hover:text-primary/80 transition-colors text-xs font-bold uppercase tracking-wider'>Edit</button>";
                                    echo "<button @click=\"triggerConfirm('Archive Item', 'Are you sure you want to move this item to the archive?', '../handlers/admin/archive_item.php?item_id=" . $hashed_id . "&token=" . $csrf_token . "&tab=inventory')\" class='text-amber-500 hover:text-amber-400 transition-colors text-xs font-bold uppercase tracking-wider'>Archive</button>";
                                    echo "</td>";
                                    echo "</tr>";
                                }
                            } else {
                                echo "<tr><td colspan='5' class='text-center py-10 text-slate-500'>No active items found</td></tr>";
                            }
                            ?>
                        </tbody>
                    </table>
                </div>

                
                <?php if ($total_pages > 1): ?>
                    <div class="px-6 py-4 border-t border-white/5 bg-white/[0.02] flex items-center justify-between">
                        <div class="text-sm text-slate-500">
                            Showing <span class="text-white font-medium"><?php echo $offset + 1; ?></span> to <span class="text-white font-medium"><?php echo min($offset + $items_per_page, $total_items); ?></span> of <span class="text-white font-medium"><?php echo $total_items; ?></span> items
                        </div>
                        <div class="flex gap-2">
                            <?php if ($current_page > 1): ?>
                                <a href="?tab=inventory&page=<?php echo $current_page - 1; ?>&search=<?php echo urlencode($search); ?>"
                                    class="px-4 py-2 rounded-xl bg-white/5 hover:bg-white/10 text-white text-sm font-bold transition-all border border-white/10">
                                    Previous
                                </a>
                            <?php endif; ?>

                            <?php if ($current_page < $total_pages): ?>
                                <a href="?tab=inventory&page=<?php echo $current_page + 1; ?>&search=<?php echo urlencode($search); ?>"
                                    class="px-4 py-2 rounded-xl bg-primary hover:bg-primary/90 text-white text-sm font-bold transition-all shadow-lg shadow-primary/30">
                                    Next
                                </a>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endif; ?>
            </div>

        </div>

        
        <div x-show="activeTab === 'users'" class="grid grid-cols-1 lg:grid-cols-2 gap-10 animate-fade-in">
            
            <div class="glass-card rounded-2xl overflow-hidden">
                <div class="px-6 py-4 border-b border-white/5 bg-white/5 flex items-center justify-between">
                    <h2 class="text-xl font-bold text-white">Regular Users</h2>
                </div>
                <div class="overflow-x-auto">
                    <table class="min-w-full">
                        <thead>
                            <tr>
                                <th>Username</th>
                                <th class="text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-white/5">
                            <?php
                            if ($users->num_rows > 0) {
                                while ($row = $users->fetch_assoc()) {
                                    $hashed_user_id = $hashids->encode($row["user_id"]);
                                    echo "<tr class='hover:bg-white/[0.02] transition-colors'>";
                                    echo "<td><div class='flex items-center gap-3'><div class='w-8 h-8 rounded-full bg-slate-700 flex items-center justify-center text-slate-300 text-xs font-bold'>" . strtoupper(substr($row["user_name"], 0, 1)) . "</div><span class='font-medium text-white'>" . htmlspecialchars($row["user_name"]) . "</span></div></td>";
                                    echo "<td class='text-right space-x-4'>";
                                    echo "<button @click=\"triggerConfirm('Archive User', 'Are you sure you want to archive this user?', '../handlers/admin/archive_user.php?user_id=" . $hashed_user_id . "&token=" . $csrf_token . "&tab=users')\" class='text-amber-500 hover:text-amber-400 transition-colors text-xs font-bold uppercase tracking-wider'>Archive</button>";
                                    echo "<button @click=\"resetPasswordModal.userId = '" . $hashed_user_id . "'; resetPasswordModal.username = '" . addslashes($row["user_name"]) . "'; resetPasswordModal.open = true\" class='text-primary hover:text-primary/80 transition-colors text-xs font-bold uppercase tracking-wider'>Reset PW</button>";
                                    echo "</td>";
                                    echo "</tr>";
                                }
                            } else {
                                echo "<tr><td colspan='2' class='text-center py-16 text-slate-500'><div class='flex flex-col items-center gap-3'><svg xmlns='http://www.w3.org/2000/svg' class='h-10 w-10 text-slate-700' fill='none' viewBox='0 0 24 24' stroke='currentColor'><path stroke-linecap='round' stroke-linejoin='round' stroke-width='1.5' d='M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z' /></svg><p>No active users found.</p></div></td></tr>";
                            }
                            ?>
                        </tbody>
                    </table>
                </div>

                
                <?php if ($total_u_pages > 1): ?>
                    <div class="px-6 py-4 border-t border-white/5 bg-white/[0.02] flex items-center justify-between">
                        <div class="text-sm text-slate-500">
                            Page <span class="text-white font-medium"><?php echo $u_current_page; ?></span> of <span class="text-white font-medium"><?php echo $total_u_pages; ?></span>
                        </div>
                        <div class="flex gap-2">
                            <?php if ($u_current_page > 1): ?>
                                <a href="?tab=users&upage=<?php echo $u_current_page - 1; ?>"
                                    class="px-4 py-2 rounded-xl bg-white/5 hover:bg-white/10 text-white text-sm font-bold transition-all border border-white/10">
                                    Previous
                                </a>
                            <?php endif; ?>

                            <?php if ($u_current_page < $total_u_pages): ?>
                                <a href="?tab=users&upage=<?php echo $u_current_page + 1; ?>"
                                    class="px-4 py-2 rounded-xl bg-primary hover:bg-primary/90 text-white text-sm font-bold transition-all shadow-lg shadow-primary/30">
                                    Next
                                </a>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endif; ?>
            </div>

        </div>
    </div>

    
    <?php
    require_once '../views/modals.php';
    renderAddItemModal($csrf_token);
    renderAddUserModal($csrf_token);
    renderResetPasswordModal($csrf_token);
    renderEditItemModal($csrf_token);
    renderPendingRequestsModal($pendingItems, $hashids, $csrf_token);
    renderArchivedInventoryModal($archivedItems, $hashids, $csrf_token);
    renderArchivedUsersModal($archivedUsers, $hashids, $csrf_token);
    ?>
</div>

<?php include '../layout_footer.php'; ?>