<?php
// get-purchase.php
header('Content-Type: application/json');

$id = isset($_GET['id']) ? $_GET['id'] : null;
require_once __DIR__.'../../../models/model_expenses.php';
 $expense = new Expense();
 $status=-1;
try { 
 if (empty($id) || !isset($status))   throw new Exception("El ID y el estado son obligatorios.");
        
$response=$expense->Change_expense_status($id, $status);

 echo json_encode($response);   

} catch (Exception $e) {
   http_response_code(500); 
    echo json_encode(['status' => false, 'msg' => $e->getMessage()]);
}

// Devolver la respuesta como JSON

?>