<?php
// Devuelve la respuesta en formato JSON
header('Content-Type: application/json');
require_once __DIR__ . '../../../models/model_sales.php';
    $model = new Sales();
try {
     $year = isset($_GET['year']) ? intval($_GET['year']) : 0;
    $month = isset($_GET['month']) ? intval($_GET['month']) : 0;

    if ($year <= 0 || $month <= 0 || $month > 12) {
        throw new Exception('Parámetros inválidos');
    }
    $sales = $model->getSalesByDay($year, $month);

    echo json_encode($sales);

} catch (Exception $e) {
    http_response_code(400);
    echo json_encode(['error' => $e->getMessage()]);
    exit;
}