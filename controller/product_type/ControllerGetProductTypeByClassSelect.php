<?php
header('Content-Type: application/json');
require_once __DIR__ . '/../../models/model_product_type.php';
try {
    $class_id = isset($_GET['class_id']) ? (int)$_GET['class_id'] : null;


    $productType = new ProductType();
    $response = $productType->productTypesByClassSelect($class_id);
    echo json_encode($response);
} catch (Exception $e) {
    http_response_code($e->getCode() ?: 500);
    echo json_encode(['status' => false, 'msg' => $e->getMessage()]);
}
//listo
