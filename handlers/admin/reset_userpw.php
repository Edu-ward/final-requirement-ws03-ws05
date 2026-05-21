<?php
session_start();
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

if (!isset($_GET['token']) || !hash_equals($_SESSION['csrf_token'], $_GET['token'])) {
    die("Security Check Failed: Invalid token.");
}
?>
<h2 class="text-2xl font-bold mb-6 text-white text-center tracking-wider">Reset Password</h2>

<form action="resetpw.php" method="post" class="flex flex-col gap-5">
    <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($_SESSION['csrf_token']); ?>">
    <input type="hidden" name="user_id" value="<?php echo htmlspecialchars($_GET['user_id'] ?? ''); ?>">
    <input type="hidden" name="tab" value="<?php echo htmlspecialchars($_GET['tab'] ?? 'users'); ?>">

    <div class="flex flex-col gap-2">
        <label for="password">New Password</label>
        <input type="password" id="password" name="password" required>
    </div>

    <input type="submit" value="Reset Password">
</form>

