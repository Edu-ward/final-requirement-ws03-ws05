<?php 
session_start(); 
if (isset($_SESSION['user_id'])) {
    header("Location: dashboard.php");
    exit();
}

$lockout_until     = $_SESSION['lockout_until'] ?? 0;
$lockout_remaining = max(0, $lockout_until - time());
$is_locked_out     = $lockout_remaining > 0;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inventory System - Login</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="style.css">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: 'hsl(var(--primary) / <alpha-value>)',
                        background: 'hsl(var(--background) / <alpha-value>)',
                    }
                }
            }
        }
    </script>
    <style>
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(16px); }
            to   { opacity: 1; transform: translateY(0); }
        }
        .animate-fade-in { animation: fadeIn 0.5s ease both; }

        @keyframes shake {
            0%, 100% { transform: translateX(0); }
            20%       { transform: translateX(-6px); }
            40%       { transform: translateX(6px); }
            60%       { transform: translateX(-4px); }
            80%       { transform: translateX(4px); }
        }
        .animate-shake { animation: shake 0.4s ease; }

        .strength-seg {
            height: 4px;
            border-radius: 2px;
            flex: 1;
            background: rgba(255,255,255,0.08);
            transition: background 0.3s ease;
        }
    </style>
</head>
<body class="bg-[#0a0c14] text-slate-200 min-h-screen flex items-center justify-center p-4 relative overflow-hidden">
    <div class="absolute top-[-10%] left-[-10%] w-[40%] h-[40%] bg-indigo-600/20 blur-[120px] rounded-full pointer-events-none"></div>
    <div class="absolute bottom-[-10%] right-[-10%] w-[40%] h-[40%] bg-violet-600/10 blur-[120px] rounded-full pointer-events-none"></div>

    <div class="max-w-md w-full glass-card rounded-3xl p-10 relative z-10 animate-fade-in">
        <div class="text-center mb-10">
            <div class="w-16 h-16 bg-gradient-to-br from-indigo-600 to-violet-600 rounded-2xl flex items-center justify-center shadow-2xl shadow-indigo-500/40 mx-auto mb-6 rotate-3 hover:rotate-0 transition-transform duration-300">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                </svg>
            </div>
            <h1 class="text-4xl font-bold text-white mb-3 tracking-tight">Welcome Back</h1>
            <p class="text-slate-400 font-medium">Access your inventory dashboard</p>
        </div>
        
        <form action="auth.php" method="post" class="space-y-6" id="loginForm">

            <?php if (isset($_SESSION['error']) && !$is_locked_out): ?>
                <?php  ?>
                <div class="bg-red-500/10 border border-red-500/20 text-red-400 px-4 py-3 rounded-xl text-sm flex items-start gap-3 animate-shake" id="errorBanner">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 shrink-0 mt-0.5" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd" />
                    </svg>
                    <span><?php echo htmlspecialchars($_SESSION['error']); ?></span>
                </div>
                <?php unset($_SESSION['error']); ?>
            <?php endif; ?>

            <?php if ($is_locked_out): ?>
            
            <div class="bg-amber-500/10 border border-amber-500/20 text-amber-400 px-4 py-4 rounded-xl text-sm" id="lockoutBanner">
                <div class="flex items-center gap-3 mb-3">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 shrink-0" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M5 9V7a5 5 0 0110 0v2a2 2 0 012 2v5a2 2 0 01-2 2H5a2 2 0 01-2-2v-5a2 2 0 012-2zm8-2v2H7V7a3 3 0 016 0z" clip-rule="evenodd" />
                    </svg>
                    <span class="font-bold">Account Temporarily Locked</span>
                </div>
                <p class="text-amber-300/80 text-xs mb-3">Too many failed login attempts. Please wait before trying again.</p>
                <div class="flex items-center gap-3">
                    <div class="flex-1 h-1.5 bg-amber-500/20 rounded-full overflow-hidden">
                        <div id="lockoutBar" class="h-full bg-amber-400 rounded-full transition-all duration-1000" style="width: 100%"></div>
                    </div>
                    <span id="lockoutTimer" class="text-amber-400 font-mono font-bold text-xs w-12 text-right"></span>
                </div>
            </div>
            <?php endif; ?>

            
            <div class="space-y-2">
                <label for="username" class="block text-xs font-semibold text-slate-500 uppercase tracking-wider ml-1">Username</label>
                <div class="relative">
                    <span class="absolute left-4 top-1/2 -translate-y-1/2 text-slate-600">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                        </svg>
                    </span>
                    <input type="text" id="username" name="username" required placeholder="Enter your username"
                           <?php if ($is_locked_out): ?>disabled<?php endif; ?>
                           class="w-full pl-12 pr-5 py-4 rounded-2xl bg-white/5 border border-white/10 text-white placeholder-slate-600 focus:outline-none focus:ring-2 focus:ring-primary/50 focus:border-primary transition-all duration-300 disabled:opacity-40 disabled:cursor-not-allowed">
                </div>
            </div>
            
            
            <div class="space-y-2">
                <label for="password" class="block text-xs font-semibold text-slate-500 uppercase tracking-wider ml-1">Password</label>
                <div class="relative">
                    <span class="absolute left-4 top-1/2 -translate-y-1/2 text-slate-600">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                        </svg>
                    </span>
                    <input type="password" id="password" name="password" required placeholder="••••••••"
                           <?php if ($is_locked_out): ?>disabled<?php endif; ?>
                           class="w-full pl-12 pr-12 py-4 rounded-2xl bg-white/5 border border-white/10 text-white placeholder-slate-600 focus:outline-none focus:ring-2 focus:ring-primary/50 focus:border-primary transition-all duration-300 disabled:opacity-40 disabled:cursor-not-allowed">
                    <button type="button" id="togglePw" tabindex="-1"
                            class="absolute right-4 top-1/2 -translate-y-1/2 text-slate-500 hover:text-slate-300 transition-colors">
                        <svg id="eyeOpen" xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                        </svg>
                        <svg id="eyeClosed" xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 hidden" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21" />
                        </svg>
                    </button>
                </div>
            </div>
            
            <button type="submit" id="submitBtn"
                    <?php if ($is_locked_out): ?>disabled<?php endif; ?>
                    class="w-full bg-gradient-to-r from-indigo-600 to-violet-600 hover:from-indigo-500 hover:to-violet-500 text-white font-bold py-4 px-6 rounded-2xl transition-all duration-300 shadow-xl shadow-indigo-500/25 transform hover:-translate-y-1 disabled:opacity-40 disabled:cursor-not-allowed disabled:transform-none disabled:hover:from-indigo-600 disabled:hover:to-violet-600">
                Sign In to Dashboard
            </button>

            <?php if (!$is_locked_out): ?>
            <p class="text-center text-xs text-slate-600">Protected by rate limiting &amp; brute-force detection</p>
            <?php endif; ?>
        </form>
    </div>

    <script>
        // ── Password visibility toggle ──────────────────────────────────────
        const pwInput   = document.getElementById('password');
        const eyeOpen   = document.getElementById('eyeOpen');
        const eyeClosed = document.getElementById('eyeClosed');
        document.getElementById('togglePw').addEventListener('click', () => {
            const isHidden = pwInput.type === 'password';
            pwInput.type = isHidden ? 'text' : 'password';
            eyeOpen.classList.toggle('hidden', isHidden);
            eyeClosed.classList.toggle('hidden', !isHidden);
        });

        // ── Lockout countdown ───────────────────────────────────────────────
        const lockoutSeconds = <?php echo (int)$lockout_remaining; ?>;
        if (lockoutSeconds > 0) {
            let remaining = lockoutSeconds;
            const timerEl = document.getElementById('lockoutTimer');
            const barEl   = document.getElementById('lockoutBar');
            const submitBtn = document.getElementById('submitBtn');
            const usernameIn = document.getElementById('username');
            const passwordIn = document.getElementById('password');

            function formatTime(s) {
                const m = Math.floor(s / 60);
                const sec = s % 60;
                return (m > 0 ? m + 'm ' : '') + sec + 's';
            }

            function tick() {
                timerEl.textContent = formatTime(remaining);
                barEl.style.width = ((remaining / lockoutSeconds) * 100) + '%';

                if (remaining <= 0) {
                    // Re-enable form
                    submitBtn.disabled = false;
                    usernameIn.disabled = false;
                    passwordIn.disabled = false;
                    submitBtn.classList.remove('opacity-40','cursor-not-allowed');
                    document.getElementById('lockoutBanner').remove();
                    return;
                }
                remaining--;
                setTimeout(tick, 1000);
            }
            tick();
        }
    </script>
</body>
</html>