<?php
session_start();
header('Content-Type: application/json');
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['product_id'])) {
    $product_id = intval($_POST['product_id']);
    if (!isset($_SESSION['cart'])) {
        $_SESSION['cart'] = [];
    }
    $qty = isset($_POST['qty']) ? max(1, intval($_POST['qty'])) : 1;
    if (isset($_SESSION['cart'][$product_id])) {
        $_SESSION['cart'][$product_id] += $qty;
    } else {
        $_SESSION['cart'][$product_id] = $qty;
    }
    // Returnează lista actualizată de produse din coș
    require_once '../php/config.php';
    $cart = $_SESSION['cart'];
    $cartProducts = [];
    if ($cart) {
        $ids = implode(',', array_map('intval', array_keys($cart)));
        $result = mysqli_query($conn, "SELECT id, name, image FROM products WHERE id IN ($ids)");
        while ($row = mysqli_fetch_assoc($result)) {
            $row['quantity'] = $cart[$row['id']];
            $cartProducts[] = $row;
        }
    }
    echo json_encode(['status' => 'OK', 'cartProducts' => $cartProducts]);
    exit;
}
http_response_code(400);
echo json_encode(['status' => 'Error']);
exit;