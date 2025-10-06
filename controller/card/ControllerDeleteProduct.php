<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $productId = isset($_POST['id']) ? $_POST['id'] : null;

    if (!$productId) {
        echo json_encode(['status' => false, 'message' => 'Product ID is required.']);
        exit;
    }

    if (!isset($_SESSION['cart'])) {
        echo json_encode(['status' => false, 'message' => 'Cart not found.']);
        exit;
    }

    $cart = $_SESSION['cart'];

    // Eliminar producto por ID
    $updatedProducts = array_filter($cart['products'], function ($product) use ($productId) {
        return $product['id'] !== $productId;
    });

    $cart['products'] = array_values($updatedProducts);

    // Recalcular totales
    $subtotal = array_sum(array_column($cart['products'], 'total_producto'));
    $cart['subtotal'] = $subtotal;
    $cart['igv'] = $subtotal * 0.18; // IGV del 18%
    $cart['total'] = $cart['subtotal'] + $cart['igv'];

    $_SESSION['cart'] = $cart;

    echo json_encode(['status' => true, 'cart' => $cart]);
} else {
    http_response_code(405);
    echo json_encode(['status' => false, 'message' => 'Method not allowed.']);
}
