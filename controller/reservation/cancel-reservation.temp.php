<?php
header("Content-Type: application/json");
require_once __DIR__.'/../../models/model_reservation.php';

try {
    $id = isset($_GET['id']) ? $_GET['id'] : null;
    $status = isset($_GET['status']) ? $_GET['status'] : null;

    $reservation = new Reservation();
  $consulta = $reservation->cancel_reservation($id,$status);
    echo json_encode($consulta);

} catch (Exception $e) {
    http_response_code($e->getCode() ?: 500);
    echo json_encode(['status' => false, 'msg' => $e->getMessage()]);
}


?>