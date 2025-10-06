<?php
session_start();
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
  if (isset($_SESSION['username'])) {
    setcookie("activo", 1, time() + 3600);
    try {
      $id = htmlspecialchars($_POST['id'], ENT_QUOTES, 'UTF-8');
      require_once __DIR__ . '../../../models/model_product.php';
      //require_once __DIR__ . '../../../models/model_product_type.php';
      $product = new Product();
      $response = $product->showProduct($id);
      //$productType = new ProductType();
      //$productTypes = $productType->productTypesSelect();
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
} else {
  $response = array('status' => false, 'auth' => false, 'msg' => 'SOLO SE PUEDE POST.', 'data' => '', 'tipo' => 'alert-danger');
  http_response_code(405);
  echo json_encode($response);
}
//listo
