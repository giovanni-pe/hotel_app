<?php 
session_start();
if ($_SERVER['REQUEST_METHOD'] == 'GET') {
 if (isset($_SESSION['username'])) {
   setcookie("activo", 1, time() + 3600);
  

    require_once __DIR__.'../../../models/model_product.php';
      $product = new Product();

    $search = isset($_GET['search']) ? $_GET['search'] : null;
    
      $response = $product->productSearchByAll($search);
   echo json_encode($response);
 } else {
  $response = array('status' => false, 'auth' => false, 'msg' => 'No Autorizado', 'data' => '');
  http_response_code(403);
  echo json_encode($response);
  return;
}

}else {
 $response = array('status' => false,'auth' => false,'msg' => 'SOLO SE PUEDE GET.','data'=> '' ,'tipo'=>'alert-danger');
 http_response_code(405);
 echo json_encode($response);
}
//listo
?>