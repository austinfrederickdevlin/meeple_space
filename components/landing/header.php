<?php
require_once __DIR__ . '/../../middleware/auth.php';
$authUser = getAuthUser();
$halaman = basename($_SERVER['PHP_SELF']);
?>
<header class="navbar">
    <div class="logo">
        <img src="/assests/images/Logo.png" alt="Meeple Space">
    </div>
    <nav class="nav-links">
        <a href="/index.php" class="<?= $halaman === 'index.php' ? 'active' : '' ?>">HOME</a>
        <a href="/pages/boardgames.php" class="<?= $halaman === 'boardgames.php' ? 'active' : '' ?>">BOARDGAME</a>
        <a href="/pages/menu/menu.php" class="<?= $halaman === 'menu.php' ? 'active' : '' ?>">MENU</a>
        <a href="/pages/booking.php" class="<?= $halaman === 'booking.php' ? 'active' : '' ?>">BOOKING</a>
    </nav>
    <?php if ($authUser): ?>
        <!-- Sudah login. TODO: arahkan ke halaman profil / panel admin kalau sudah dibuat (sementara: log out) -->
        <a href="/actions/auth/logout.php" class="nav-avatar" title="Log out"><?= htmlspecialchars(strtoupper(substr($authUser['username'] ?? 'U', 0, 1)), ENT_QUOTES, 'UTF-8') ?></a>
    <?php else: ?>
        <a href="/pages/auth/login.php" class="btn-auth">Sign Up/Sign In</a>
    <?php endif; ?>
</header>