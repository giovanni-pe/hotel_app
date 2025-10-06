<?php
header('Content-Type: application/json');

if (!isset($_GET['id']) || empty($_GET['id'])) {
    http_response_code(400); // Bad Request
    echo json_encode([ 'success' => false,  'message' => 'ID no proporcionado' ]);
    exit;
}
require_once __DIR__ . '../../../models/model_sales.php';
$sale = new Sales();

try {
    $id = intval($_GET['id']);
$response= $sale->manageSalesToDelete($id);
echo json_encode($response);
} catch (Exception $e) {
    http_response_code(500); // Internal Server Error
    echo json_encode([
        'success' => false,
        'message' => 'Error al eliminar el registro: ' . $e->getMessage()
    ]);
}
