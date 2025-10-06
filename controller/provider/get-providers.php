<?php
// get-purchase.php
header('Content-Type: application/json');

// Verificar si los parámetros están presentes en la solicitud
$search = isset($_GET['search']) ? $_GET['search'] : null;
$startDate = isset($_GET['start_date']) ? $_GET['start_date'] : null;
$endDate = isset($_GET['end_date']) ? $_GET['end_date'] : null;
$id = isset($_GET['id']) ? $_GET['id'] : null;


  require_once __DIR__ . '../../../models/model_provider.php';
  $provider = new Provider();
try { 
if(!empty($id)) {
  $response = $provider->getProviderById($id);
} else{
  $response = $provider->get_provider($search,$startDate,$endDate);
}


 echo json_encode($response);   

} catch (Exception $e) {
   http_response_code(500); 
    echo json_encode(['status' => false, 'msg' => $e->getMessage()]);
}

// Devolver la respuesta como JSON

?>
