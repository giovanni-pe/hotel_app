<?php
session_start();
header('Content-Type: application/json');
require_once __DIR__.'../../../models/model_expenses.php';
try {
    $json = file_get_contents('php://input');
    $data = json_decode($json, true);
if (empty($data['issue_date']))   throw new Exception("La fecha de emisión es obligatoria.");
if (empty($data['expense_amout']))   throw new Exception("El monto es obligatorio.");
if (empty($data['expenses_chasbox']))   throw new Exception("La cuenta es obligatoria.");
if (empty($data['expenses_description']))   throw new Exception("La descripción es obligatoria.");
if (empty($data['type_expense']))   throw new Exception("El tipo de gasto es obligatorio.");

$status=1;

$type_document_id = !empty($data['type_document_id']) ? $data['type_document_id'] : null;
$serie = !empty($data['serie']) ? $data['serie'] : null;
$receipt_number = !empty($data['receipt_number']) ? $data['receipt_number'] : null;
$provider_id = !empty($data['provider_id']) ? $data['provider_id'] : null;


date_default_timezone_set('America/Lima');
 $currentTime = date('H:i:s'); 
 $user_id = $_SESSION["iduser"];

 $expense = new Expense();
if(empty($data['id'])){
   $result = $expense->Register_expense($data['issue_date'], $data['expenses_description'],
    $data['expense_amout'], 
  $data['type_expense'],$data['expenses_chasbox'] ,$currentTime, $user_id,
   $status,$type_document_id,$serie,$receipt_number,$provider_id);
}else{
   $result = $expense->Update_expense($data['id'], $data['issue_date'], $data['expenses_description'], $data['expense_amout'], 
   $data['type_expense'], $data['expenses_chasbox'],$currentTime, $user_id,
    $status,$type_document_id,$serie,$receipt_number,$provider_id);  
}
    
 echo json_encode($result);
    
} catch (Exception $e) {
    // Manejo de errores
    echo json_encode(['status' => false, 'msg' => $e->getMessage()]);
}
?>