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

if (!isset($_SESSION['email'])) {
    header("Location: ../index.php");
    exit();
}

$email = $_SESSION['email'];
$query = "SELECT * FROM users WHERE email='$email'";
$result = mysqli_query($conn, $query);
if ($result && mysqli_num_rows($result) > 0) {
    $user = mysqli_fetch_assoc($result);
    $name = $user['first_name'];
} else {
    echo "Unknown";
    exit();
}

if (isset($_POST['submit_review'])) {
    $email = $_SESSION['email'];
    $review_text = mysqli_real_escape_string($conn, $_POST['review_text']);
    $rating = intval($_POST['rating']);
    $product_id = intval($_POST['product_id']);
    $username = mysqli_real_escape_string($conn, $user['first_name'] . ' ' . $user['last_name']);

    $query = "INSERT INTO reviews (product_id, username, review_text, rating) VALUES ($product_id, '$username', '$review_text', $rating)";
    if (mysqli_query($conn, $query)) {
        $_SESSION['review_success'] = "Review submitted successfully!";
    } else {
        $_SESSION['review_error'] = "Error submitting review.";
    }
    header("Location: ../pages/review.php");
    exit();
}

$productImages = [];
$result = mysqli_query($conn, "SELECT id, name, image FROM products");
while($row = mysqli_fetch_assoc($result)) {
    $productImages[$row['id']] = [
        'name' => $row['name'],
        'image' => $row['image']
    ];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatoble" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../css/style.css">
    <title>Home</title>
</head>
<body>
    <?php include $_SERVER['DOCUMENT_ROOT'] . '/Website/php/navbar.php'; ?>
    <main>
        <div class="review-modern-container">
            <div class="review-modern-card">
                <h2 class="review-modern-title">Leave Your Feedback</h2>
                <?php
                    if (isset($_SESSION['review_success'])) {
                        echo "<div class='success-msg'>".$_SESSION['review_success']."</div>";
                        unset($_SESSION['review_success']);
                    }
                    if (isset($_SESSION['review_error'])) {
                        echo "<div class='error-msg'>".$_SESSION['review_error']."</div>";
                        unset($_SESSION['review_error']);
                    }
                ?>
                <p class="review-modern-welcome">Welcome, <b><?php echo $name; ?></b></p>
                <form method="post" class="review-modern-form">
                    <div class="review-modern-field">
                        <label for="product_id">Product</label>
                        <select name="product_id" id="product_id" required>
                            <option value="">Choose product</option>
                            <?php foreach($productImages as $id => $prod): ?>
                                <option value="<?php echo $id; ?>" data-img="<?php echo htmlspecialchars($prod['image']); ?>">
                                    <?php echo htmlspecialchars($prod['name']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <div id="product-image-preview" class="review-modern-img-preview">
                            <img id="selected-product-image" src="" alt="" style="display:none;">
                        </div>
                    </div>
                    <div class="review-modern-field">
                        <label for="review">Your Review</label>
                        <textarea class="review_text" maxlength="250" name="review_text" id="review" required></textarea>
                    </div>
                    <div class="review-modern-field rating-field">
                        <label for="rating">Your Rating</label>
                        <div class="star_rating">
                            <input type="radio" id="star5" name="rating" value="5" required><label for="star5" title="5 stars">★</label>
                            <input type="radio" id="star4" name="rating" value="4"><label for="star4" title="4 stars">★</label>
                            <input type="radio" id="star3" name="rating" value="3"><label for="star3" title="3 stars">★</label>
                            <input type="radio" id="star2" name="rating" value="2"><label for="star2" title="2 stars">★</label>
                            <input type="radio" id="star1" name="rating" value="1"><label for="star1" title="1 star">★</label>
                            <span id="rating-value" class="rating-value">0/5</span>
                        </div>
                    </div>
                    <div class="review-modern-actions">
                        <button type="submit" class="btn review-modern-submit" name="submit_review">Submit Review</button>
                    </div>
                </form>
            </div>
        </div>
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
    </main>
    <script src="../js/rating.js"></script>
    <script>
    const productImages = <?php echo json_encode($productImages); ?>;
    const select = document.getElementById('product_id');
    const img = document.getElementById('selected-product-image');
    select.addEventListener('change', function() {
        const val = this.value;
        if(productImages[val]) {
            img.src = '../images/' + productImages[val].image;
            img.alt = productImages[val].name;
            img.style.display = 'inline-block';
        } else {
            img.style.display = 'none';
        }
    });
    </script>
    <script src="../js/cart-popup.js"></script>
</body>
</html>