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

// Authentication check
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

// Get user info
$email = $_SESSION['email'];
$query = "SELECT first_name FROM users WHERE email='$email'";
$result = mysqli_query($conn, $query);
if ($result && mysqli_num_rows($result) > 0) {
    $user = mysqli_fetch_assoc($result);
    $name = $user['first_name'];
} else {
    echo "Unknown";
    exit();
}

// Get products for slider (only selected IDs)
$productsArr = [];
$products = mysqli_query($conn, "SELECT * FROM products");
while ($prod = mysqli_fetch_assoc($products)) {
    $productsArr[] = $prod;
}
$show_ids = [1, 2, 3]; // IDs to show in slider
$productsArr = array_filter($productsArr, function($prod) use ($show_ids) {
    return in_array($prod['id'], $show_ids);
});
$productsArr = array_values($productsArr);

// Add welcome slide
array_unshift($productsArr, [
    'is_welcome' => true,
    'image' => 'bakery_hero.jpg',
    'name' => '',
    'description' => '',
    'price' => ''
]);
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
      <div class="slider">
        <button class="slider-btn prev" onclick="plusSlides(-1)">&#10094;</button>
        <div class="slides-wrapper">
          <?php
          $first = true;
          foreach ($productsArr as $prod) {
              echo '<div class="slide' . ($first ? ' active' : '') . '">';
              if (!empty($prod['is_welcome'])) {
                  echo '<img src="../images/' . htmlspecialchars($prod['image']) . '" alt="bakery_hero" class="slider-img">';
                  echo '<div class="slide-welcome">';
                  echo '<h1>Welcome to My Bakery!</h1>';
                  echo '<p>Fresh bread, baked daily, with natural ingredients and authentic homemade taste.</p>';
                  echo '</div>';
              } else {
                  // Numele produsului peste imagine
                  echo '<div class="slider-product-name">' . htmlspecialchars($prod['name']) . '</div>';
                  echo '<img src="../images/' . htmlspecialchars($prod['image']) . '" alt="' . htmlspecialchars($prod['name']) . '" class="slider-img">';
                  $prod_id = $prod['id'];
                  $media = 0;
                  $count = 0;
                  $media_query = mysqli_query($conn, "SELECT AVG(rating) as medie, COUNT(*) as total FROM reviews WHERE product_id = $prod_id");
                  if ($media_query && $row = mysqli_fetch_assoc($media_query)) {
                      $media = $row['medie'];
                      $count = $row['total'];
                  }
                  echo '<div class="slide-reviews">';
                  if ($count > 0) {
                      // Average rating
                      echo '<div class="review-box review-average">';
                      echo '<span class="reviewer">Average rating:</span>';
                      $rounded = round($media);
                      echo '<span class="stars">';
                      for ($i = 1; $i <= 5; $i++) {
                          echo $i <= $rounded ? '★' : '☆';
                      }
                      echo '</span>';
                      echo '<span class="review-text" style="font-size:1.2rem;color:#b8860b;font-weight:bold;margin-left:8px;">' . number_format($media, 2) . ' / 5</span>';
                      echo '<span style="color:#888;font-size:0.95rem;margin-left:8px;">(' . $count . ' reviews)</span>';
                      echo '</div>';
                      // Last 3 reviews
                      $last_reviews = mysqli_query($conn, "SELECT review_text, username, rating FROM reviews WHERE product_id = $prod_id ORDER BY id DESC LIMIT 3");
                      if ($last_reviews && mysqli_num_rows($last_reviews) > 0) {
                          while ($rev = mysqli_fetch_assoc($last_reviews)) {
                              $initial = strtoupper(substr($rev['username'], 0, 1));
                              $user_rating = intval($rev['rating']);
                              echo '<div class="review-box">';
                              echo '<span class="review-avatar">' . $initial . '</span>';
                              echo '<span class="reviewer" style="margin-left:8px;">' . htmlspecialchars($rev['username']) . '</span>';
                              echo '<span class="stars" style="margin-left:8px;">';
                              for ($i = 1; $i <= 5; $i++) {
                                  echo $i <= $user_rating ? '★' : '☆';
                              }
                              echo '</span>';
                              echo '<span class="review-text" style="margin-top:6px;">' . htmlspecialchars($rev['review_text']) . '</span>';
                              echo '</div>';
                          }
                      }
                  } else {
                      echo '<div class="review-box"><span class="review-text">No reviews yet.</span></div>';
                  }
                  echo '</div>';
              }
              echo '</div>';
              $first = false;
          }
          ?>
        </div>
        <button class="slider-btn next" onclick="plusSlides(1)">&#10095;</button>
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
    <script src="../js/slider.js"></script>
    <script src="../js/cart-popup.js"></script>
</body>
</html>