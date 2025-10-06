<?php
session_start();
require_once __DIR__ . "/../../vendor/autoload.php";

use Infrastructure\Repository\ProductRepository;
use Infrastructure\Repository\ServiceRepository;
use Domain\Entity\Product;
use Domain\Entity\Service;

try {
    // Verificar método de solicitud
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        http_response_code(405);
        echo json_encode(['status' => false, 'message' => 'Método no permitido. Use POST.']);
        exit;
    }

    // Inicializar el carrito si no existe
    if (!isset($_SESSION['cartPos'])) {
        $_SESSION['cartPos'] = [
            'items' => [],
            'subtotal' => 0,
            'igv' => 0,
            'total' => 0
        ];
    }
   
    $cartPos = $_SESSION['cartPos'];
    $subtotal = 0;
    $totalWithIGV = 0;
    $igv = 0;

    foreach ($cartPos['items'] as &$item) {
        // Verificar si el tipo de item es producto o servicio
        if ($item['tipo_item'] === 'product') {
            // Obtener el producto desde la base de datos o el repositorio
            $productRepository = new ProductRepository();
            $productEntity = $productRepository->findById($item['id']);

            if (!$productEntity instanceof Product) {
                throw new Exception("El producto con ID {$item['id']} no fue encontrado.");
            }

            // Verificar si el precio unitario está definido en la entidad
            if (!isset($item['precio_unitario'])) {
                $item['precio_unitario'] = $productEntity->get_price();
            }

            // Verificar si la cantidad está definida
            if (!isset($item['cantidad'])) {
                $item['cantidad'] = 1;
            }

            // Calcular el total del producto (sin IGV)
            $item['total_producto'] = $item['cantidad'] * $item['precio_unitario'];
            
            // Calcular el IGV dependiendo del tipo de afectación
            $affectionType = $productEntity->get_type_affecction_id();
            if ($affectionType == 10) { // Gravado con IGV
                $item['total_con_igv'] = $item['total_producto'] * 1.18; // 18% IGV
                $igv += $item['total_producto'] * 0.18; // Sumamos el IGV al total
            } else { // No gravado
                $item['total_con_igv'] = $item['total_producto'];
            }

            // Sumar al subtotal con IGV
            $subtotal += $item['total_con_igv'];

        } elseif ($item['tipo_item'] === 'service') {
            // Obtener el servicio desde la base de datos o el repositorio
            $serviceRepository = new ServiceRepository();
            $serviceEntity = $serviceRepository->findById($item['id']);

            if (!$serviceEntity instanceof Service) {
                throw new Exception("El servicio con ID {$item['id']} no fue encontrado.");
            }

            // Verificar si el precio unitario está definido en la entidad
            if (!isset($item['precio_unitario'])) {
                $item['precio_unitario'] = $serviceEntity->get_price();
            }

            // Verificar si la cantidad está definida
            if (!isset($item['cantidad'])) {
                $item['cantidad'] = 1;
            }

            // Calcular el total del servicio (sin IGV)
            $item['total_producto'] = $item['cantidad'] * $item['precio_unitario'];
            
            // Calcular el IGV dependiendo del tipo de afectación
            $affectionType = $serviceEntity->get_type_affection_id();
            if ($affectionType == 10) { // Gravado con IGV
                $item['total_con_igv'] = $item['total_producto'] * 1.18; // 18% IGV
                $igv += $item['total_producto'] * 0.18; // Sumamos el IGV al total
            } else { // No gravado
                $item['total_con_igv'] = $item['total_producto'];
            }

            // Sumar al subtotal con IGV
            $subtotal += $item['total_con_igv'];
        } else {
            throw new Exception("Tipo de artículo inválido.");
        }
    }

    // Calcular el total final con IGV
    $total = $subtotal;

    // Actualizar el carrito
    $_SESSION['cartPos'] = [
        'items' => $cartPos['items'],
        'subtotal' => $subtotal - $igv, // Subtotal sin IGV
        'igv' => $igv, // IGV total
        'total' => $total // Total con IGV
    ];

    // Responder con el carrito actualizado
    echo json_encode([
        'status' => true,
        'cartPos' => $_SESSION['cartPos']
    ]);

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
