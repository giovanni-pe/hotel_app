<?php
// get-purchase.php
header('Content-Type: application/json');
// Verificar si los parámetros están presentes en la solicitud
$id = isset($_GET['id']) ? $_GET['id'] : null;

  require_once __DIR__ . '../../../models/model_provider.php';
  $provider = new Provider();
try { 

  $response = $provider->provider_change_status($id, -1);
 echo json_encode($response);   

} catch (Exception $e) {
   http_response_code(500); 
    echo json_encode(['status' => false, 'msg' => $e->getMessage()]);
}

// Devolver la respuesta como JSON

?>
