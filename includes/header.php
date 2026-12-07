<?php
require_once __DIR__ . '/auth.php';
$user = currentUser();
$currentPage = basename($_SERVER['PHP_SELF']);
?>
<header>
    <nav class="navbar">

        <a href="index.php" class="logo">
            Campus<span>Connect</span>
        </a>

        <ul class="nav-links">
            <li><a href="index.php" class="<?= $currentPage === 'index.php' ? 'active' : '' ?>">Home</a></li>
            <li><a href="about.php" class="<?= $currentPage === 'about.php' ? 'active' : '' ?>">About Us</a></li>
            <li><a href="explore.php" class="<?= $currentPage === 'explore.php' ? 'active' : '' ?>">Explore</a></li>
            <li><a href="resources.php" class="<?= $currentPage === 'resources.php' ? 'active' : '' ?>">Resources</a></li>
            <li><a href="connections.php" class="<?= $currentPage === 'connections.php' ? 'active' : '' ?>">Connections</a></li>
        </ul>

        <div class="nav-buttons">
            <button id="theme-toggle" class="theme-toggle">
                🌙
            </button>
            <?php if ($user): ?>
                <?php if ($user['role'] === 'admin'): ?>
                    <a href="admin-dashboard.php" class="login-btn">Admin</a>
                <?php endif; ?>
                <a href="profile.php" class="register-btn"><?= htmlspecialchars($user['full_name']) ?></a>
                <a href="logout.php" class="login-btn">Logout</a>
            <?php else: ?>
                <a href="login.php" class="login-btn">Login</a>
                <a href="register.php" class="register-btn">Join Us</a>
            <?php endif; ?>
        </div>

    </nav>
</header>