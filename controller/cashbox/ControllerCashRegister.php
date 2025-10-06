<?php 
session_start();
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
 if (isset($_SESSION['username'])) {
     setcookie("activo", 1, time() + 3600);
     try {
        if (!isset($_SESSION['username'])) {
            throw new Exception('No Autorizado', 403);
        }
     
     $id = htmlspecialchars($_POST['id'],ENT_QUOTES,'UTF-8');
     $name=htmlspecialchars($_POST['name'],ENT_QUOTES,'UTF-8');
     $opening_amount=htmlspecialchars($_POST['opening_amount'],ENT_QUOTES,'UTF-8');
     $lodging_amount=htmlspecialchars($_POST['lodging_amount'],ENT_QUOTES,'UTF-8');
      $sales_amount=htmlspecialchars($_POST['sales_amount'],ENT_QUOTES,'UTF-8');
     $closing_amount=htmlspecialchars($_POST['closing_amount'],ENT_QUOTES,'UTF-8');
     $opening_date=htmlspecialchars($_POST['opening_date'],ENT_QUOTES,'UTF-8');
      $opening_time=htmlspecialchars($_POST['opening_time'],ENT_QUOTES,'UTF-8');
     $closing_date=htmlspecialchars($_POST['closing_date'],ENT_QUOTES,'UTF-8');
     $closing_time=htmlspecialchars($_POST['closing_time'],ENT_QUOTES,'UTF-8');
      $state=htmlspecialchars($_POST['state'],ENT_QUOTES,'UTF-8');
      $typeMoney=htmlspecialchars($_POST['typeMoney'],ENT_QUOTES,'UTF-8');

      $closing_date = !empty($closing_date_input) ? $closing_date_input : null;
      $closing_time = !empty($closing_time_input) ? $closing_time_input : null;
       $id  = !empty($id ) ? $id  : null;
      

     
      $cash_user = $_SESSION["iduser"];

      $requiredParams = array( 'name','opening_date', 'opening_time', 'state','typeMoney');  
      foreach ($requiredParams as $param) {
          if (empty($_POST[$param])) {
              throw new Exception('Campo ' . $param . ' está vacío.');
          }
      }
       if(empty($cash_user)){ throw new Exception('Usuario no autorizado');}

       require_once __DIR__.'../../base/Controller_data.php';
        if (trim($name) !== clean_input_characters($name)) { throw new Exception('Bad Request');}
        require_once __DIR__.'../../../models/model_cash.php';
        $cashbox = new Cash();
        $response =$cashbox->Register_cash( $name, $opening_amount, $lodging_amount, $sales_amount, $closing_amount, $opening_date, $opening_time, $closing_date, $closing_time,$typeMoney,$cash_user, $state, $status=1);
       echo json_encode($response);
    } catch (Exception $e) {
        $response = array('status' => false, 'auth' => false, 'msg' => $e->getMessage(), 'data' => '', 'tipo' => 'alert-danger');
    
        echo json_encode($response);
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

 ?>