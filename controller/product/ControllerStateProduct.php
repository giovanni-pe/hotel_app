<?php 
session_start();
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
 if (isset($_SESSION['username'])) {
   setcookie("activo", 1, time() + 3600);
   $id = htmlspecialchars($_POST['id'],ENT_QUOTES,'UTF-8');
   $entry=htmlspecialchars($_POST['entry'],ENT_QUOTES,'UTF-8');
   try{
    require_once __DIR__.'../../../models/model_product.php';
   $product = new Product();
   $response =$product->changeStatusProduct($id,$entry);
   echo json_encode($response);
   } catch (Exception $e) {
        // Manejar la excepción
        $response = array('status' => false, 'auth' => false, 'msg' => 'Excepción: ' . $e->getMessage(), 'data' => '');
        echo json_encode($response);
         }
 } else {
  $response = array('status' => false, 'auth' => false, 'msg' => 'No Autorizado', 'data' => '');
  http_response_code(403);
  echo json_encode($response);
  return;
}

}else {
 $response = array('status' => false,'auth' => false,'msg' => 'SOLO SE PUEDE POST.','data'=> '' ,'tipo'=>'alert-danger');
 http_response_code(405);
 echo json_encode($response);
}
//listo
?>