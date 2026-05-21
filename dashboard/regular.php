<?php
session_start();


if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'regular') {
    header('Location: ../index.php');
    exit();
}

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
require '../dbconn.php';

$search = isset($_GET['search']) ? trim($_GET['search']) : '';

if (!empty($search)) {
    $sql = "SELECT item_id, item_name, item_qty, item_category FROM items WHERE item_status = 'active' AND (item_name LIKE ? OR item_category LIKE ?)";
    $stmt = $conn->prepare($sql);

    $searchParam = "%" . $search . "%";
    $stmt->bind_param("ss", $searchParam, $searchParam);
    $stmt->execute();
    $result = $stmt->get_result();
} else {
    $sql = "SELECT item_id, item_name, item_qty, item_category FROM items WHERE item_status = 'active'";
    $result = $conn->query($sql);
}

$page_title = "User Catalog";
include '../layout_header.php';


$user_id = $_SESSION['user_id'];
$stmt = $conn->prepare("SELECT item_name, item_qty, item_category, item_status, date_added FROM items WHERE created_by = ? ORDER BY date_added DESC");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$myRequests = $stmt->get_result();
?>

<div x-data="{ addItemModalOpen: false }">
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-10 gap-6">
        <div>
            <h1 class="text-3xl font-bold text-white tracking-tight">Items Catalog</h1>
            <p class="text-slate-500 mt-1">Browse available inventory and submit new item requests.</p>
        </div>
        <button @click="addItemModalOpen = true" class="bg-primary hover:bg-primary/90 text-white font-bold py-3 px-6 rounded-2xl shadow-lg shadow-primary/30 transition-all transform hover:-translate-y-1 flex items-center gap-2">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
            </svg>
            Submit Request
        </button>
    </div>

    <div class="glass-card rounded-2xl overflow-hidden">
        <div class="px-8 py-6 border-b border-white/5 bg-white/5 flex flex-col sm:flex-row justify-between items-center gap-4">
            <h2 class="text-xl font-bold text-white">Available Inventory</h2>
            
            <form action="" method="get" class="flex gap-2 w-full sm:w-auto">
                <div class="relative flex-grow">
                    <input type="text" name="search" value="<?php echo htmlspecialchars($search); ?>" placeholder="Search catalog..." 
                           class="w-full sm:w-64 pl-10 pr-4 py-2 rounded-xl bg-white/5 border border-white/10 text-sm focus:ring-2 focus:ring-primary/50 transition-all">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-slate-500 absolute left-3 top-1/2 -translate-y-1/2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                </div>
                <button type="submit" class="bg-white/10 hover:bg-white/20 text-white px-4 py-2 rounded-xl text-sm font-bold transition-all">Filter</button>
                <?php if (!empty($search)): ?>
                    <a href="?" class="bg-red-500/10 hover:bg-red-500/20 text-red-400 px-4 py-2 rounded-xl text-sm font-bold transition-all flex items-center">Clear</a>
                <?php endif; ?>
            </form>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Item Name</th>
                        <th>In Stock</th>
                        <th>Category</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-white/5">
                    <?php
                    if ($result->num_rows > 0) {
                        while ($row = $result->fetch_assoc()) {
                            echo "<tr class='hover:bg-white/[0.02] transition-colors'>";
                            echo "<td><span class='text-slate-500 font-mono'>#" . htmlspecialchars($row["item_id"]) . "</span></td>";
                            echo "<td><span class='font-medium text-white'>" . htmlspecialchars($row["item_name"]) . "</span></td>";
                            echo "<td><span class='px-2.5 py-0.5 rounded-full text-xs font-medium bg-slate-500/10 text-slate-300 border border-white/10'>" . htmlspecialchars($row["item_qty"]) . "</span></td>";
                            echo "<td><span class='inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-500/10 text-blue-400 border border-blue-500/20'>" . htmlspecialchars($row["item_category"]) . "</span></td>";
                            echo "</tr>";
                        }
                    } else {
                        echo "<tr><td colspan='4' class='text-center py-20 text-slate-500'>";
                        echo "<div class='flex flex-col items-center gap-3'>";
                        echo "<svg xmlns='http://www.w3.org/2000/svg' class='h-12 w-12 text-slate-700' fill='none' viewBox='0 0 24 24' stroke='currentColor'><path stroke-linecap='round' stroke-linejoin='round' stroke-width='1.5' d='M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z' /></svg>";
                        echo "<p>No items found matching your search.</p>";
                        echo "</div>";
                        echo "</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>

    
    <?php 
    require_once '../views/modals.php';
    renderUserAddItemModal($_SESSION['csrf_token']);
    ?>
</div>

<?php include '../layout_footer.php'; ?>