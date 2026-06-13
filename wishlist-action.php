<?php
session_start();
header('Content-Type: application/json');
$action = $_POST['action'] ?? '';
$productId = isset($_POST['product_id']) ? (int)$_POST['product_id'] : 0;

if (!isset($_SESSION['wishlist'])) {
    $_SESSION['wishlist'] = [];
}

if ($productId <= 0) {
    echo json_encode(['success' => false, 'message' => 'Invalid product ID.']);
    exit;
}

if ($action === 'add') {
    if (!in_array($productId, $_SESSION['wishlist'])) {
        $_SESSION['wishlist'][] = $productId;
    }
    echo json_encode(['success' => true, 'message' => 'Added to wishlist', 'wishlistCount' => count($_SESSION['wishlist'])]);
} elseif ($action === 'remove') {
    $key = array_search($productId, $_SESSION['wishlist']);
    if ($key !== false) {
        unset($_SESSION['wishlist'][$key]);
        $_SESSION['wishlist'] = array_values($_SESSION['wishlist']); // Re-index array
    }
    echo json_encode(['success' => true, 'message' => 'Removed from wishlist', 'wishlistCount' => count($_SESSION['wishlist'])]);
} else {
    echo json_encode(['success' => false, 'message' => 'Unknown action.']);
}
