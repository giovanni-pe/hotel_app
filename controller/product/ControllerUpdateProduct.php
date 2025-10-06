<?php
session_start();
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
  if (isset($_SESSION['username'])) {
    setcookie("activo", 1, time() + 3600);


    $id = htmlspecialchars($_POST['id'], ENT_QUOTES, 'UTF-8');
    $name = htmlspecialchars($_POST['name'], ENT_QUOTES, 'UTF-8');
    $code = htmlspecialchars($_POST['code'], ENT_QUOTES, 'UTF-8');
    $barcode = htmlspecialchars($_POST['barcode'], ENT_QUOTES, 'UTF-8');
    $price = htmlspecialchars($_POST['price'], ENT_QUOTES, 'UTF-8');
    $description = htmlspecialchars($_POST['description'], ENT_QUOTES, 'UTF-8');
    $stock = htmlspecialchars($_POST['stock'], ENT_QUOTES, 'UTF-8');
    $status = htmlspecialchars($_POST['status'], ENT_QUOTES, 'UTF-8');
    $id_product_type = htmlspecialchars($_POST['id_product_type'], ENT_QUOTES, 'UTF-8');
    //$photo = htmlspecialchars($_POST['photo'],ENT_QUOTES,'UTF-8');

    $id_product_class = htmlspecialchars($_POST['id_product_class'], ENT_QUOTES, 'UTF-8');
    $categoryId =null; //htmlspecialchars($_POST['categoryId'], ENT_QUOTES, 'UTF-8');
    $unidad = htmlspecialchars($_POST['unidad'], ENT_QUOTES, 'UTF-8');
    $warehouseId = htmlspecialchars($_POST['warehouseId'], ENT_QUOTES, 'UTF-8');
    $typeAffectationId = htmlspecialchars($_POST['typeAffectationId'], ENT_QUOTES, 'UTF-8');

    if (empty($id_product_class)) throw new Exception("Error: La clase del producto es requerida.");
    //if (empty($categoryId)) throw new Exception("Error: La categoría es requerida.");
    if (empty($unidad)) throw new Exception("Error: La unidad es requerida.");

    if (empty($warehouseId)) throw new Exception("Error: El ID del almacén es requerido.");
    if (empty($typeAffectationId)) throw new Exception("Error: El ID de afectación es requerido.");

    $isDeletePhoto = filter_var($_POST['isDeletePhoto'], FILTER_VALIDATE_BOOLEAN);
    try {

      if (empty($name)) throw new Exception("Error Nombre del producto es requerrido.", 1);
      if (empty($code)) throw new Exception("Error código del producto es requerrido.", 1);
      if (empty($barcode)) throw new Exception("Error codigo barra del producto es requerrido.", 1);
      if (empty($price)) throw new Exception("Error precio del producto es requerrido.", 1);
      if (empty($stock)) throw new Exception("Error stok del producto es requerrido.", 1);

  

      require_once __DIR__ . '../../base/Controller_data.php';
      if (trim($code) !== clean_input_characters($code)) {
        $response = array('status' => false, 'auth' => false, 'msg' => 'Bad Request', 'data' => '');
        echo json_encode($response);
        return;
      }

      require_once __DIR__ . '../../../models/model_product.php';
      $product = new Product();
      //verificamos foto eliminado
      $photoCurrent =   $product->photoCurrentProduct($id);
      if ($isDeletePhoto === true) {
        if ($photoCurrent && file_exists($photoCurrent)) unlink($photoCurrent);
        $photoCurrent = '';
      }

      //manegar archivo
      if (isset($_FILES["photo"]["name"]) && $_FILES["photo"]["error"] == UPLOAD_ERR_OK) {
       
       // $_fileName = uniqid() . '.png';

       if (isset($_FILES["photo"]["name"]) && $_FILES["photo"]["error"] == UPLOAD_ERR_OK) {

        // Verificar si el archivo es una imagen válida
        $allowedMimeTypes = ['image/jpeg', 'image/png', 'image/gif']; // Tipos permitidos
        $fileMimeType = mime_content_type($_FILES["photo"]["tmp_name"]);
        
        if (in_array($fileMimeType, $allowedMimeTypes)) {
            
            // Generar un nombre único para el archivo
            $_fileName = uniqid() . '.png';
            
            // Definir la ruta de destino, por ejemplo: 'products'
            $uploadDirectory =  "../../images/products/"; 
            
            
            $ullPhat = $uploadDirectory . $_fileName;
            
            // Intentar mover el archivo cargado al directorio de destino
            if (move_uploaded_file($_FILES["photo"]["tmp_name"], $ullPhat)) {
                $fullPath = $ullPhat;  // Asignar la ruta de la foto cargada
            } else {
                // Error al mover el archivo
                $fullPath = '';
               
            }
            
        } else {
            // El archivo no es una imagen válida
            $fullPath = '';
           
        }
    
    } else {
      
        $fullPath = '';
       
    }
       
      }

      $photo = (isset($fullPath) && $fullPath) ? $fullPath : $photoCurrent;

      $response = $product->updateProduct($id, $name, $code, $barcode, $price, $description, $stock, $status, $id_product_type, $photo,$id_product_class, $unidad,$warehouseId, $typeAffectationId);
      echo json_encode($response);
    } catch (Exception $e) {
      // Manejar la excepción
      $response = array('status' => false, 'auth' => false, 'msg' => 'Excepción: ' . $e->getMessage(), 'data' => '');
      echo json_encode($response);
    }
  } else {
    $response = array('status' => false, 'auth' => false, 'msg' => 'No Autorizado', 'data' => '');
    echo json_encode($response);
    return;
  }
} else {
  $response = array('status' => false, 'auth' => false, 'msg' => 'SOLO SE PUEDE POST.', 'data' => '', 'tipo' => 'alert-danger');
  echo json_encode($response);
}
//listo
