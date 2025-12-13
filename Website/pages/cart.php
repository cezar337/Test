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

$cart = $_SESSION['cart'] ?? [];

$products = [];
$total = 0;

if ($cart) {
    $ids = implode(',', array_map('intval', array_keys($cart)));
    $result = mysqli_query($conn, "SELECT * FROM products WHERE id IN ($ids)");
    while ($row = mysqli_fetch_assoc($result)) {
        $row['quantity'] = $cart[$row['id']];
        $row['subtotal'] = $row['quantity'] * $row['price'];
        $products[] = $row;
        $total += $row['subtotal'];
    }
}

// Get user name for navbar
$name = '';
if (isset($_SESSION['email'])) {
    $email = $_SESSION['email'];
    $query = "SELECT first_name FROM users WHERE email='$email'";
    $result = mysqli_query($conn, $query);
    if ($result && mysqli_num_rows($result) > 0) {
        $user = mysqli_fetch_assoc($result);
        $name = $user['first_name'];
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Cart - My Bakery</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <?php include $_SERVER['DOCUMENT_ROOT'] . '/Website/php/navbar.php'; ?>
    <main>
        <div class="cart-modern-container">
            <h2 class="cart-modern-title">Your Cart</h2>
            <?php if ($products): ?>
            <form method="post" action="../php/update_cart.php">
                <div class="cart-modern-table-wrapper">
                    <table class="cart-modern-table">
                        <tr>
                            <th>Product</th>
                            <th>Price</th>
                            <th>Quantity</th>
                            <th>Subtotal</th>
                            <th>Image</th>
                            <th>Remove</th>
                        </tr>
                        <?php foreach ($products as $prod): ?>
                        <tr>
                            <td class="cart-modern-prodname"><?php echo htmlspecialchars($prod['name']); ?></td>
                            <td><?php echo number_format($prod['price'], 2); ?> £</td>
                            <td>
                                <input type="number" name="quantities[<?php echo $prod['id']; ?>]" value="<?php echo $prod['quantity']; ?>" min="1" class="cart-modern-qty-input">
                            </td>
                            <td><?php echo number_format($prod['subtotal'], 2); ?> £</td>
                            <td>
                                <img src="../images/<?php echo htmlspecialchars($prod['image']); ?>" alt="<?php echo htmlspecialchars($prod['name']); ?>" class="cart-modern-img">
                            </td>
                            <td>
                                <button type="submit" name="remove" value="<?php echo $prod['id']; ?>" class="cart-modern-remove-btn" title="Remove">&#10006;</button>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                        <tr>
                            <td colspan="4" class="cart-modern-total-label">Total:</td>
                            <td colspan="2" class="cart-modern-total-value"><?php echo number_format($total, 2); ?> £</td>
                        </tr>
                    </table>
                </div>
                <div class="cart-modern-actions">
                    <button type="button" class="btn cart-modern-order-btn" onclick="window.location.href='order.php'">Order now</button>
                </div>
            </form>
            <?php else: ?>
                <p class="cart-modern-empty">Your cart is empty.</p>
            <?php endif; ?>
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
    <script>
document.addEventListener('DOMContentLoaded', function() {
    // Flag to prevent auto-submit if X (remove) is clicked
    let removeClicked = false;
    document.querySelectorAll('button[name="remove"]').forEach(function(btn) {
        btn.addEventListener('click', function() {
            removeClicked = true;
        });
    });
    document.querySelectorAll('input[type="number"][name^="quantities"]').forEach(function(input) {
        input.addEventListener('change', function() {
            if (!removeClicked) {
                input.form.submit();
            }
            removeClicked = false;
        });
    });
});
</script>
</body>
</html>