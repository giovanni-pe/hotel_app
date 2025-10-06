<?php
session_start();
require_once __DIR__ . "/../../vendor/autoload.php";

use Domain\Entity\Product;
use Infrastructure\Repository\ProductRepository;
use Infrastructure\Repository\ServiceRepository;
use Domain\Entity\Service;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $productId = $_POST['id'];
        $name = $_POST['name'];
        $quantity = (int)$_POST['cantidad'];
        $unitPrice = (float)$_POST['precio'];
        $itemType = $_POST['type']; // 'product' o 'service'

        if (!isset($productId, $quantity, $unitPrice, $itemType)) {
            throw new Exception('Datos incompletos');
        }

        if (!isset($_SESSION['cartPos'])) {
            $_SESSION['cartPos'] = [
                'items' => [],
                'subtotal' => 0,
                'igv' => 0,
                'total' => 0
            ];
        }

        $cartPos = &$_SESSION['cartPos'];
        $itemUniqueId = $productId . '-' . $itemType; // Ejemplo: '123-product' o '456-service'
        $itemExists = false;  

        if ($itemType === 'product') {
            $productRepository = new ProductRepository();
            $productEntity = $productRepository->findById($productId);

            if (!$productEntity instanceof Product) {
                throw new Exception("Producto no encontrado en la base de datos.");
            }

            // Verificación de stock
            $stock = $productEntity->get_stock();
            if ($stock < $quantity) {
                throw new Exception("Lo sentimos, este producto ha alcanzado el límite de stock disponible y no se pueden agregar más unidades. " . $name);
            }

            // Verificamos si el producto ya existe en el carrito
            foreach ($cartPos['items'] as &$item) {
                if ($item['unique_id'] === $itemUniqueId) {
                    if ($item['cantidad'] + $quantity <= $stock) {
                        // Si el producto ya existe, actualizamos la cantidad
                        $item['cantidad'] += $quantity;
                        $itemExists = true;
                        break;
                    } else {
                        throw new Exception("Lo sentimos, este producto ha alcanzado el límite de stock disponible y no se pueden agregar más unidades." . $name);
                    }
                }
            }

            if (!$itemExists) {
                $cartPos['items'][] = [
                    'unique_id' => $itemUniqueId,
                    'id' => $productId,
                    'name' => $name,
                    'cantidad' => $quantity,
                    'precio_unitario' => $unitPrice,
                    'unidad' => $productEntity->get_unidad(),
                    'tipo_afectacion' => $productEntity->get_type_affecction_id(),
                    'tipo_item' => 'product'
                ];
            }
        } elseif ($itemType === 'service') {
            $serviceRepository = new ServiceRepository();
            $serviceEntity = $serviceRepository->findById($productId);

            if (!$serviceEntity instanceof Service) {
                throw new Exception("Servicio no encontrado en la base de datos.");
            }
            if ($serviceEntity->get_status() !== 1) {
                throw new Exception("Servicio no disponible en este momento.");
            }

            foreach ($cartPos['items'] as &$item) {
                if ($item['unique_id'] === $itemUniqueId) {
                    $item['cantidad'] += $quantity;
                    $itemExists = true;
                    break;
                }
            }

            // Si no existía en el carrito, lo agregamos
            if (!$itemExists) {
                $cartPos['items'][] = [
                    'unique_id' => $itemUniqueId,
                    'id' => $productId,
                    'name' => $name,
                    'cantidad' => $quantity,
                    'precio_unitario' => $unitPrice,
                    'unidad' => 'ZZ',  // Unidad para servicio
                    'tipo_afectacion' => $serviceEntity->get_type_affection_id(),
                    'tipo_item' => 'service'
                ];
            }
        } else {
            throw new Exception('Tipo de ítem inválido.');
        }

        $subtotal = 0;
        $igv = 0;
        foreach ($cartPos['items'] as &$item) {
            $item['total_producto'] = $item['cantidad'] * $item['precio_unitario'];
            $item['total_con_igv'] = ($item['tipo_afectacion'] === 10) 
                ? $item['total_producto'] * 1.18 
                : $item['total_producto'];

            $subtotal += $item['total_con_igv'];
            if ($item['tipo_afectacion'] === 10) {
                $igv += $item['total_producto'] * 0.18;
            }
        }

        $total = $subtotal + $igv;
        $cartPos['subtotal'] = $subtotal;
        $cartPos['igv'] = $igv;
        $cartPos['total'] = $total;

        echo json_encode([
            'status' => true,
            'cartPos' => $cartPos,
            'message' => 'Ítem añadido correctamente al carrito.'
        ]);

    } catch (Exception $e) {
        echo json_encode([
            'status' => false,
            'message' => $e->getMessage()
        ]);
    }
} else {
    http_response_code(405);
    echo json_encode(['status' => false, 'message' => 'Método no permitido']);
}
