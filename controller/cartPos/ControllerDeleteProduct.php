<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Obtener el unique_id (combinación de ID y tipo)
    $uniqueId = isset($_POST['unique_id']) ? $_POST['unique_id'] : null;

    if (!$uniqueId) {
        echo json_encode(['status' => false, 'message' => 'unique_id is required.']);
        exit;
    }

    if (!isset($_SESSION['cartPos'])) {
        echo json_encode(['status' => false, 'message' => 'cartPos not found.']);
        exit;
    }

    $cartPos = $_SESSION['cartPos'];

    // Eliminar producto o servicio por 'unique_id'
    $updatedItems = array_filter($cartPos['items'], function ($item) use ($uniqueId) {
        return $item['unique_id'] !== $uniqueId;
    });

    // Reindexar el array para eliminar índices vacíos
    $cartPos['items'] = array_values($updatedItems);

    // Recalcular totales
    $subtotal = 0;
    $igv = 0;

    foreach ($cartPos['items'] as &$item) {
        $item['total_producto'] = $item['cantidad'] * $item['precio_unitario'];

        // Calcular el total con IGV dependiendo del tipo de afectación
        if ($item['tipo_afectacion'] === 10) { // Si es gravado con IGV
            $item['total_con_igv'] = $item['total_producto'] * 1.18; // Aplicamos el 18% de IGV
            $igv += $item['total_producto'] * 0.18; // Sumamos el IGV al total
        } else {
            // Si no está gravado, no se le aplica IGV
            $item['total_con_igv'] = $item['total_producto'];
        }

        // Sumar al subtotal total
        $subtotal += $item['total_con_igv'];
    }

    // Calcular el total final con IGV
    $total = $subtotal + $igv;

    // Actualizar los totales en el carrito
    $cartPos['subtotal'] = $subtotal;
    $cartPos['igv'] = $igv;
    $cartPos['total'] = $total;

    // Guardar el carrito actualizado en la sesión
    $_SESSION['cartPos'] = $cartPos;

    // Responder con el carrito actualizado
    echo json_encode(['status' => true, 'cartPos' => $cartPos]);
} else {
    http_response_code(405);
    echo json_encode(['status' => false, 'message' => 'Method not allowed.']);
}
