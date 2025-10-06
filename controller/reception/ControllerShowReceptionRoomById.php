<?php 
session_start();
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
 if (isset($_SESSION['username'])) {
   setcookie("activo", 1, time() + 3600);
         $id_room = htmlspecialchars($_POST['id_room'],ENT_QUOTES,'UTF-8');
         $status = htmlspecialchars($_POST['status'],ENT_QUOTES,'UTF-8');
         $id_client = htmlspecialchars($_POST['id_client'],ENT_QUOTES,'UTF-8');
         $id_reception = htmlspecialchars($_POST['id_reception'],ENT_QUOTES,'UTF-8');

         require_once __DIR__.'../../../models/model_receptions.php';
         $recepcion = new Recepcion();
         $response = $recepcion->showReceptionRoomById($id_room,$status,$id_client,$id_reception);
         echo json_encode($response);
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