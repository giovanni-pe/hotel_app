<?php
session_start();

try {
    // Verificar método de solicitud
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        http_response_code(405);
        echo json_encode(['status' => false, 'message' => 'Método no permitido. Use POST.']);
        exit;
    }

    // Inicializar el carrito si no existe
    if (!isset($_SESSION['cart'])) {
        $_SESSION['cart'] = [
            'products' => [],
            'subtotal' => 0,
            'igv' => 0,
            'total' => 0
        ];
    }

    $cart = $_SESSION['cart'];
    $subtotal = 0;
    foreach ($cart['products'] as &$product) {
        if (!isset($product['precio_unitario'])) {
            if (isset($product['precio'])) {
                $product['precio_unitario'] = $product['precio'];
            } else {
                throw new Exception("El producto con ID {$product['id']} no tiene definido el precio.");
            }
        }

        if (!isset($product['cantidad'])) {
            $product['cantidad'] = 1; 
        }

        // Calcular el total por producto
        $product['total_producto'] = $product['cantidad'] * $product['precio_unitario'];
        $subtotal += $product['total_producto'];
    }

    // Calcular totales
    $igv = $subtotal ; // 18% de IGV
    $total = $subtotal + $igv;

    $cart['subtotal'] = $subtotal;
    $cart['igv'] = $igv;
    $cart['total'] = $total;

    $_SESSION['cart'] = $cart;

    // Respuesta exitosa
    echo json_encode(['status' => true, 'cart' => $cart]);

} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        'status' => false,
        'message' => 'Error interno del servidor: ' . $e->getMessage()
    ]);
} catch (Error $error) {
    http_response_code(500);
    echo json_encode([
        'status' => false,
        'message' => 'Error crítico del servidor: ' . $error->getMessage()
    ]);
}
