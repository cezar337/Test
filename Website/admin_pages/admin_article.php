<?php
session_start();
require_once '../php/config.php';
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true || $_SESSION['role'] !== 'admin') {
    header("Location: ../index.php");
    exit();
}
$name = $_SESSION['name'] ?? '';
$msg = "";

// Add new product
if (isset($_POST['add_product'])) {
    $name_p = mysqli_real_escape_string($conn, $_POST['name']);
    $price = floatval($_POST['price']);
    $desc = mysqli_real_escape_string($conn, $_POST['description']);
    $image = mysqli_real_escape_string($conn, $_POST['image']);
    mysqli_query($conn, "INSERT INTO products (name, price, description, image) VALUES ('$name_p', $price, '$desc', '$image')");
    $msg = "Product added!";
}

// Delete product
if (isset($_POST['delete_product'])) {
    $pid = intval($_POST['delete_product']);
    mysqli_query($conn, "DELETE FROM products WHERE id=$pid");
    $msg = "Product deleted!";
}

// Edit product
if (isset($_POST['edit_product'])) {
    $pid = intval($_POST['edit_product']);
    $name_edit = mysqli_real_escape_string($conn, $_POST['edit_name']);
    $price_edit = floatval($_POST['edit_price']);
    $image_edit = mysqli_real_escape_string($conn, $_POST['edit_image']);
    $desc_edit = mysqli_real_escape_string($conn, $_POST['edit_description']);
    mysqli_query($conn, "UPDATE products SET name='$name_edit', price=$price_edit, image='$image_edit', description='$desc_edit' WHERE id=$pid");
    $msg = "Product updated!";
}

$products = mysqli_query($conn, "SELECT * FROM products ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin - Manage Products</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <?php include $_SERVER['DOCUMENT_ROOT'] . '/Website/php/navbar.php'; ?>
    <main>
        <div class="admin-products-container">
            <h2 class="admin-products-title">
                <span>Manage Products</span>
            </h2>
            <?php if ($msg) echo "<div class='success-msg'>$msg</div>"; ?>
            <div class="admin-add-product-card">
                <h3>Add New Product</h3>
                <form method="post">
                    <input type="text" name="name" placeholder="Product name" required class="admin-input">
                    <input type="number" name="price" placeholder="Price" step="0.01" required class="admin-input">
                    <input type="text" name="image" placeholder="Image filename (e.g. bread.jpg)" required class="admin-input">
                    <textarea name="description" placeholder="Description" required class="admin-input" style="min-height:70px;"></textarea>
                    <button type="submit" name="add_product" class="btn admin-add-btn">Add Product</button>
                </form>
            </div>
            <h3 class="admin-products-list-title">All Products</h3>
            <div class="admin-products-table-wrapper">
            <table class="admin-products-table">
                <tr>
                
                    <th>Name</th>
                    <th>Price</th>
                    <th>Image</th>
                    <th>Description</th>
                    <th>Delete</th>
                </tr>
                <?php while ($prod = mysqli_fetch_assoc($products)): ?>
                <tr>
                    <?php if (isset($_POST['edit_row']) && $_POST['edit_row'] == $prod['id']): ?>
                        <form method="post" style="margin:0;">
                            
                            <td><input type="text" name="edit_name" value="<?php echo htmlspecialchars($prod['name']); ?>" required class="admin-input" style="width:120px;"></td>
                            <td><input type="number" name="edit_price" value="<?php echo $prod['price']; ?>" step="0.01" required class="admin-input" style="width:80px;"></td>
                            <td><input type="text" name="edit_image" value="<?php echo htmlspecialchars($prod['image']); ?>" required class="admin-input" style="width:120px;"></td>
                            <td><textarea name="edit_description" required class="admin-input" style="min-height:40px;width:140px;"><?php echo htmlspecialchars($prod['description']); ?></textarea></td>
                            <td>
                                <button type="submit" name="edit_product" value="<?php echo $prod['id']; ?>" class="admin-add-btn" title="Save">&#10004;</button>
                                <button type="submit" name="cancel_edit" class="admin-delete-btn" title="Cancel">&#10006;</button>
                            </td>
                        </form>
                    <?php else: ?>
                        
                        <td><?php echo htmlspecialchars($prod['name']); ?></td>
                        <td><?php echo number_format($prod['price'], 2); ?> £</td>
                        <td>
                            <img src="../images/<?php echo htmlspecialchars($prod['image']); ?>" alt="" class="admin-product-img">
                        </td>
                        <td><?php echo htmlspecialchars($prod['description']); ?></td>
                        <td style="display:flex;gap:4px;">
                            <form method="post" style="display:inline;">
                                <button type="button"
                                    class="admin-add-btn btn-edit-product"
                                    title="Edit"
                                    data-id="<?php echo $prod['id']; ?>"
                                    data-name="<?php echo htmlspecialchars($prod['name']); ?>"
                                    data-price="<?php echo $prod['price']; ?>"
                                    data-image="<?php echo htmlspecialchars($prod['image']); ?>"
                                    data-description="<?php echo htmlspecialchars($prod['description']); ?>"
                                >&#9998;</button>
                            </form>
                            <form method="post" style="display:inline;">
                                <button type="submit" name="delete_product" value="<?php echo $prod['id']; ?>" class="admin-delete-btn" title="Delete">&#10006;</button>
                            </form>
                        </td>
                    <?php endif; ?>
                </tr>
                <?php endwhile; ?>
            </table>
            </div>
        </div>
    </main>
    <div id="edit-product-modal" class="modal" style="display:none;">
        <div class="modal-content">
            <span class="close-modal" id="close-edit-modal">&times;</span>
            <h3>Edit Product</h3>
            <form method="post" id="edit-product-form">
                <input type="hidden" name="edit_product" id="edit_id">
                <input type="text" name="edit_name" id="edit_name" placeholder="Product name" required class="admin-input">
                <input type="number" name="edit_price" id="edit_price" placeholder="Price" step="0.01" required class="admin-input">
                <input type="text" name="edit_image" id="edit_image" placeholder="Image filename" required class="admin-input">
                <textarea name="edit_description" id="edit_description" placeholder="Description" required class="admin-input" style="min-height:70px;"></textarea>
                <button type="submit" class="btn admin-add-btn">Save Changes</button>
            </form>
        </div>
    </div>
    <script src="../js/cart-popup.js"></script>
</body>
</html>