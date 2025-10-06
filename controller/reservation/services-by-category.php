<?php 
header('Content-Type: application/json');
require_once __DIR__.'/../../models/model_reservation.php';
try {
      $category_id = isset($_GET['category']) ? (int)$_GET['category'] : null;
      $recepcion = new Reservation();
      $response =$recepcion->getServicesByCategoryId($category_id);
       echo json_encode($response);
} catch (Exception $e) {
    http_response_code($e->getCode() ?: 500);
    echo json_encode(['status' => false, 'msg' => $e->getMessage()]);
}   
//listo
 ?>