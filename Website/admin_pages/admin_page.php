<?php
session_start();
require_once '../php/config.php';

// Check if user is authenticated
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header("Location: ../index.php");
    exit();
}

// Check if user is admin
if ($_SESSION['role'] !== 'admin') {
    header("Location: ../pages/user_page.php");
    exit();
}

// Check if email is set
if (!isset($_SESSION['email'])) {
    header("Location: ../index.php");
    exit();
}

$email = $_SESSION['email'];
$query = "SELECT first_name, last_name, role FROM users WHERE email='$email'";
$result = mysqli_query($conn, $query);
if ($result && mysqli_num_rows($result) > 0) {
    $user = mysqli_fetch_assoc($result);
    $role = $user['role'];
    $name = $user['first_name'];
} else {
    echo "Unknown";
    exit();
}

// Get dashboard statistics
$total_products = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM products"))[0];
$total_reviews = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM reviews"))[0];
$total_users = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM users"))[0];
$today = date('Y-m-d');
$menu_today = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM daily_menu WHERE menu_date='$today'"))[0];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../css/style.css">
    <title>Admin Dashboard</title>
</head>
<body>
    <?php include $_SERVER['DOCUMENT_ROOT'] . '/Website/php/navbar.php'; ?>
    <main>
        <div class="admin-dashboard-container">
            <div class="welcome-message">
                <h2>
                    Welcome <?php echo htmlspecialchars($name); ?> to Admin Dashboard
                </h2>
            </div>
            <h2 class="dashboard-title">
                <span>Admin Dashboard</span>
            </h2>
            <div class="dashboard-cards">
                <div class="dashboard-card">
                    <div class="dashboard-icon">🛒</div>
                    <b>Products</b><br>
                    <span><?php echo $total_products; ?></span>
                </div>
                <div class="dashboard-card">
                    <div class="dashboard-icon">⭐</div>
                    <b>Reviews</b><br>
                    <span><?php echo $total_reviews; ?></span>
                </div>
                <div class="dashboard-card">
                    <div class="dashboard-icon">👤</div>
                    <b>Users</b><br>
                    <span><?php echo $total_users; ?></span>
                </div>
                <div class="dashboard-card">
                    <div class="dashboard-icon">📅</div>
                    <b>Today's Menu</b><br>
                    <span><?php echo $menu_today; ?></span>
                </div>
            </div>
            <div class="dashboard-links">
                <a href="admin_reviews.php" class="btn dashboard-btn">Manage Reviews</a>
                <a href="admin_article.php" class="btn dashboard-btn">Manage Products</a>
                <a href="admin_daily_menu.php" class="btn dashboard-btn">Set Daily Menu</a>
            </div>
            <div class="dashboard-latest-reviews">
                <h3>Latest Reviews</h3>
                <?php
                $latest_reviews = mysqli_query($conn, "SELECT r.review_text, r.rating, r.username, p.name FROM reviews r JOIN products p ON r.product_id=p.id ORDER BY r.id DESC LIMIT 5");
                while($rev = mysqli_fetch_assoc($latest_reviews)): ?>
                    <div class="review-item">
                        <span class="review-rating">★ <?php echo intval($rev['rating']); ?>/5</span>
                        <span class="review-user"><?php echo htmlspecialchars($rev['username']); ?>:</span>
                        <span class="review-text"><?php echo htmlspecialchars($rev['review_text']); ?></span>
                        <span class="review-product">(<?php echo htmlspecialchars($rev['name']); ?>)</span>
                    </div>
                <?php endwhile; ?>
            </div>
        </div>
    </main>
</body>
</html>