<?php
session_start();
header('Content-Type: application/json');
$action = $_POST['action'] ?? '';
$productId = isset($_POST['product_id']) ? (int)$_POST['product_id'] : 0;
$quantity = isset($_POST['quantity']) ? max(1, (int)$_POST['quantity']) : 1;
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}
if ($productId <= 0) {
    echo json_encode(['success' => false, 'message' => 'Invalid product ID.']);
    exit;
}
if ($action === 'add') {
    $_SESSION['cart'][$productId] = ($_SESSION['cart'][$productId] ?? 0) + 1;
} elseif ($action === 'update') {
    if ($quantity > 0) {
        $_SESSION['cart'][$productId] = $quantity;
    } else {
        unset($_SESSION['cart'][$productId]);
    }
} elseif ($action === 'remove') {
    unset($_SESSION['cart'][$productId]);
} else {
    echo json_encode(['success' => false, 'message' => 'Unknown cart action.']);
    exit;
}
$cartCount = array_sum($_SESSION['cart']);
echo json_encode(['success' => true, 'cartCount' => $cartCount]);
