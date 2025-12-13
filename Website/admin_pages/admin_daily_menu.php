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

$today = date('Y-m-d');
$msg = "";

// Save admin selection for today's menu
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['products'])) {
    // Delete previous menu for today
    mysqli_query($conn, "DELETE FROM daily_menu WHERE menu_date='$today'");
    foreach ($_POST['products'] as $pid) {
        $pid = intval($pid);
        mysqli_query($conn, "INSERT INTO daily_menu (product_id, menu_date) VALUES ($pid, '$today')");
    }
    $msg = "Daily menu updated!";
}

// Get all products
$products = mysqli_query($conn, "SELECT id, name FROM products");

// Get already selected products for today
$selected = [];
$res = mysqli_query($conn, "SELECT product_id FROM daily_menu WHERE menu_date='$today'");
while ($row = mysqli_fetch_assoc($res)) {
    $selected[] = $row['product_id'];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin - Daily Menu</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <?php include $_SERVER['DOCUMENT_ROOT'] . '/Website/php/navbar.php'; ?>
    <main>
        <div class="admin-daily-menu-container">
            <h2 class="admin-daily-menu-title">
                <span>Set Today's Menu</span>
            </h2>
            <?php if ($msg) echo "<div class='success-msg'>$msg</div>"; ?>
            <div class="admin-daily-menu-card">
                <form method="post">
                    <div class="admin-daily-menu-list">
                        <?php while ($prod = mysqli_fetch_assoc($products)): ?>
                            <label class="admin-daily-menu-label">
                                <input type="checkbox" name="products[]" value="<?php echo $prod['id']; ?>"
                                    <?php if (in_array($prod['id'], $selected)) echo 'checked'; ?>>
                                <?php echo htmlspecialchars($prod['name']); ?>
                            </label>
                        <?php endwhile; ?>
                    </div>
                    <button type="submit" class="btn admin-daily-menu-btn">Save Menu</button>
                </form>
            </div>
        </div>
    </main>
</body>
</html>