<?php 
session_start();
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
 if (isset($_SESSION['username'])) {
   setcookie("activo", 1, time() + 3600);
         $id_sale = htmlspecialchars($_POST['id_sale'],ENT_QUOTES,'UTF-8');
        

         require_once __DIR__.'../../../models/model_sales.php';
         $sales = new Sales();
         $response = $sales->removeSale($id_sale);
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