<?php
session_start();
require '../../vendor/autoload.php';
require '../../dbconn.php';

use Hashids\Hashids;

$hashids = new Hashids('my_secret_salt', 8);

if (!isset($_GET['token']) || !hash_equals($_SESSION['csrf_token'], $_GET['token'])) {
    die("Security Check Failed: Invalid token.");
}

$hashed_id = $_GET['item_id'];
$decoded_array = $hashids->decode($hashed_id);

if (empty($decoded_array)) {
    die("Error: Invalid Item ID.");
}

$real_item_id = $decoded_array[0];

$stmt = $conn->prepare("SELECT * FROM items WHERE item_id = ?");
$stmt->bind_param("i", $real_item_id);
$stmt->execute();
$result = $stmt->get_result();
$item = $result->fetch_assoc();

if (!$item) {
    die("Item not found.");
}

$page_title = "Edit Item";
include '../../layout_header.php';
?>

<div class="max-w-2xl mx-auto">
    <div class="mb-8">
        <a href="../../dashboard/admin.php" class="text-slate-500 hover:text-white transition-colors flex items-center gap-2 group">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 transform group-hover:-translate-x-1 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
            </svg>
            Back to Dashboard
        </a>
    </div>

    <div class="glass-card rounded-3xl overflow-hidden animate-fade-in">
        <div class="p-8 sm:p-12">
            <h1 class="text-3xl font-bold text-white mb-2">Edit Inventory Item</h1>
            <p class="text-slate-500 mb-10">Modify the details of <span class="text-white font-medium"><?php echo htmlspecialchars($item['item_name']); ?></span> below.</p>
            
            <form action="submit_edit.php" method="post" class="space-y-8">
                <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($_SESSION['csrf_token']); ?>">
                <input type="hidden" name="item_id" value="<?php echo htmlspecialchars($hashed_id); ?>">

                <div class="space-y-2">
                    <label for="item_name" class="block text-xs font-semibold text-slate-500 uppercase tracking-wider ml-1">Item Name</label>
                    <input type="text" id="item_name" name="item_name" value="<?php echo htmlspecialchars($item['item_name']); ?>" required
                           class="w-full px-5 py-4 rounded-2xl bg-white/5 border border-white/10 text-white placeholder-slate-600 focus:outline-none focus:ring-2 focus:ring-primary/50 transition-all">
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                    <div class="space-y-2">
                        <label for="item_qty" class="block text-xs font-semibold text-slate-500 uppercase tracking-wider ml-1">Quantity</label>
                        <input type="number" id="item_qty" name="item_qty" value="<?php echo htmlspecialchars($item['item_qty']); ?>" required
                               class="w-full px-5 py-4 rounded-2xl bg-white/5 border border-white/10 text-white placeholder-slate-600 focus:outline-none focus:ring-2 focus:ring-primary/50 transition-all">
                    </div>
                    <div class="grid space-y-2">
                        <label for="item_category" class="block text-xs font-semibold text-slate-500 uppercase tracking-wider ml-1">Category</label>
                        <input type="text" id="item_category" name="item_category" value="<?php echo htmlspecialchars($item['item_category']); ?>" required
                               class="w-full px-5 py-4 rounded-2xl bg-white/5 border border-white/10 text-white placeholder-slate-600 focus:outline-none focus:ring-2 focus:ring-primary/50 transition-all">
                    </div>
                </div>

                <div class="pt-4">
                    <button type="submit" class="w-full py-4 rounded-2xl bg-primary hover:bg-primary/90 text-white font-bold transition-all shadow-lg shadow-primary/30 transform hover:-translate-y-1">
                        Save Changes
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php include '../../layout_footer.php'; ?>


