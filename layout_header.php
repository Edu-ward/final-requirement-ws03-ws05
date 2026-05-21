<?php
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Pragma: no-cache");
header("Expires: Thu, 01 Jan 1970 00:00:00 GMT");

if (!isset($_SESSION['username'])) {
    header("Location: ../index.php");
    exit();
}

$current_role = $_SESSION['role'] ?? 'Guest';
$username = $_SESSION['username'] ?? 'User';

$nav_items = [];
if ($current_role === 'superadmin') {
    $nav_items = [
        ['label' => 'Admins', 'icon' => 'M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z', 'url' => '../dashboard.php'],
    ];
} elseif ($current_role === 'admin') {
    $nav_items = [
        ['label' => 'Inventory', 'icon' => 'M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4', 'url' => '../dashboard/admin.php?tab=inventory'],
        ['label' => 'User Management', 'icon' => 'M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z', 'url' => '../dashboard/admin.php?tab=users'],
    ];
} elseif ($current_role === 'regular') {
    $nav_items = [
        ['label' => 'Catalog', 'icon' => 'M4 6h16M4 10h16M4 14h16M4 18h16', 'url' => '../dashboard.php'],
    ];
}
?>
<!DOCTYPE html>
<html lang="en" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $page_title ?? 'Inventory System'; ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <link rel="stylesheet" href="../style.css">
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    colors: {
                        primary: 'hsl(var(--primary) / <alpha-value>)',
                        background: 'hsl(var(--background) / <alpha-value>)',
                        card: 'hsl(var(--card) / <alpha-value>)',
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-background text-slate-200 min-h-screen flex" 
      x-data="{ 
        sidebarOpen: true, 
        confirmModal: { open: false, title: '', message: '', url: '' },
        notification: { show: false, message: '', type: 'success' },
        triggerConfirm(title, message, url) {
            this.confirmModal.title = title;
            this.confirmModal.message = message;
            this.confirmModal.url = url;
            this.confirmModal.open = true;
        },
        showNotification(message, type = 'success') {
            this.notification.message = message;
            this.notification.type = type;
            this.notification.show = true;
            setTimeout(() => { this.notification.show = false; }, 5000);
        },
        init() {
            <?php if (isset($_SESSION['flash_message'])): ?>
                this.showNotification('<?php echo addslashes($_SESSION['flash_message']); ?>', '<?php echo $_SESSION['flash_type'] ?? 'success'; ?>');
                <?php unset($_SESSION['flash_message'], $_SESSION['flash_type']); ?>
            <?php endif; ?>
        }
      }">

    <aside 
        :class="sidebarOpen ? 'w-64' : 'w-20'" 
        class="sidebar-transition glass border-r border-white/10 flex flex-col h-screen sticky top-0 z-50">
        
        <div class="p-6 flex items-center gap-3 border-b border-white/5">
            <div class="w-8 h-8 bg-primary rounded-lg flex items-center justify-center shadow-lg shadow-primary/30">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                </svg>
            </div>
            <span x-show="sidebarOpen" x-transition class="font-bold text-xl tracking-tight text-white whitespace-nowrap">Inventory</span>
        </div>

        <nav class="flex-grow p-4 space-y-2 overflow-y-auto">
            <?php foreach ($nav_items as $item): 
                $current_uri = strtok($_SERVER['REQUEST_URI'], '?');
                $nav_path = strtok($item['url'], '?');
                $nav_query = isset(explode('?', $item['url'])[1]) ? explode('?', $item['url'])[1] : '';

                $is_active = str_ends_with($current_uri, ltrim($nav_path, '.'));
                if ($nav_query) {
                    $is_active = $is_active && str_contains($_SERVER['REQUEST_URI'], $nav_query);
                }
            ?>
                <a href="<?php echo $item['url']; ?>" class="flex items-center gap-3 px-4 py-3 rounded-xl hover:bg-white/5 transition-all group <?php echo $is_active ? 'bg-primary/10 text-primary border border-primary/20' : 'text-slate-400'; ?>">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 <?php echo $is_active ? 'text-primary' : 'group-hover:text-white'; ?>" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="<?php echo $item['icon']; ?>" />
                    </svg>
                    <span x-show="sidebarOpen" x-transition><?php echo $item['label']; ?></span>
                </a>
            <?php endforeach; ?>
        </nav>

        <div class="p-4 border-t border-white/5">
            <div class="flex items-center gap-3 px-4 py-3 rounded-xl bg-white/5 border border-white/10 mb-4" x-show="sidebarOpen">
                <div class="w-8 h-8 rounded-full bg-slate-700 flex items-center justify-center text-xs font-bold text-slate-300">
                    <?php echo strtoupper(substr($username, 0, 1)); ?>
                </div>
                <div class="overflow-hidden">
                    <p class="text-sm font-medium text-white truncate"><?php echo $username; ?></p>
                    <p class="text-xs text-slate-500 capitalize"><?php echo $current_role; ?></p>
                </div>
            </div>
            <a href="../logout.php" class="flex items-center gap-3 px-4 py-3 rounded-xl hover:bg-red-500/10 text-slate-400 hover:text-red-400 transition-all group">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                </svg>
                <span x-show="sidebarOpen" x-transition>Logout</span>
            </a>
        </div>
    </aside>

    <div class="flex-grow flex flex-col min-w-0">
        <div x-show="notification.show" 
             x-transition:enter="transition ease-out duration-300"
             x-transition:enter-start="opacity-0 translate-y-[-20px]"
             x-transition:enter-end="opacity-100 translate-y-0"
             x-transition:leave="transition ease-in duration-200"
             x-transition:leave-start="opacity-100 translate-y-0"
             x-transition:leave-end="opacity-0 translate-y-[-20px]"
             class="fixed top-20 right-8 z-[100] max-w-sm w-full"
             style="display: none;"
             x-cloak>
            <div class="glass-card rounded-2xl p-4 flex items-center gap-4 shadow-2xl border-l-4"
                 :class="notification.type === 'success' ? 'border-primary' : 'border-red-500'">
                <div class="w-10 h-10 rounded-full flex items-center justify-center shrink-0"
                     :class="notification.type === 'success' ? 'bg-primary/10 text-primary' : 'bg-red-500/10 text-red-500'">
                    <svg x-show="notification.type === 'success'" xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                    </svg>
                    <svg x-show="notification.type === 'error'" xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </div>
                <div class="flex-grow">
                    <p class="text-sm font-bold text-white" x-text="notification.message"></p>
                </div>
                <button @click="notification.show = false" class="text-slate-500 hover:text-white transition-colors">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>

        <header class="h-16 glass border-b border-white/10 flex items-center justify-between px-8 sticky top-0 z-40">
            <button @click="sidebarOpen = !sidebarOpen" class="p-2 rounded-lg hover:bg-white/5 text-slate-400 transition-colors">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h7" />
                </svg>
            </button>
            <div class="flex items-center gap-4">
                <div class="text-sm text-slate-500 font-medium">
                    <?php echo date('l, F j, Y'); ?>
                </div>
            </div>
        </header>

        <main class="p-8 flex-grow overflow-y-auto animate-fade-in">
