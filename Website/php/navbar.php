<?php
if (session_status() === PHP_SESSION_NONE) session_start();
?>
<nav class="top-navbar">
    <div class="nav-left">
        <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>
            <a href="/Website/admin_pages/admin_page.php" class="nav-logo">My Bakery Admin</a>
        <?php else: ?>
            <a href="/Website/pages/user_page.php" class="nav-logo">My Bakery</a>
        <?php endif; ?>
    </div>
    <div class="nav-center">
        <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>
            <a href="/Website/admin_pages/admin_page.php">Dashboard</a>
            <a href="/Website/admin_pages/admin_reviews.php">Reviews</a>
            <a href="/Website/admin_pages/admin_article.php">Products</a>
            <a href="/Website/admin_pages/admin_daily_menu.php">Daily Menu</a>
            <a href="/Website/pages/daily_menu.php">View Daily Menu (User)</a>
        <?php else: ?>
            <a href="/Website/pages/user_page.php">Home</a>
            <a href="/Website/pages/articles.php">Articles</a>
            <a href="/Website/pages/cart.php">Cart</a>
            <a href="/Website/pages/review.php">Reviews</a>
            <a href="/Website/pages/daily_menu.php">Daily Menu</a>
        <?php endif; ?>
    </div>
    <div class="nav-right">
        <span>
            Welcome, <?php echo htmlspecialchars($_SESSION['name'] ?? ''); ?>
        </span>
        <?php if (isset($_SESSION['logged_in']) && $_SESSION['logged_in']): ?>
            <a href="#" id="edit-profile-link">Edit Profile</a>
        <?php endif; ?>
        <a href="/Website/php/logout.php" class="btn btn-logout">Log Out</a>
    </div>
</nav>