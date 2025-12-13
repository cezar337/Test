<?php
session_start();
require_once '../php/config.php';

if (isset($_POST['new_name'])) {
    $new_name = mysqli_real_escape_string($conn, $_POST['new_name']);
    $email = $_SESSION['email'];
    mysqli_query($conn, "UPDATE users SET first_name='$new_name' WHERE email='$email'");
    $_SESSION['name'] = $new_name;
    header("Location: " . $_SERVER['REQUEST_URI']);
    exit();
}

// Check if user is authenticated and is user
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header("Location: ../index.php");
    exit();
}
if ($_SESSION['role'] !== 'user') {
    header("Location: ../pages/admin_page.php");
    exit();
}
if (!isset($_SESSION['email'])) {
    header("Location: ../index.php");
    exit();
}

$email = $_SESSION['email'];
$query = "SELECT first_name FROM users WHERE email='$email'";
$result = mysqli_query($conn, $query);
$name = ($result && mysqli_num_rows($result) > 0) ? mysqli_fetch_assoc($result)['first_name'] : "Unknown";

// Filtering logic
$where = [];
$params = [];

if (!empty($_GET['name'])) {
    $where[] = "name LIKE ?";
    $params[] = '%' . $_GET['name'] . '%';
}
if (!empty($_GET['min_price'])) {
    $where[] = "price >= ?";
    $params[] = floatval($_GET['min_price']);
}
if (!empty($_GET['max_price'])) {
    $where[] = "price <= ?";
    $params[] = floatval($_GET['max_price']);
}

$where_sql = $where ? "WHERE " . implode(' AND ', $where) : "";
$stmt = $conn->prepare("SELECT * FROM products $where_sql");
if ($params) {
    $types = str_repeat('s', count($params));
    $stmt->bind_param($types, ...$params);
}
$stmt->execute();
$products = $stmt->get_result();

$cart = $_SESSION['cart'] ?? [];
$cartProducts = [];
if ($cart) {
    $ids = implode(',', array_map('intval', array_keys($cart)));
    $result = mysqli_query($conn, "SELECT id, name, image FROM products WHERE id IN ($ids)");
    while ($row = mysqli_fetch_assoc($result)) {
        $row['quantity'] = $cart[$row['id']];
        $cartProducts[] = $row;
    }
}

function getProductReviews($conn, $productId) {
    $reviews = [];
    $stmt = $conn->prepare("SELECT review_text, rating, username FROM reviews WHERE product_id = ? ORDER BY id DESC LIMIT 2");
    $stmt->bind_param('i', $productId);
    $stmt->execute();
    $result = $stmt->get_result();
    while ($row = $result->fetch_assoc()) {
        $reviews[] = $row;
    }
    return $reviews;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Articles - My Bakery</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <?php include $_SERVER['DOCUMENT_ROOT'] . '/Website/php/navbar.php'; ?>
    <main>
        <div class="articles-layout-modern">
            <aside class="articles-filter-modern">
                <h3>Filter Products</h3>
                <form method="get" action="">
                    <label for="name">Name:</label>
                    <input type="text" id="name" name="name" value="<?php echo htmlspecialchars($_GET['name'] ?? ''); ?>" class="filter-input">
                    <label for="min_price">Min price:</label>
                    <input type="number" id="min_price" name="min_price" step="0.01" value="<?php echo htmlspecialchars($_GET['min_price'] ?? ''); ?>" class="filter-input">
                    <label for="max_price">Max price:</label>
                    <input type="number" id="max_price" name="max_price" step="0.01" value="<?php echo htmlspecialchars($_GET['max_price'] ?? ''); ?>" class="filter-input">
                    <button type="submit" class="btn filter-btn">Apply</button>
                </form>
            </aside>
            <section class="articles-content-modern">
                <?php
                if ($products && $products->num_rows > 0) {
                    while ($prod = $products->fetch_assoc()) {
                        echo '<div class="product-card-modern">';
                        echo '<img src="../images/' . htmlspecialchars($prod['image']) . '" alt="' . htmlspecialchars($prod['name']) . '" class="product-image-modern">';
                        echo '<div class="product-name-modern">' . htmlspecialchars($prod['name']) . '</div>';
                        echo '<div class="product-price-modern">' . number_format($prod['price'], 2) . ' £</div>';
                        echo '<div class="product-desc-modern">' . htmlspecialchars($prod['description']) . '</div>';

                        // Quantity input and Add to Cart button
                        echo '<div class="product-qty-wrap-modern">
                                <label for="qty-' . intval($prod['id']) . '">Qty:</label>
                                <input type="number" min="1" value="1" id="qty-' . intval($prod['id']) . '" class="product-qty-input-modern">
                              </div>';
                        echo '<button class="btn add-to-cart-btn-modern" data-product="' . intval($prod['id']) . '">Add to Cart</button>';

                        // Show reviews button
                        echo '<button class="btn btn-show-reviews-modern" type="button" data-prod="' . intval($prod['id']) . '">Show reviews</button>';

                        // Hidden reviews container
                        $reviews = getProductReviews($conn, $prod['id']);
                        echo '<div class="product-reviews-popup-modern" id="reviews-for-' . intval($prod['id']) . '">';
                        echo '<div class="reviews-popup-inner-modern">';
                        echo '<button class="btn btn-close-reviews-modern" type="button">×</button>';
                        echo '<h4>Reviews</h4>';
                        if ($reviews) {
                            foreach ($reviews as $review) {
                                echo '<div class="review-item-modern">';
                                echo '<span class="review-rating-modern">★ ' . intval($review['rating']) . '/5</span> ';
                                echo '<span class="review-user-modern">' . htmlspecialchars($review['username']) . ':</span> ';
                                echo '<span class="review-text-modern">' . htmlspecialchars($review['review_text']) . '</span>';
                                echo '</div>';
                            }
                        } else {
                            echo '<div class="product-reviews-modern"><em>No reviews yet.</em></div>';
                        }
                        echo '</div></div>';

                        echo '</div>';
                    }
                } else {
                    echo '<p>No products found.</p>';
                }
                ?>
            </section>
        </div>
    </main>
    <div id="edit-profile-modal" class="modal" style="display:none;">
  <div class="modal-content">
    <span class="close-modal" id="close-edit-profile-modal">&times;</span>
    <h3>Change Name</h3>
    <form method="post" id="edit-profile-form">
      <input type="text" name="new_name" id="new_name" placeholder="New name" required class="admin-input">
      <button type="submit" class="btn admin-add-btn">Save</button>
    </form>
  </div>
</div>
    <script src="../js/cart-popup.js"></script>
    <script>
document.addEventListener('DOMContentLoaded', function() {
    document.querySelectorAll('.btn-show-reviews').forEach(function(btn) {
        btn.addEventListener('click', function() {
            // Ascunde orice alt popup deschis
            document.querySelectorAll('.product-reviews-popup').forEach(function(popup) {
                popup.style.display = 'none';
            });
            // Afișează popup-ul pentru produsul curent
            var prodId = btn.getAttribute('data-prod');
            var popup = document.getElementById('reviews-for-' + prodId);
            if (popup) popup.style.display = 'block';
        });
    });
    document.querySelectorAll('.btn-close-reviews').forEach(function(btn) {
        btn.addEventListener('click', function() {
            btn.closest('.product-reviews-popup').style.display = 'none';
        });
    });
    // Închide popup dacă dai click în afara lui
    document.addEventListener('click', function(e) {
        document.querySelectorAll('.product-reviews-popup').forEach(function(popup) {
            if (popup.style.display === 'block' && !popup.contains(e.target) && !e.target.classList.contains('btn-show-reviews')) {
                popup.style.display = 'none';
            }
        });
    });
});
</script>
</body>
</html>