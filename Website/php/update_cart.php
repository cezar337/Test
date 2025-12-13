<?php
session_start();
if (isset($_POST['remove'])) {
    $remove_id = intval($_POST['remove']);
    unset($_SESSION['cart'][$remove_id]);
} elseif (isset($_POST['quantities'])) {
    foreach ($_POST['quantities'] as $id => $qty) {
        $id = intval($id);
        $qty = max(1, intval($qty));
        $_SESSION['cart'][$id] = $qty;
    }
}
header('Location: ../pages/cart.php');
exit();