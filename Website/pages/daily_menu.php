<?php
require_once '../php/config.php';
session_start();

if (isset($_POST['new_name'])) {
    $new_name = mysqli_real_escape_string($conn, $_POST['new_name']);
    $email = $_SESSION['email'];
    mysqli_query($conn, "UPDATE users SET first_name='$new_name' WHERE email='$email'");
    $_SESSION['name'] = $new_name;
    header("Location: " . $_SERVER['REQUEST_URI']);
    exit();
}

$name = $_SESSION['name'] ?? '';
$today = date('Y-m-d');
$result = mysqli_query($conn, "
    SELECT p.id, p.name, p.image, p.price, p.description
    FROM daily_menu dm
    JOIN products p ON dm.product_id = p.id
    WHERE dm.menu_date = '$today'
");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Today's Menu</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
   <?php include $_SERVER['DOCUMENT_ROOT'] . '/Website/php/navbar.php'; ?>
    <main>
        <h2 style="text-align:center;margin:24px 0 12px 0;">Today's Menu</h2>
        <div class="articles-layout">
            <section class="articles-content">
                <?php if ($result && mysqli_num_rows($result) > 0): ?>
                    <?php while ($prod = mysqli_fetch_assoc($result)): ?>
                        <div class="product-card">
                            <img src="../images/<?php echo htmlspecialchars($prod['image']); ?>" alt="<?php echo htmlspecialchars($prod['name']); ?>" class="product-image">
                            <div class="product-name"><?php echo htmlspecialchars($prod['name']); ?></div>
                            <div class="product-price"><?php echo number_format($prod['price'], 2); ?> £</div>
                            <div class="product-desc"><?php echo htmlspecialchars($prod['description']); ?></div>
                        </div>
                    <?php endwhile; ?>
                <?php else: ?>
                    <p>No menu set for today.</p>
                <?php endif; ?>
            </section>
        </div>
    </main>
    <div id="edit-profile-modal" class="modal" style="display:none;">
      <div class="modal-content">
        <span class="close-modal" id="close-edit-profile-modal">&times;</span>
        <h3>Edit Profile</h3>
        <form method="post" id="edit-profile-form">
          <input type="text" name="new_name" id="new_name" placeholder="New name" required class="admin-input">
          <button type="submit" class="btn admin-add-btn">Save</button>
        </form>
      </div>
    </div>
<script src="../js/cart-popup.js"></script>
</body>
</html>