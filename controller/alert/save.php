<?php
header("Cache-Control: no-cache, must-revalidate");
header("Cache-Control: no-cache, no-store, must-revalidate"); // HTTP 1.1.
header("Pragma: no-cache"); // HTTP 1.0.
header("Expires: 0"); // Proxies.

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = !empty($_POST['id']) ? $_POST['id'] : null;
    $status = !empty($_POST['status']) ? $_POST['status'] : 0;
    $startDate = !empty($_POST['starDate']) ? $_POST['starDate'] : null;
    $title = !empty($_POST['title']) ? $_POST['title'] : null;
    $roleId = (!empty($_POST['rolId']) && $_POST['rolId'] !== 'null') ? $_POST['rolId'] : null;
    $isShow = $_POST['isShow'];
    $description = !empty($_POST['description']) ? $_POST['description'] : null;
    $endDate = !empty($_POST['enDate']) ? $_POST['enDate'] : null;
    $isDeletPhoto = $_POST['isDeletPhoto'];
    try {
       
        if (empty($startDate)) throw new Exception('La fecha de inicio es obligatoria.');
        if (empty($title)) throw new Exception('El título es obligatorio.');
        if (empty($roleId)) throw new Exception('El  rol es obligatorio.');
        if (empty($endDate)) throw new Exception('La fecha de finalización es obligatoria.');
        if ($isShow === null || $isShow === ''|| $isShow === 'null')  throw new Exception('Debes seleccionar la visibilidad.');
        
        
        // Process the uploaded file if it exists
        /*if (isset($_FILES['photo']) && $_FILES['photo']['error'] === UPLOAD_ERR_OK) {

            require_once __DIR__.'../../base/controllerManagementFiles.php';
              $result = createDirectory('../../images/alert/'.$roleId);
              $path = $result['status'] ? $result['path'] : exit(json_encode($result));
              $fullPath= uploadPhotoAll("photo", 'alert_'.$roleId,'alert/'.$roleId);
        }*/
        if (isset($_FILES["photo"]["name"]) && $_FILES["photo"]["error"] == UPLOAD_ERR_OK) {
        $result = uploadImage('alert/'.$roleId, $_FILES['photo'],"../../images/");
        $ullPhat = $result['status']===true ? $result['fullPath'] :throw new Exception($result['msg']);
       }
      
        require_once __DIR__.'../../../models/model_alert.php';
        $alert = new Notification();
       
        if(empty($id)){
         $photo = (isset($ullPhat) && $ullPhat) ? $ullPhat : '';
         $response = $alert->registerNotification($status, $startDate, $endDate, $roleId, $photo, $title, $description, $isShow);

          $alert->setNotificationVisibilityUsers($roleId,$isShow);
          
        }else{
            $notification = $alert->getNotificactionById($id);
            $notificationBd = $notification['status'] == true ? $notification['data'] : null;
            if(empty($notificationBd))  throw new Exception('Notification not found');
             $photo = isset($ullPhat) ? $ullPhat : $notificationBd['photo'];  
            $response = $alert->updateNotification($id, $status, $startDate, $endDate, $roleId, $photo, $title, $description, $isShow);

            $clientEndDateTime = new DateTime($endDate);
            $notificationEndDateTime = new DateTime($notificationBd['endDate']);

            if($notificationBd['isShow'] != intval($isShow) || $clientEndDateTime > $notificationEndDateTime){

                $alert->setNotificationVisibilityUsers($roleId,$isShow);
            } 

        }
        echo json_encode($response);
        
    } catch (Exception $e) {
        echo json_encode(['status' => false, 'msg' => $e->getMessage()]);
    }

} else {
    // Handle non-POST requests
    echo json_encode(['status' => false, 'msg' => 'Invalid request method.']);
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
?>