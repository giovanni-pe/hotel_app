<?php
header('Content-Type: application/json');
try {

    $start_date = isset($_GET['startDate']) ? $_GET['startDate'] : null;
    $date_end = isset($_GET['endDate']) ? $_GET['endDate'] : null;
    $type = isset($_GET['type']) ? $_GET['type'] : null;
    $userId = isset($_GET['userId']) ? $_GET['userId'] : null;
    $paymentId = isset($_GET['paymentId']) ? $_GET['paymentId'] : null;
    require_once __DIR__.'../../../models/model_sales.php';
$sales = new Sales();
$response = $sales->get_sumary_type_paymets($start_date, $date_end, $paymentId, $userId);
    // Devolver la respuesta en formato JSON
    echo json_encode($response);

} catch (Exception $e) {
    // Manejar excepciones y devolver un mensaje de error
    echo json_encode(['status' => false, 'msg' => 'Error: ' . $e->getMessage()]);
}
?>