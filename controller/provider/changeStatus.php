<?php
// get-purchase.php
header('Content-Type: application/json');

// Verificar si los parámetros están presentes en la solicitud
$id = isset($_GET['id']) ? $_GET['id'] : null;
$status = isset($_GET['status']) ? intval($_GET['status']) : null; // Convertir a entero

// Alternar el estado
if ($status === 0) {
    $status = 1; // Cambia de 0 a 1
} elseif ($status === 1) {
    $status = 0; // Cambia de 1 a 0
}


  require_once __DIR__ . '../../../models/model_provider.php';
  $provider = new Provider();
try {   
$response = $provider->provider_change_status($id,$status );
 echo json_encode($response);   

} catch (Exception $e) {
   http_response_code(500); 
    echo json_encode(['status' => false, 'msg' => $e->getMessage()]);
}

// Devolver la respuesta como JSON

?>