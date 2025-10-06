<?php
// Devuelve la respuesta en formato JSON
header('Content-Type: application/json');

try {
    // Obtener los parámetros de la solicitud
    $search = isset($_GET['search_alls']) ? $_GET['search_alls'] : null;
    $start_date = isset($_GET['startDate']) ? $_GET['startDate'] : null;
    $date_end = isset($_GET['endDate']) ? $_GET['endDate'] : null;
    $typeInvoiced = isset($_GET['type']) ? $_GET['type'] : null;
    $userId = isset($_GET['userId']) ? $_GET['userId'] : null;
    $product_type_id = isset($_GET['product_type_id']) ? $_GET['product_type_id'] : null;

    // Incluir el modelo de ventas
    require_once __DIR__ . '../../../models/model_service.php';

        $service = new Service();
        $consulta = $service->get_top_selling_services($start_date);
    // Devolver la respuesta en formato JSON
    echo json_encode($consulta);

} catch (Exception $e) {
    // Manejar excepciones y devolver un mensaje de error
    echo json_encode(['status' => false, 'msg' => 'Error: ' . $e->getMessage()]);
}
?>