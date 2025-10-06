<?php 
session_start();
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
 if (isset($_SESSION['username'])) {
   setcookie("activo", 1, time() + 3600);


   $id = htmlspecialchars($_POST['id'],ENT_QUOTES,'UTF-8');
   $name=htmlspecialchars($_POST['name'],ENT_QUOTES,'UTF-8');
   $number = htmlspecialchars($_POST['number'],ENT_QUOTES,'UTF-8');
   $price = htmlspecialchars($_POST['price'],ENT_QUOTES,'UTF-8');
   $detail = htmlspecialchars($_POST['detail'],ENT_QUOTES,'UTF-8');
   $state=htmlspecialchars($_POST['state'],ENT_QUOTES,'UTF-8');
   $floor = htmlspecialchars($_POST['floor'],ENT_QUOTES,'UTF-8');
   $status = htmlspecialchars($_POST['status'],ENT_QUOTES,'UTF-8');
   $id_level = htmlspecialchars($_POST['id_level'],ENT_QUOTES,'UTF-8');
   $id_category = htmlspecialchars($_POST['id_category'],ENT_QUOTES,'UTF-8');
   $isDeletePhoto = filter_var($_POST['isDeletePhoto'], FILTER_VALIDATE_BOOLEAN);

   require_once __DIR__.'../../base/Controller_data.php';
   if (trim( $name ) !== clean_input_characters( $name )) {
     $response = array('status' => false, 'auth' => false, 'msg' => 'Bad Request', 'data' => '');
     echo json_encode($response);
     return;
   }

   require_once __DIR__.'../../../models/model_room.php';
   $room = new Room();
          //verificamos foto eliminado
   $photoCurrent = $room->photoCurrentRooms($id);
   if($isDeletePhoto === true){
    if ($photoCurrent && file_exists($photoCurrent)) unlink($photoCurrent);
    $photoCurrent='';
  }

         //manegar archivo
  if (isset($_FILES["photo"]["name"]) && $_FILES["photo"]["error"] == UPLOAD_ERR_OK) {
    require_once __DIR__.'../../base/controllerManagementFiles.php';
   $fileName= uploadPhotoAll("photo",  $name,'rooms');
 }

 $photo = (isset($fileName) && $fileName) ? $fileName : $photoCurrent;

 $response =$room->Update_room($id, $name, $number, $price, $detail, $state, $photo, $floor, $status, $id_level, $id_category);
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
