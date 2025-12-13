<?php
session_start();
require_once '../php/config.php';

// Check if user is authenticated and is admin
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true || $_SESSION['role'] !== 'admin') {
    header("Location: ../index.php");
    exit();
}

$name = $_SESSION['name'] ?? '';
$selected_product = isset($_GET['product_id']) ? intval($_GET['product_id']) : 0;

$products = mysqli_query($conn, "SELECT id, name FROM products");

$reviews = [];
if ($selected_product) {
    $result = mysqli_query($conn, "SELECT * FROM reviews WHERE product_id = $selected_product ORDER BY id DESC");
    while ($row = mysqli_fetch_assoc($result)) {
        $reviews[] = $row;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin - Product Reviews</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <?php include $_SERVER['DOCUMENT_ROOT'] . '/Website/php/navbar.php'; ?>
    <main>
        <div class="admin-reviews-container">
            <h2 class="admin-reviews-title">
                <span>All Reviews by Product</span>
            </h2>
            <form method="get" class="admin-reviews-form">
                <label for="product_id">Select product:</label>
                <select name="product_id" id="product_id" onchange="this.form.submit()">
                    <option value="">-- Choose product --</option>
                    <?php
                    $products2 = mysqli_query($conn, "SELECT id, name FROM products");
                    while ($prod = mysqli_fetch_assoc($products2)): ?>
                        <option value="<?php echo $prod['id']; ?>" <?php if ($prod['id'] == $selected_product) echo 'selected'; ?>>
                            <?php echo htmlspecialchars($prod['name']); ?>
                        </option>
                    <?php endwhile; ?>
                </select>
            </form>
            <?php if ($selected_product): ?>
                <div class="admin-reviews-list">
                    <h3>
                        Reviews for <span>
                        <?php
                            $pname = mysqli_fetch_row(mysqli_query($conn, "SELECT name FROM products WHERE id=$selected_product"))[0];
                            echo htmlspecialchars($pname);
                        ?>
                        </span>
                    </h3>
                    <?php if ($reviews): ?>
                        <?php foreach ($reviews as $review): ?>
                            <div class="review-item">
                                <span class="review-rating">★ <?php echo intval($review['rating']); ?>/5</span>
                                <span class="review-user"><?php echo htmlspecialchars($review['username']); ?>:</span>
                                <span class="review-text"><?php echo htmlspecialchars($review['review_text']); ?></span>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <p class="admin-no-reviews">No reviews for this product.</p>
                    <?php endif; ?>
                </div>
            <?php else: ?>
                <p class="admin-no-reviews">Select a product to see all its reviews.</p>
            <?php endif; ?>
        </div>
    </main>
</body>
</html>