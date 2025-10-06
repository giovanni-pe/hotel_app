<?php 
session_start();
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
 if (isset($_SESSION['username'])) {
   setcookie("activo", 1, time() + 3600);


   $id = htmlspecialchars($_POST['id'],ENT_QUOTES,'UTF-8');
   $name=htmlspecialchars($_POST['name'],ENT_QUOTES,'UTF-8');
   $lastName = htmlspecialchars($_POST['last_name'],ENT_QUOTES,'UTF-8');
   $dni = htmlspecialchars($_POST['dni'],ENT_QUOTES,'UTF-8');
   $code = htmlspecialchars($_POST['code'],ENT_QUOTES,'UTF-8');
   $phone=htmlspecialchars($_POST['phone'],ENT_QUOTES,'UTF-8');
   $origin = htmlspecialchars($_POST['origin'],ENT_QUOTES,'UTF-8');
   $reason = htmlspecialchars($_POST['reason'],ENT_QUOTES,'UTF-8');
   $description = htmlspecialchars($_POST['description'],ENT_QUOTES,'UTF-8');
   $email = htmlspecialchars($_POST['email'],ENT_QUOTES,'UTF-8');
   $status = 1;

   $isDeletePhoto = filter_var($_POST['isDeletePhoto'], FILTER_VALIDATE_BOOLEAN);

   require_once __DIR__.'../../base/Controller_data.php';
   if (trim($dni) !== clean_input_characters($dni)) {
     $response = array('status' => false, 'auth' => false, 'msg' => 'Bad Request', 'data' => '');
     echo json_encode($response);
     return;
   }

   require_once __DIR__.'../../../models/model_client.php';
   $client = new Client();
          //verificamos foto eliminado
   $photoCurrent =  $client->photoCurrentClient($id);
   if($isDeletePhoto === true){
    if ($photoCurrent && file_exists($photoCurrent)) unlink($photoCurrent);
    $photoCurrent='';
  }

         //manegar archivo
  if (isset($_FILES["photo"]["name"]) && $_FILES["photo"]["error"] == UPLOAD_ERR_OK) {
    require_once __DIR__.'../../base/controllerManagementFiles.php';
   $fileName= uploadPhotoAll("photo",  $name,'client');
 }

 $photo = (isset($fileName) && $fileName) ? $fileName : $photoCurrent;

 $response =$client->updateClient($id, $name, $lastName, $dni, $code, $phone, $origin, $reason, $description, $email, $status, $photo, $address=0);
 echo json_encode($response);
} else {
  $response = array('status' => false, 'auth' => false, 'msg' => 'No Autorizado', 'data' => '');
  echo json_encode($response);
  return;
}

}else {
 $response = array('status' => false,'auth' => false,'msg' => 'SOLO SE PUEDE POST.','data'=> '' ,'tipo'=>'alert-danger');
 echo json_encode($response);
}
//listo
?>
