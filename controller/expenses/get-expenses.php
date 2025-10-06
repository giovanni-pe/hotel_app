<?php
// get-purchase.php
header('Content-Type: application/json');

// Verificar si los parámetros están presentes en la solicitud
$search = isset($_GET['search']) ? $_GET['search'] : null;
$start_date = isset($_GET['start_date']) ? $_GET['start_date'] : null;
$end_date = isset($_GET['end_date']) ? $_GET['end_date'] : null;
$status = isset($_GET['status']) ? $_GET['status'] : 1;
require_once __DIR__.'../../../models/model_expenses.php';
  $expense = new Expense();
try { 
$response=$expense->List_expenses($start_date , $end_date , $status);
 echo json_encode($response);   

} catch (Exception $e) {
   http_response_code(500); 
    echo json_encode(['status' => false, 'msg' => $e->getMessage()]);
}

// Devolver la respuesta como JSON

?>
