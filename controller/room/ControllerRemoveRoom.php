<?php 
session_start();
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
 if (isset($_SESSION['username'])) {
   setcookie("activo", 1, time() + 3600);

         $id = htmlspecialchars($_POST['id'],ENT_QUOTES,'UTF-8');
         $entry=htmlspecialchars($_POST['entry'],ENT_QUOTES,'UTF-8');
         try{
  
         require_once __DIR__.'../../../models/model_room.php';
         $room = new Room();
         $response =$room->Remove_room($id,$entry);
         echo json_encode($response);
         } catch (Exception $e) {

          echo json_encode(['status' => false, 'auth' => false, 'msg' => 'Error al insertar en la base de datos: ' . $e->getMessage()]);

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