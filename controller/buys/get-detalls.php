<?php
// get-purchase.php
header('Content-Type: application/json');

// Verificar si los parámetros están presentes en la solicitud
$id = isset($_GET['id']) ? $_GET['id'] : null;

require_once '../../models/model_buy.php';
$buyModel = new Buy();


try {
    
$response = $buyModel->get_purchase_by_id($id);
$response['detalls']= $buyModel->get_purchase_details_by_id($id);
 echo json_encode($response);   

} catch (Exception $e) {
   http_response_code(500); 
    echo json_encode(['status' => false, 'msg' => $e->getMessage()]);
}

// Devolver la respuesta como JSON

?>