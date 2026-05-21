<?php




function renderPasswordStrengthScript() { ?>
<script>
function initPwStrength(inputId, submitId) {
    const input = document.getElementById(inputId);
    const submitBtn = document.getElementById(submitId);
    if (!input || !submitBtn) return;

    const segments = [];
    for (let i = 0; i < 5; i++) {
        segments.push(document.getElementById(inputId + '_seg' + i));
    }
    const label = document.getElementById(inputId + '_lbl');
    
    const rules = [];
    for (let i = 0; i < 5; i++) {
        rules.push(document.getElementById(inputId + '_r' + i));
    }

    input.addEventListener('input', function() {
        const val = input.value;
        const checks = [
            val.length >= 8,
            /[A-Z]/.test(val),
            /[a-z]/.test(val),
            /[0-9]/.test(val),
            /[^A-Za-z0-9]/.test(val)
        ];

        let score = 0;
        checks.forEach((passed, idx) => {
            const ruleEl = rules[idx];
            if (ruleEl) {
                const icon = ruleEl.querySelector('.rule-icon');
                if (passed) {
                    score++;
                    if (icon) {
                        icon.textContent = '✓';
                        icon.className = 'rule-icon w-4 text-center font-bold text-emerald-500';
                    }
                    ruleEl.className = 'flex items-center gap-2 text-xs text-emerald-500 transition-colors';
                } else {
                    if (icon) {
                        icon.textContent = '✗';
                        icon.className = 'rule-icon w-4 text-center font-bold text-slate-500';
                    }
                    ruleEl.className = 'flex items-center gap-2 text-xs text-slate-500 transition-colors';
                }
            }
        });

        const colors = [
            'rgba(255,255,255,0.07)',
            'rgb(239, 68, 68)',
            'rgb(249, 115, 22)',
            'rgb(234, 179, 8)',
            'rgb(59, 130, 246)',
            'rgb(16, 185, 129)'
        ];

        const labelTexts = ['', 'Very Weak', 'Weak', 'Fair', 'Good', 'Strong'];
        const labelColors = ['', 'text-red-500', 'text-orange-500', 'text-yellow-500', 'text-blue-500', 'text-emerald-500'];

        segments.forEach((seg, idx) => {
            if (seg) {
                if (idx < score) {
                    seg.style.background = colors[score];
                } else {
                    seg.style.background = 'rgba(255,255,255,0.07)';
                }
            }
        });

        if (label) {
            label.textContent = labelTexts[score];
            label.className = 'text-xs font-bold transition-colors ' + labelColors[score];
        }

        if (score === 5) {
            submitBtn.disabled = false;
        } else {
            submitBtn.disabled = true;
        }
    });
}
</script>
<?php }


function renderStrengthMeter($inputId, $submitId) { ?>
<div class="mt-3 space-y-2">
    
    <div class="flex gap-1">
        <?php for ($i = 0; $i < 5; $i++): ?>
        <div id="<?php echo $inputId; ?>_seg<?php echo $i; ?>" style="height:4px;flex:1;border-radius:2px;background:rgba(255,255,255,0.07);transition:background 0.25s ease;"></div>
        <?php endfor; ?>
    </div>
    <div class="flex justify-between items-center">
        <span class="text-xs text-slate-600">Password strength</span>
        <span id="<?php echo $inputId; ?>_lbl" class="text-xs font-bold transition-colors"></span>
    </div>
    
    <ul class="space-y-1 pt-1">
        <?php
        $ruleLabels = ['8+ characters','Uppercase letter','Lowercase letter','Number','Special character'];
        foreach ($ruleLabels as $i => $label): ?>
        <li id="<?php echo $inputId; ?>_r<?php echo $i; ?>" class="flex items-center gap-2 text-xs text-slate-500 transition-colors">
            <span class="rule-icon w-4 text-center font-bold">✗</span>
            <span><?php echo $label; ?></span>
        </li>
        <?php endforeach; ?>
    </ul>
</div>
<script>document.addEventListener('DOMContentLoaded', function(){ initPwStrength('<?php echo $inputId; ?>', '<?php echo $submitId; ?>'); });</script>
<?php }


function renderAddItemModal($csrf_token) {
    ?>
    <div x-show="addItemModalOpen" class="fixed inset-0 z-[60] flex items-center justify-center p-4" style="display: none;">
        <div x-show="addItemModalOpen" x-transition.opacity @click="addItemModalOpen = false" class="absolute inset-0 bg-slate-950/40 backdrop-blur-sm"></div>
        <div x-show="addItemModalOpen" x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0 scale-95" x-transition:enter-end="opacity-100 scale-100"
            class="glass-card w-full max-w-lg rounded-2xl overflow-hidden relative z-10 animate-fade-in">
            <div class="p-8">
                <h3 class="text-2xl font-bold text-white mb-2">Add to Inventory</h3>
                <p class="text-slate-500 mb-8">Add a new item to the system inventory.</p>
                <form action="../handlers/admin/register_item.php" method="post" class="space-y-6">
                    <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($csrf_token); ?>">
                    <div class="space-y-2">
                        <label for="item_name" class="block text-xs font-semibold text-slate-500 uppercase tracking-wider ml-1">Item Name</label>
                        <input type="text" id="item_name" name="item_name" required
                            class="w-full px-5 py-4 rounded-2xl bg-white/5 border border-white/10 text-white placeholder-slate-600 focus:outline-none focus:ring-2 focus:ring-primary/50 transition-all">
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <div class="space-y-2">
                            <label for="item_qty" class="block text-xs font-semibold text-slate-500 uppercase tracking-wider ml-1">Quantity</label>
                            <input type="number" id="item_qty" name="item_qty" required
                                class="w-full px-5 py-4 rounded-2xl bg-white/5 border border-white/10 text-white placeholder-slate-600 focus:outline-none focus:ring-2 focus:ring-primary/50 transition-all">
                        </div>
                        <div class="space-y-2">
                            <label for="item_category" class="block text-xs font-semibold text-slate-500 uppercase tracking-wider ml-1">Category</label>
                            <input type="text" id="item_category" name="item_category" required
                                class="w-full px-5 py-4 rounded-2xl bg-white/5 border border-white/10 text-white placeholder-slate-600 focus:outline-none focus:ring-2 focus:ring-primary/50 transition-all">
                        </div>
                    </div>
                    <div class="flex gap-4 pt-4">
                        <button type="button" @click="addItemModalOpen = false" class="flex-1 px-6 py-4 rounded-2xl bg-white/5 hover:bg-white/10 text-white font-bold transition-all border border-white/10">Cancel</button>
                        <button type="submit" class="flex-1 px-6 py-4 rounded-2xl bg-primary hover:bg-primary/90 text-white font-bold transition-all shadow-lg shadow-primary/30">Add to Inventory</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <?php
}


function renderAddUserModal($csrf_token) {
    renderPasswordStrengthScript();
    ?>
    <div x-show="addUserModalOpen" class="fixed inset-0 z-[60] flex items-center justify-center p-4" style="display: none;">
        <div x-show="addUserModalOpen" x-transition.opacity @click="addUserModalOpen = false" class="absolute inset-0 bg-slate-950/40 backdrop-blur-sm"></div>
        <div x-show="addUserModalOpen" x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0 scale-95" x-transition:enter-end="opacity-100 scale-100"
            class="glass-card w-full max-w-lg rounded-2xl overflow-hidden relative z-10 animate-fade-in">
            <div class="p-8">
                <h3 class="text-2xl font-bold text-white mb-2">Register New User</h3>
                <p class="text-slate-500 mb-8">Create a new account for regular system access.</p>
                <form action="../handlers/admin/register_user.php" method="post" class="space-y-6">
                    <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($csrf_token); ?>">
                    <div class="space-y-2">
                        <label for="reg_username" class="block text-xs font-semibold text-slate-500 uppercase tracking-wider ml-1">Username</label>
                        <input type="text" id="reg_username" name="username" required autocomplete="off"
                            class="w-full px-5 py-4 rounded-2xl bg-white/5 border border-white/10 text-white placeholder-slate-600 focus:outline-none focus:ring-2 focus:ring-primary/50 transition-all">
                    </div>
                    <div class="space-y-2">
                        <label for="reg_password" class="block text-xs font-semibold text-slate-500 uppercase tracking-wider ml-1">Initial Password</label>
                        <div class="relative">
                            <input type="password" id="reg_password" name="password" required autocomplete="new-password"
                                class="w-full px-5 py-4 pr-12 rounded-2xl bg-white/5 border border-white/10 text-white placeholder-slate-600 focus:outline-none focus:ring-2 focus:ring-primary/50 transition-all">
                            <button type="button" tabindex="-1" onclick="(function(b){var i=document.getElementById('reg_password');i.type=i.type==='password'?'text':'password';b.textContent=i.type==='password'?'👁':'🙈';})(this)"
                                class="absolute right-4 top-1/2 -translate-y-1/2 text-slate-500 hover:text-slate-300 text-sm transition-colors">👁</button>
                        </div>
                        <?php renderStrengthMeter('reg_password', 'reg_submit'); ?>
                    </div>
                    <div class="flex gap-4 pt-4">
                        <button type="button" @click="addUserModalOpen = false" class="flex-1 px-6 py-4 rounded-2xl bg-white/5 hover:bg-white/10 text-white font-bold transition-all border border-white/10">Cancel</button>
                        <button id="reg_submit" type="submit" disabled class="flex-1 px-6 py-4 rounded-2xl bg-primary hover:bg-primary/90 text-white font-bold transition-all shadow-lg shadow-primary/30 disabled:opacity-40 disabled:cursor-not-allowed">Create Account</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <?php
}


function renderResetPasswordModal($csrf_token, $tab = 'users', $handler = '../handlers/admin/resetpw.php') {
    renderPasswordStrengthScript();
    ?>
    <div x-show="resetPasswordModal.open" class="fixed inset-0 z-[60] flex items-center justify-center p-4" style="display: none;" x-cloak>
        <div x-show="resetPasswordModal.open" x-transition.opacity @click="resetPasswordModal.open = false" class="absolute inset-0 bg-slate-950/40 backdrop-blur-sm"></div>
        <div x-show="resetPasswordModal.open" x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0 scale-95" x-transition:enter-end="opacity-100 scale-100"
             class="glass-card w-full max-w-lg rounded-2xl overflow-hidden relative z-10 animate-fade-in">
            <div class="p-8">
                <h3 class="text-2xl font-bold text-white mb-2">Reset Password</h3>
                <p class="text-slate-500 mb-8">Set a new password for <span class="text-primary font-bold" x-text="resetPasswordModal.username"></span>.</p>
                <form action="<?php echo htmlspecialchars($handler); ?>" method="post" class="space-y-6">
                    <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($csrf_token); ?>">
                    <input type="hidden" name="user_id" :value="resetPasswordModal.userId">
                    <input type="hidden" name="tab" value="<?php echo $tab; ?>">
                    <div class="space-y-2">
                        <label for="new_password" class="block text-xs font-semibold text-slate-500 uppercase tracking-wider ml-1">New Password</label>
                        <div class="relative">
                            <input type="password" id="new_password" name="password" required autocomplete="new-password"
                                   class="w-full px-5 py-4 pr-12 rounded-2xl bg-white/5 border border-white/10 text-white placeholder-slate-600 focus:outline-none focus:ring-2 focus:ring-primary/50 transition-all">
                            <button type="button" tabindex="-1" onclick="(function(b){var i=document.getElementById('new_password');i.type=i.type==='password'?'text':'password';b.textContent=i.type==='password'?'👁':'🙈';})(this)"
                                class="absolute right-4 top-1/2 -translate-y-1/2 text-slate-500 hover:text-slate-300 text-sm transition-colors">👁</button>
                        </div>
                        <?php renderStrengthMeter('new_password', 'resetpw_submit'); ?>
                    </div>
                    <div class="flex gap-4 pt-4">
                        <button type="button" @click="resetPasswordModal.open = false" 
                                class="flex-1 px-6 py-4 rounded-2xl bg-white/5 hover:bg-white/10 text-white font-bold transition-all border border-white/10">Cancel</button>
                        <button id="resetpw_submit" type="submit" disabled
                                class="flex-1 px-6 py-4 rounded-2xl bg-primary hover:bg-primary/90 text-white font-bold transition-all shadow-lg shadow-primary/30 disabled:opacity-40 disabled:cursor-not-allowed">Update Password</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <?php
}


function renderEditItemModal($csrf_token) {
    ?>
    <div x-show="editItemModal.open" class="fixed inset-0 z-[60] flex items-center justify-center p-4" style="display: none;" x-cloak>
        <div x-show="editItemModal.open" x-transition.opacity @click="editItemModal.open = false" class="absolute inset-0 bg-slate-950/40 backdrop-blur-sm"></div>
        <div x-show="editItemModal.open" x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0 scale-95" x-transition:enter-end="opacity-100 scale-100"
             class="glass-card w-full max-w-lg rounded-2xl overflow-hidden relative z-10 animate-fade-in">
            <div class="p-8">
                <h3 class="text-2xl font-bold text-white mb-2">Edit Inventory Item</h3>
                <p class="text-slate-500 mb-8">Modify the details of <span class="text-white font-medium" x-text="editItemModal.name"></span>.</p>
                <form action="../handlers/admin/submit_edit.php" method="post" class="space-y-6">
                    <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($csrf_token); ?>">
                    <input type="hidden" name="item_id" :value="editItemModal.id">
                    <input type="hidden" name="tab" value="inventory">
                    <div class="space-y-2">
                        <label for="edit_item_name" class="block text-xs font-semibold text-slate-500 uppercase tracking-wider ml-1">Item Name</label>
                        <input type="text" id="edit_item_name" name="item_name" x-model="editItemModal.name" required
                               class="w-full px-5 py-4 rounded-2xl bg-white/5 border border-white/10 text-white placeholder-slate-600 focus:outline-none focus:ring-2 focus:ring-primary/50 transition-all">
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <div class="space-y-2">
                            <label for="edit_item_qty" class="block text-xs font-semibold text-slate-500 uppercase tracking-wider ml-1">Quantity</label>
                            <input type="number" id="edit_item_qty" name="item_qty" x-model="editItemModal.qty" required
                                   class="w-full px-5 py-4 rounded-2xl bg-white/5 border border-white/10 text-white placeholder-slate-600 focus:outline-none focus:ring-2 focus:ring-primary/50 transition-all">
                        </div>
                        <div class="space-y-2">
                            <label for="edit_item_category" class="block text-xs font-semibold text-slate-500 uppercase tracking-wider ml-1">Category</label>
                            <input type="text" id="edit_item_category" name="item_category" x-model="editItemModal.category" required
                                   class="w-full px-5 py-4 rounded-2xl bg-white/5 border border-white/10 text-white placeholder-slate-600 focus:outline-none focus:ring-2 focus:ring-primary/50 transition-all">
                        </div>
                    </div>
                    <div class="flex gap-4 pt-4">
                        <button type="button" @click="editItemModal.open = false" 
                                class="flex-1 px-6 py-4 rounded-2xl bg-white/5 hover:bg-white/10 text-white font-bold transition-all border border-white/10">Cancel</button>
                        <button type="submit" 
                                class="flex-1 px-6 py-4 rounded-2xl bg-primary hover:bg-primary/90 text-white font-bold transition-all shadow-lg shadow-primary/30">Save Changes</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <?php
}


function renderPendingRequestsModal($pendingItems, $hashids, $csrf_token) {
    ?>
    <div x-show="pendingModalOpen" class="fixed inset-0 z-[60] flex items-center justify-center p-4" x-cloak>
        <div x-show="pendingModalOpen" x-transition.opacity @click="pendingModalOpen = false" class="absolute inset-0 bg-slate-950/40 backdrop-blur-sm"></div>
        <div x-show="pendingModalOpen" x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0 scale-95" x-transition:enter-end="opacity-100 scale-100"
             class="glass-card w-full max-w-2xl rounded-3xl overflow-hidden relative z-10 animate-fade-in max-h-[80vh] flex flex-col">
            <div class="px-8 py-6 border-b border-white/5 flex items-center justify-between bg-amber-500/[0.03]">
                <div>
                    <h3 class="text-2xl font-bold text-white">Pending Requests</h3>
                    <p class="text-slate-500 text-sm">Review and approve incoming inventory items.</p>
                </div>
                <button @click="pendingModalOpen = false" class="p-2 rounded-xl bg-white/5 hover:bg-white/10 text-slate-400 transition-all">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
                </button>
            </div>
            <div class="p-0 overflow-y-auto flex-grow">
                <table class="min-w-full">
                    <thead class="sticky top-0 bg-background/80 backdrop-blur-md z-10">
                        <tr>
                            <th class="px-8 py-4 text-left w-10">
                                <input type="checkbox" 
                                       @change="$el.checked ? selectedPending = <?php 
                                            $ids = [];
                                            $pendingItems->data_seek(0);
                                            while($r = $pendingItems->fetch_assoc()) $ids[] = $hashids->encode($r['item_id']);
                                            echo htmlspecialchars(json_encode($ids), ENT_QUOTES, 'UTF-8');
                                        ?> : selectedPending = []"
                                       :checked="selectedPending.length === <?php echo $pendingItems->num_rows; ?> && <?php echo $pendingItems->num_rows; ?> > 0"
                                       class="rounded border-white/10 bg-white/5 text-primary focus:ring-primary/50">
                            </th>
                            <th class="px-8 py-4 text-left">Name</th>
                            <th class="px-8 py-4 text-left">Qty</th>
                            <th class="px-8 py-4 text-left">Requested By</th>
                            <th class="px-8 py-4 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-white/5">
                        <?php
                        if ($pendingItems->num_rows > 0) {
                            $pendingItems->data_seek(0);
                            while ($row = $pendingItems->fetch_assoc()) {
                                $hashed_id = $hashids->encode($row["item_id"]);
                                ?>
                                <tr class="hover:bg-white/[0.02] transition-colors">
                                    <td class="px-8 py-4"><input type="checkbox" value="<?php echo $hashed_id; ?>" x-model="selectedPending" class="rounded border-white/10 bg-white/5 text-primary focus:ring-primary/50"></td>
                                    <td class="px-8 py-4"><span class="font-medium text-white"><?php echo htmlspecialchars($row["item_name"]); ?></span></td>
                                    <td class="px-8 py-4"><span class="text-slate-400"><?php echo htmlspecialchars($row["item_qty"]); ?></span></td>
                                    <td class="px-8 py-4">
                                        <div class="flex items-center gap-2">
                                            <div class="w-6 h-6 rounded-full bg-primary/10 flex items-center justify-center text-[10px] font-bold text-primary">
                                                <?php echo strtoupper(substr($row["requester_name"] ?? 'U', 0, 1)); ?>
                                            </div>
                                            <span class="text-xs text-slate-400 font-medium"><?php echo htmlspecialchars($row["requester_name"] ?? 'Unknown User'); ?></span>
                                        </div>
                                    </td>
                                    <td class="px-8 py-4 text-right space-x-4">
                                        <button @click="triggerConfirm('Approve Request', 'Do you want to approve this item request?', '../handlers/admin/approve_item.php?item_id=<?php echo $hashed_id; ?>&token=<?php echo $csrf_token; ?>&tab=inventory&modal=pending')" class="text-green-500 hover:text-green-400 transition-colors text-xs font-bold uppercase tracking-wider">Approve</button>
                                        <button @click="triggerConfirm('Decline Request', 'Are you sure you want to decline this request?', '../handlers/admin/decline_item.php?item_id=<?php echo $hashed_id; ?>&token=<?php echo $csrf_token; ?>&tab=inventory&modal=pending')" class="text-red-500 hover:text-red-400 transition-colors text-xs font-bold uppercase tracking-wider">Decline</button>
                                    </td>
                                </tr>
                                <?php
                            }
                        } else {
                            echo "<tr><td colspan='4' class='text-center py-20 text-slate-500'>No pending items</td></tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
            <div x-show="selectedPending.length > 0" x-transition:enter="ease-out duration-200" x-transition:enter-start="translate-y-full" x-transition:enter-end="translate-y-0"
                 class="p-6 bg-primary/5 border-t border-primary/20 flex items-center justify-between animate-fade-in sticky bottom-0 z-20 backdrop-blur-md">
                <span class="text-sm font-bold text-primary"><span x-text="selectedPending.length"></span> items selected</span>
                <div class="flex gap-4">
                    <button @click="triggerConfirm('Approve Selected', 'Approve all selected requests?', '../handlers/admin/bulk_approve.php?ids=' + selectedPending.join(',') + '&token=<?php echo $csrf_token; ?>&modal=pending')"
                            class="px-6 py-2 rounded-xl bg-green-500 text-white font-bold text-sm shadow-lg shadow-green-500/20 hover:bg-green-600 transition-all">Approve Selected</button>
                    <button @click="triggerConfirm('Decline Selected', 'Decline all selected requests?', '../handlers/admin/bulk_decline.php?ids=' + selectedPending.join(',') + '&token=<?php echo $csrf_token; ?>&modal=pending')"
                            class="px-6 py-2 rounded-xl bg-red-500 text-white font-bold text-sm shadow-lg shadow-red-500/20 hover:bg-red-600 transition-all">Decline Selected</button>
                </div>
            </div>
        </div>
    </div>
    <?php
}


function renderArchivedInventoryModal($archivedItems, $hashids, $csrf_token) {
    ?>
    <div x-show="archiveModalOpen" class="fixed inset-0 z-[60] flex items-center justify-center p-4" x-cloak>
        <div x-show="archiveModalOpen" x-transition.opacity @click="archiveModalOpen = false" class="absolute inset-0 bg-slate-950/40 backdrop-blur-sm"></div>
        <div x-show="archiveModalOpen" x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0 scale-95" x-transition:enter-end="opacity-100 scale-100"
             class="glass-card w-full max-w-2xl rounded-3xl overflow-hidden relative z-10 animate-fade-in max-h-[80vh] flex flex-col">
            <div class="px-8 py-6 border-b border-white/5 flex items-center justify-between">
                <div>
                    <h3 class="text-2xl font-bold text-white">Archived Inventory</h3>
                    <p class="text-slate-500 text-sm">View and restore previously archived items.</p>
                </div>
                <button @click="archiveModalOpen = false" class="p-2 rounded-xl bg-white/5 hover:bg-white/10 text-slate-400 transition-all">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
                </button>
            </div>
            <div class="p-0 overflow-y-auto flex-grow">
                <table class="min-w-full">
                    <thead class="sticky top-0 bg-background/80 backdrop-blur-md z-10">
                        <tr>
                            <th class="px-8 py-4 text-left w-10">
                                <input type="checkbox" 
                                       @change="$el.checked ? selectedArchived = <?php 
                                            $ids = [];
                                            $archivedItems->data_seek(0);
                                            while($r = $archivedItems->fetch_assoc()) $ids[] = $hashids->encode($r['item_id']);
                                            echo htmlspecialchars(json_encode($ids), ENT_QUOTES, 'UTF-8');
                                        ?> : selectedArchived = []"
                                       :checked="selectedArchived.length === <?php echo $archivedItems->num_rows; ?> && <?php echo $archivedItems->num_rows; ?> > 0"
                                       class="rounded border-white/10 bg-white/5 text-primary focus:ring-primary/50">
                            </th>
                            <th class="px-8 py-4 text-left">Name</th>
                            <th class="px-8 py-4 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-white/5">
                        <?php
                        if ($archivedItems->num_rows > 0) {
                            $archivedItems->data_seek(0);
                            while ($row = $archivedItems->fetch_assoc()) {
                                $hashed_id = $hashids->encode($row["item_id"]);
                                ?>
                                <tr class="hover:bg-white/[0.02] transition-colors">
                                    <td class="px-8 py-4"><input type="checkbox" value="<?php echo $hashed_id; ?>" x-model="selectedArchived" class="rounded border-white/10 bg-white/5 text-primary focus:ring-primary/50"></td>
                                    <td class="px-8 py-4"><span class="text-slate-400 font-medium"><?php echo htmlspecialchars($row["item_name"]); ?></span></td>
                                    <td class="px-8 py-4 text-right space-x-4">
                                        <button @click="triggerConfirm('Restore Item', 'Bring this item back to active inventory?', '../handlers/admin/restore_item.php?item_id=<?php echo $hashed_id; ?>&token=<?php echo $csrf_token; ?>&tab=inventory&modal=archive')" class="text-primary hover:text-primary/80 transition-colors text-xs font-bold uppercase tracking-wider">Restore</button>
                                        <button @click="triggerConfirm('Permanent Delete', 'This action cannot be undone. Delete this item forever?', '../handlers/admin/delete_item.php?item_id=<?php echo $hashed_id; ?>&token=<?php echo $csrf_token; ?>&tab=inventory&modal=archive')" class="text-red-500/50 hover:text-red-500 transition-colors text-xs font-bold uppercase tracking-wider">Delete</button>
                                    </td>
                                </tr>
                                <?php
                            }
                        } else {
                            echo "<tr><td colspan='3' class='text-center py-20 text-slate-500'>Empty archive</td></tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
            <div x-show="selectedArchived.length > 0" x-transition:enter="ease-out duration-200" x-transition:enter-start="translate-y-full" x-transition:enter-end="translate-y-0"
                 class="p-6 bg-primary/5 border-t border-primary/20 flex items-center justify-between animate-fade-in sticky bottom-0 z-20 backdrop-blur-md">
                <span class="text-sm font-bold text-primary"><span x-text="selectedArchived.length"></span> items selected</span>
                <div class="flex gap-4">
                    <button @click="triggerConfirm('Restore Selected', 'Restore all selected items?', '../handlers/admin/bulk_restore.php?ids=' + selectedArchived.join(',') + '&token=<?php echo $csrf_token; ?>&modal=archive')"
                            class="px-6 py-2 rounded-xl bg-primary text-white font-bold text-sm shadow-lg shadow-primary/20 hover:bg-primary/90 transition-all">Restore Selected</button>
                    <button @click="triggerConfirm('Delete Selected', 'Permanently delete all selected items?', '../handlers/admin/bulk_delete.php?ids=' + selectedArchived.join(',') + '&token=<?php echo $csrf_token; ?>&modal=archive')"
                            class="px-6 py-2 rounded-xl bg-red-500 text-white font-bold text-sm shadow-lg shadow-red-500/20 hover:bg-red-600 transition-all">Delete Selected</button>
                </div>
            </div>
        </div>
    </div>
    <?php
}


function renderArchivedUsersModal($archivedUsers, $hashids, $csrf_token) {
    ?>
    <div x-show="userArchiveModalOpen" class="fixed inset-0 z-[60] flex items-center justify-center p-4" x-cloak>
        <div x-show="userArchiveModalOpen" x-transition.opacity @click="userArchiveModalOpen = false" class="absolute inset-0 bg-slate-950/40 backdrop-blur-sm"></div>
        <div x-show="userArchiveModalOpen" x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0 scale-95" x-transition:enter-end="opacity-100 scale-100"
             class="glass-card w-full max-w-2xl rounded-3xl overflow-hidden relative z-10 animate-fade-in max-h-[80vh] flex flex-col">
            <div class="px-8 py-6 border-b border-white/5 flex items-center justify-between">
                <div>
                    <h3 class="text-2xl font-bold text-white">Archived Users</h3>
                    <p class="text-slate-500 text-sm">Manage deactivated regular user accounts.</p>
                </div>
                <button @click="userArchiveModalOpen = false" class="p-2 rounded-xl bg-white/5 hover:bg-white/10 text-slate-400 transition-all">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
                </button>
            </div>
            <div class="p-0 overflow-y-auto flex-grow">
                <table class="min-w-full">
                    <thead class="sticky top-0 bg-background/80 backdrop-blur-md z-10">
                        <tr>
                            <th class="px-8 py-4 text-left w-10">
                                <input type="checkbox" 
                                       @change="$el.checked ? selectedArchivedUsers = <?php 
                                            $u_ids = [];
                                            $archivedUsers->data_seek(0);
                                            while($r = $archivedUsers->fetch_assoc()) $u_ids[] = $hashids->encode($r['user_id']);
                                            echo htmlspecialchars(json_encode($u_ids), ENT_QUOTES, 'UTF-8');
                                       ?> : selectedArchivedUsers = []"
                                       :checked="selectedArchivedUsers.length === <?php echo $archivedUsers->num_rows; ?> && <?php echo $archivedUsers->num_rows; ?> > 0"
                                       class="rounded border-white/10 bg-white/5 text-primary focus:ring-primary/50">
                            </th>
                            <th class="px-8 py-4 text-left">Username</th>
                            <th class="px-8 py-4 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-white/5">
                        <?php
                        if ($archivedUsers->num_rows > 0) {
                            $archivedUsers->data_seek(0);
                            while ($row = $archivedUsers->fetch_assoc()) {
                                $hashed_user_id = $hashids->encode($row["user_id"]);
                                ?>
                                <tr class="hover:bg-white/[0.02] transition-colors">
                                    <td class="px-8 py-4"><input type="checkbox" value="<?php echo $hashed_user_id; ?>" x-model="selectedArchivedUsers" class="rounded border-white/10 bg-white/5 text-primary focus:ring-primary/50"></td>
                                    <td class="px-8 py-4"><span class="text-slate-500 font-medium"><?php echo htmlspecialchars($row["user_name"]); ?></span></td>
                                    <td class="px-8 py-4 text-right space-x-4">
                                        <button @click="triggerConfirm('Restore User', 'Restore this user account to active status?', '../handlers/admin/restore_user.php?user_id=<?php echo $hashed_user_id; ?>&token=<?php echo $csrf_token; ?>&tab=users&modal=user_archive')" class="text-primary hover:text-primary/80 transition-colors text-xs font-bold uppercase tracking-wider">Restore</button>
                                        <button @click="triggerConfirm('Delete User', 'This will permanently delete the user account. Continue?', '../handlers/admin/delete_user.php?user_id=<?php echo $hashed_user_id; ?>&token=<?php echo $csrf_token; ?>&tab=users&modal=user_archive')" class="text-red-500/50 hover:text-red-500 transition-colors text-xs font-bold uppercase tracking-wider">Delete</button>
                                    </td>
                                </tr>
                                <?php
                            }
                        } else {
                            echo "<tr><td colspan='3' class='text-center py-20 text-slate-500'>No archived users</td></tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
            <div x-show="selectedArchivedUsers.length > 0" x-transition:enter="ease-out duration-200" x-transition:enter-start="translate-y-full" x-transition:enter-end="translate-y-0"
                 class="p-6 bg-primary/5 border-t border-primary/20 flex items-center justify-between animate-fade-in sticky bottom-0 z-20 backdrop-blur-md">
                <span class="text-sm font-bold text-primary"><span x-text="selectedArchivedUsers.length"></span> users selected</span>
                <div class="flex gap-4">
                    <button @click="triggerConfirm('Restore Selected', 'Restore all selected user accounts?', '../handlers/admin/bulk_restore_user.php?ids=' + selectedArchivedUsers.join(',') + '&token=<?php echo $csrf_token; ?>&modal=user_archive')"
                            class="px-6 py-2 rounded-xl bg-primary text-white font-bold text-sm shadow-lg shadow-primary/20 hover:bg-primary/90 transition-all">Restore Selected</button>
                    <button @click="triggerConfirm('Delete Selected', 'Permanently delete all selected user accounts?', '../handlers/admin/bulk_delete_user.php?ids=' + selectedArchivedUsers.join(',') + '&token=<?php echo $csrf_token; ?>&modal=user_archive')"
                            class="px-6 py-2 rounded-xl bg-red-500 text-white font-bold text-sm shadow-lg shadow-red-500/20 hover:bg-red-600 transition-all">Delete Selected</button>
                </div>
            </div>
        </div>
    </div>
    <?php
}


function renderAddAdminModal($csrf_token) {
    renderPasswordStrengthScript();
    ?>
    <div x-show="addAdminModalOpen" class="fixed inset-0 z-[60] flex items-center justify-center p-4" style="display: none;">
        <div x-show="addAdminModalOpen" x-transition.opacity @click="addAdminModalOpen = false" class="absolute inset-0 bg-slate-950/40 backdrop-blur-sm"></div>
        <div x-show="addAdminModalOpen" x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0 scale-95" x-transition:enter-end="opacity-100 scale-100"
            class="glass-card w-full max-w-lg rounded-2xl overflow-hidden relative z-10 animate-fade-in">
            <div class="p-8">
                <h3 class="text-2xl font-bold text-white mb-2">Add New Administrator</h3>
                <p class="text-slate-500 mb-8">Create a new admin account with full management access.</p>
                <form action="../handlers/superadmin/addadmin.php" method="post" class="space-y-6">
                    <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($csrf_token); ?>">
                    <div class="space-y-2">
                        <label for="adm_username" class="block text-xs font-semibold text-slate-500 uppercase tracking-wider ml-1">Username</label>
                        <input type="text" id="adm_username" name="username" required autocomplete="off"
                            class="w-full px-5 py-4 rounded-2xl bg-white/5 border border-white/10 text-white placeholder-slate-600 focus:outline-none focus:ring-2 focus:ring-primary/50 transition-all">
                    </div>
                    <div class="space-y-2">
                        <label for="adm_password" class="block text-xs font-semibold text-slate-500 uppercase tracking-wider ml-1">Initial Password</label>
                        <div class="relative">
                            <input type="password" id="adm_password" name="password" required autocomplete="new-password"
                                class="w-full px-5 py-4 pr-12 rounded-2xl bg-white/5 border border-white/10 text-white placeholder-slate-600 focus:outline-none focus:ring-2 focus:ring-primary/50 transition-all">
                            <button type="button" tabindex="-1" onclick="(function(b){var i=document.getElementById('adm_password');i.type=i.type==='password'?'text':'password';b.textContent=i.type==='password'?'👁':'🙈';})(this)"
                                class="absolute right-4 top-1/2 -translate-y-1/2 text-slate-500 hover:text-slate-300 text-sm transition-colors">👁</button>
                        </div>
                        <?php renderStrengthMeter('adm_password', 'adm_submit'); ?>
                    </div>
                    <div class="flex gap-4 pt-4">
                        <button type="button" @click="addAdminModalOpen = false" class="flex-1 px-6 py-4 rounded-2xl bg-white/5 hover:bg-white/10 text-white font-bold transition-all border border-white/10">Cancel</button>
                        <button id="adm_submit" type="submit" disabled class="flex-1 px-6 py-4 rounded-2xl bg-primary hover:bg-primary/90 text-white font-bold transition-all shadow-lg shadow-primary/30 disabled:opacity-40 disabled:cursor-not-allowed">Create Account</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <?php
}


function renderUserAddItemModal($csrf_token) {
    ?>
    <div x-show="addItemModalOpen" class="fixed inset-0 z-[60] flex items-center justify-center p-4" style="display: none;">
        <div x-show="addItemModalOpen" x-transition.opacity @click="addItemModalOpen = false" class="absolute inset-0 bg-background/80 backdrop-blur-sm"></div>
        <div x-show="addItemModalOpen" x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0 scale-95" x-transition:enter-end="opacity-100 scale-100"
             class="glass-card w-full max-w-lg rounded-2xl overflow-hidden relative z-10 animate-fade-in">
            <div class="p-8">
                <h3 class="text-2xl font-bold text-white mb-2">Request New Item</h3>
                <p class="text-slate-500 mb-8">Submit a request to add a new item to the inventory system.</p>
                <form action="../handlers/regular/push_item.php" method="post" class="space-y-6">
                    <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($csrf_token); ?>">
                    <div class="space-y-2">
                        <label for="item_name" class="block text-xs font-semibold text-slate-500 uppercase tracking-wider ml-1">Item Name</label>
                        <input type="text" id="item_name" name="item_name" required placeholder="e.g. Mechanical Keyboard"
                               class="w-full px-5 py-4 rounded-2xl bg-white/5 border border-white/10 text-white placeholder-slate-600 focus:outline-none focus:ring-2 focus:ring-primary/50 transition-all">
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <div class="space-y-2">
                            <label for="item_qty" class="block text-xs font-semibold text-slate-500 uppercase tracking-wider ml-1">Quantity</label>
                            <input type="number" id="item_qty" name="item_qty" required
                                   class="w-full px-5 py-4 rounded-2xl bg-white/5 border border-white/10 text-white placeholder-slate-600 focus:outline-none focus:ring-2 focus:ring-primary/50 transition-all">
                        </div>
                        <div class="space-y-2">
                            <label for="item_category" class="block text-xs font-semibold text-slate-500 uppercase tracking-wider ml-1">Category</label>
                            <input type="text" id="item_category" name="item_category" required placeholder="e.g. Peripherals"
                                   class="w-full px-5 py-4 rounded-2xl bg-white/5 border border-white/10 text-white placeholder-slate-600 focus:outline-none focus:ring-2 focus:ring-primary/50 transition-all">
                        </div>
                    </div>
                    <div class="flex gap-4 pt-4">
                        <button type="button" @click="addItemModalOpen = false" class="flex-1 px-6 py-4 rounded-2xl bg-white/5 hover:bg-white/10 text-white font-bold transition-all border border-white/10">Cancel</button>
                        <button type="submit" class="flex-1 px-6 py-4 rounded-2xl bg-primary hover:bg-primary/90 text-white font-bold transition-all shadow-lg shadow-primary/30">Submit Request</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <?php
}


function renderArchivedAdminsModal($archivedUsers, $hashids, $csrf_token) {
    ?>
    <div x-show="archiveModalOpen" class="fixed inset-0 z-[60] flex items-center justify-center p-4" x-cloak>
        <div x-show="archiveModalOpen" x-transition.opacity @click="archiveModalOpen = false" class="absolute inset-0 bg-slate-950/40 backdrop-blur-sm"></div>
        <div x-show="archiveModalOpen" x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0 scale-95" x-transition:enter-end="opacity-100 scale-100"
             class="glass-card w-full max-w-2xl rounded-3xl overflow-hidden relative z-10 animate-fade-in max-h-[80vh] flex flex-col">
            <div class="px-8 py-6 border-b border-white/5 flex items-center justify-between">
                <div>
                    <h3 class="text-2xl font-bold text-white">Deactivated Administrators</h3>
                    <p class="text-slate-500 text-sm">Review and restore access for inactive admin accounts.</p>
                </div>
                <button @click="archiveModalOpen = false" class="p-2 rounded-xl bg-white/5 hover:bg-white/10 text-slate-400 transition-all">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
                </button>
            </div>
            <div class="p-0 overflow-y-auto flex-grow">
                <table class="min-w-full">
                    <thead class="sticky top-0 bg-background/80 backdrop-blur-md z-10">
                        <tr>
                            <th class="px-8 py-4 text-left w-10">
                                <input type="checkbox" 
                                       @change="$el.checked ? selectedArchivedAdmins = <?php 
                                            $adm_ids = [];
                                            $archivedUsers->data_seek(0);
                                            while($r = $archivedUsers->fetch_assoc()) $adm_ids[] = $hashids->encode($r['user_id']);
                                            echo htmlspecialchars(json_encode($adm_ids), ENT_QUOTES, 'UTF-8');
                                       ?> : selectedArchivedAdmins = []"
                                       :checked="selectedArchivedAdmins.length === <?php echo $archivedUsers->num_rows; ?> && <?php echo $archivedUsers->num_rows; ?> > 0"
                                       class="rounded border-white/10 bg-white/5 text-primary focus:ring-primary/50">
                            </th>
                            <th class="px-8 py-4 text-left">Username</th>
                            <th class="px-8 py-4 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-white/5">
                        <?php
                        if ($archivedUsers->num_rows > 0) {
                            $archivedUsers->data_seek(0);
                            while ($row = $archivedUsers->fetch_assoc()) {
                                $hashed_id = $hashids->encode($row["user_id"]);
                                ?>
                                <tr class="hover:bg-white/[0.02] transition-colors">
                                    <td class="px-8 py-4"><input type="checkbox" value="<?php echo $hashed_id; ?>" x-model="selectedArchivedAdmins" class="rounded border-white/10 bg-white/5 text-primary focus:ring-primary/50"></td>
                                    <td class="px-8 py-4"><span class="font-medium text-white"><?php echo htmlspecialchars($row["user_name"]); ?></span></td>
                                    <td class="px-8 py-4 text-right">
                                        <button @click="triggerConfirm('Restore Access', 'Restore this administrator\'s access to the system?', '../handlers/superadmin/restore_admin.php?user_id=<?php echo $hashed_id; ?>&token=<?php echo $csrf_token; ?>&modal=archive')" class="text-primary hover:text-primary/80 transition-colors text-xs font-bold uppercase tracking-wider">Restore Access</button>
                                    </td>
                                </tr>
                                <?php
                            }
                        } else {
                            echo "<tr><td colspan='3' class='text-center py-20 text-slate-500'>No archived administrators</td></tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
            <div x-show="selectedArchivedAdmins.length > 0" x-transition:enter="ease-out duration-200" x-transition:enter-start="translate-y-full" x-transition:enter-end="translate-y-0"
                 class="p-6 bg-primary/5 border-t border-primary/20 flex items-center justify-between animate-fade-in sticky bottom-0 z-20 backdrop-blur-md">
                <span class="text-sm font-bold text-primary"><span x-text="selectedArchivedAdmins.length"></span> admins selected</span>
                <div class="flex gap-4">
                    <button @click="triggerConfirm('Restore Selected', 'Restore access for all selected administrators?', '../handlers/superadmin/bulk_restore_admin.php?ids=' + selectedArchivedAdmins.join(',') + '&token=<?php echo $csrf_token; ?>&modal=archive')"
                            class="px-6 py-2 rounded-xl bg-primary text-white font-bold text-sm shadow-lg shadow-primary/20 hover:bg-primary/90 transition-all">Restore Selected</button>
                </div>
            </div>
        </div>
    </div>
    <?php
}
