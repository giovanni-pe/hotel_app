<?php
require_once __DIR__."/../../vendor/autoload.php";
use Domain\Entity\Product;
use Infrastructure\Repository\ProductRepository;

session_start();
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
  if (isset($_SESSION['username'])) {
    setcookie("activo", 1, time() + 3600);

    $id = htmlspecialchars($_POST['id'], ENT_QUOTES, 'UTF-8');
    $name = htmlspecialchars($_POST['name'], ENT_QUOTES, 'UTF-8');
    $code =  htmlspecialchars($_POST['barcode'], ENT_QUOTES, 'UTF-8');
    $barcode = htmlspecialchars($_POST['barcode'], ENT_QUOTES, 'UTF-8');
    $price = htmlspecialchars($_POST['price'], ENT_QUOTES, 'UTF-8');
    $description = htmlspecialchars($_POST['description'], ENT_QUOTES, 'UTF-8');
    $stock = htmlspecialchars($_POST['stock'], ENT_QUOTES, 'UTF-8');
    $status = htmlspecialchars($_POST['status'], ENT_QUOTES, 'UTF-8');
    $id_product_type = htmlspecialchars($_POST['id_product_type'], ENT_QUOTES, 'UTF-8');
    //$photo = htmlspecialchars($_POST['photo'],ENT_QUOTES,'UTF-8');
    $isDeletePhoto = htmlspecialchars($_POST['isDeletePhoto'], ENT_QUOTES, 'UTF-8');
     

    
    $id_product_class = htmlspecialchars($_POST['id_product_class'], ENT_QUOTES, 'UTF-8');
    $categoryId =null; //htmlspecialchars($_POST['categoryId'], ENT_QUOTES, 'UTF-8');
    $unidad = htmlspecialchars($_POST['unidad'], ENT_QUOTES, 'UTF-8');
    $warehouseId = htmlspecialchars($_POST['warehouseId'], ENT_QUOTES, 'UTF-8');
    $typeAffectationId = htmlspecialchars($_POST['typeAffectationId'], ENT_QUOTES, 'UTF-8');

    try {

      if (empty($name)) throw new Exception("Error Nombre del producto es requerrido.", 1);
      if (empty($code)) throw new Exception("Error código del producto es requerrido.", 1);
      if (empty($barcode)) throw new Exception("Error codigo barra del producto es requerrido.", 1);
      if (empty($price)) throw new Exception("Error precio del producto es requerrido.", 1);
     // if (empty($stock)) throw new Exception("Error stok del producto es requerrido.", 1);
      if (empty($id_product_type)) throw new Exception("Error Clase/Tipo del producto es requerrido.", 1);

      if (empty($id_product_class)) throw new Exception("Error: La clase del producto es requerida.");
      //if (empty($categoryId)) throw new Exception("Error: La categoría es requerida.");
      if (empty($unidad)) throw new Exception("Error: La unidad es requerida.");
      if (empty($id_product_type)) throw new Exception("Error: El tipo de producto es requerido.");
      if (empty($warehouseId)) throw new Exception("Error: El ID del almacén es requerido.");
      if (empty($typeAffectationId)) throw new Exception("Error: El ID de afectación es requerido.");

      require_once __DIR__ . '../../base/Controller_data.php';
      if (trim($name) !== clean_input_characters($name)) {
        $response = array('status' => false, 'auth' => false, 'msg' => 'Bad Request', 'data' => '');
        echo json_encode($response);
        return;
      }
      //manegar archivo
      if (isset($_FILES["photo"]["name"]) && $_FILES["photo"]["error"] == UPLOAD_ERR_OK) {
        $result = uploadImage('products', $_FILES['photo'],"../../images/");
        $ullPhat = $result['status']===true ? $result['fullPath'] :throw new Exception($result['msg']);

        
      }

      $photo = (isset($ullPhat) && $ullPhat) ? $ullPhat : '';
      $response=0;
      $product_repository = new ProductRepository();
      $product = $product_repository->findProductByName($name);
      if ($product instanceof Product) {

        $product->set_price($price);
        $product->set_description($description);
        $product->set_stock($product->get_stock() + $stock);
        $product->set_status($status);
        $product->set_product_type_id($id_product_type);
        $product->set_class_id($id_product_class);
        $product->set_category_id($categoryId);
        $product->set_unidad($unidad);
        $product->set_warehouse_id($warehouseId);
        $product->set_type_affecction_id($typeAffectationId);
        $product->set_photo($photo);
        $response = $product_repository->save($product);
      } else {
        $newProduct = new Product();
        $newProduct->set_name($name);
        $newProduct->set_code($code);
        $newProduct->set_barcode($barcode);
        $newProduct->set_price($price);
        $newProduct->set_description($description);
        $newProduct->set_stock($stock);
        $newProduct->set_status($status);
        $newProduct->set_product_type_id($id_product_type);
        $newProduct->set_class_id($id_product_class);
        $newProduct->set_category_id($categoryId);
        $newProduct->set_unidad($unidad);
        $newProduct->set_warehouse_id($warehouseId);
        $newProduct->set_type_affecction_id($typeAffectationId);
        $newProduct->set_photo($photo);
        $newProduct->set_user_creation($_SESSION['iduser']);
        $response = $product_repository->save($newProduct);
      }


      $response = array('status' =>$response, 'auth' => true, 'msg' => 'Se ha registrado el producto ' , 'data' => '');
   
      echo json_encode($response);
    } catch (Exception $e) {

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

function uploadImage($directName, $image,$phatBase) {
  try {
      // Verificar que se haya recibido una imagen
      if (!isset($image["name"]) || $image["error"] !== UPLOAD_ERR_OK)   throw new Exception("Error al cargar la imagen.");
      
      $uploadDirectory =  $phatBase . $directName; // La URL proporcionada (ajustar según sea necesario)
      if (!is_dir($uploadDirectory)) {
          if (!mkdir($uploadDirectory, 0777, true))  throw new Exception("Error al crear el directorio: $uploadDirectory");
          
      }
      // Verificar si el archivo cargado es una imagen válida
      $allowedMimeTypes = ['image/jpeg', 'image/png', 'image/gif']; // Tipos de archivo permitidos
      $fileMimeType = mime_content_type($image["tmp_name"]);
      if (!in_array($fileMimeType, $allowedMimeTypes))  throw new Exception("El archivo no es una imagen válida.");
      // Generar un nombre único para el archivo
      $_fileName = uniqid() . '.' . pathinfo($image["name"], PATHINFO_EXTENSION);
      // Establecer la ruta completa del archivo
      $fullPath = $uploadDirectory . '/' . $_fileName;
      // Mover el archivo cargado al directorio de destino
      if (!move_uploaded_file($image["tmp_name"], $fullPath))   throw new Exception("Error al mover el archivo cargado.");
      // Retornar la ruta completa del archivo subido
     
      return ['status' => true,'fullPath'=>$fullPath, 'msg' =>'El archio se a subido corectamente'];
  } catch (Exception $e) {
      // Capturar cualquier error y devolver el mensaje
      return ['status' => false,'fullPath'=>'', 'msg' => $e->getMessage()];
  }
}

//listo
