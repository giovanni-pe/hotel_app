<?php
header('Content-Type: application/json');
require_once __DIR__ . '/../../models/model_sales.php';

// Obtener los parámetros de la URL
$id = isset($_GET['id']) ? intval($_GET['id']) : null;
$id_client = isset($_GET['id_client']) ? intval($_GET['id_client']) : null;
$room_id = isset($_GET['room_id']) ? intval($_GET['room_id']) : null;
$status=2;
$response = array();

try {
    $model = new Sales();
    $result = $model->getClientReservationDetails($id_client, $id);
    $result['sales'] =$model->getClientProductRoom($room_id, $id, $status);
    $result['reception'] = $model->getLatestReservationDetails($id_client , $room_id );


    echo json_encode($result);
} catch (Exception $e) {
    $response = array('status' => false, 'msg' => 'Error: ' . $e->getMessage());
}


?>

