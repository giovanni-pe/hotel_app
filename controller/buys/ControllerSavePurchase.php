<?php
session_start();
require_once '../../models/model_buy.php';
require_once '../../models/model_detail_buy.php';
require_once '../../models/model_product_buy.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!isset($_SESSION['username'])) {
        http_response_code(403);
        echo json_encode(['status' => false, 'message' => 'Unauthorized. Please log in.']);
        exit;
    }
  
    $data = json_decode(file_get_contents('php://input'), true);

    $tipoComprobante = $data['tipo_comprobante'] ?? null;
    $serie = $data['serie'] ?? null;
    $numero = $data['numero'] ?? null;
    $fechaEmision = $data['fecha_emision'] ?? null;
    $fechaVencimiento = $data['fecha_vencimiento'] ?? null;
    $idProveedor = $data['id_proveedor'] ?? null;
    $idModoPago = $data['id_modo_pago'] ?? null;
    $observaciones = $data['observaciones'] ?? '';
    $cart = $_SESSION['cart'] ?? null;

    if (!$tipoComprobante || !$serie || !$numero || !$fechaEmision || !$idProveedor || !$idModoPago || !$cart || !isset($cart['products']) || empty($cart['products'])) {
        http_response_code(400);
        echo json_encode(['status' => false, 'message' => 'Incomplete data.']);
        exit;
    }

    try {
        $buyModel = new Buy();
        $detailBuyModel = new DetailBuy();
        $productModel = new ProductBuyModel();

        $buyData = [
            'id_tipo_comprobante' => $tipoComprobante,
            'serie' => $serie,
            'correlativo' => $numero,
            'fecha_emision' => $fechaEmision,
            'fecha_vencimiento' => $fechaVencimiento,
            'id_proveedor' => $idProveedor,
            'id_modo_pago' => $idModoPago,
            'exonerada' => $cart['exonerada'] ?? 0.00,
            'inafecta' => $cart['inafecta'] ?? 0.00,
            'gravada' => $cart['gravada'] ?? 0.00,
            'igv' => $cart['igv'] ?? 0.00,
            'total' => $cart['total'] ?? 0.00,
            'observaciones' => $observaciones,
            'status' => 1,
            'user_creation' => $_SESSION['username']
        ];

        $buyResponse = $buyModel->createNewBuy($buyData);

        if (!$buyResponse['status']) {
            throw new Exception($buyResponse['message']);
        }

        $idCompra = $buyResponse['id'];

        $details = [];
        foreach ($cart['products'] as $product) {
            $details[] = [
                'id_compra' => $idCompra,
                'id_producto' => $product['id'],
                'cantidad' => $product['cantidad'],
                'precio_unitario' => $product['precio_unitario'],
                'igv' => $product['igv'],
                'precio_total' => $product['total_producto'] ,
                'status' => 1
            ];

            $updateStockResponse = $productModel->updateProductStockByDelta($product['id'], $product['cantidad']);

            if (!$updateStockResponse['status']) {
                throw new Exception('Error al actualizar el stock del producto ID: ' . $product['id'] . '. ' . $updateStockResponse['msg']);
            }
        }

        $detailResponse = $detailBuyModel->createDetailsForBuy($details);

        if (!$detailResponse['status']) {
            throw new Exception($detailResponse['message']);
        }
        unset($_SESSION['cart']);
        echo json_encode(['status' => true, 'message' => 'Compra guardada y stock actualizado exitosamente.']);
    } catch (Exception $e) {
        http_response_code(500);
        echo json_encode(['status' => false, 'message' => $e->getMessage()]);
    }
} else {
    http_response_code(405);
    echo json_encode(['status' => false, 'message' => 'Method not allowed.']);
}
