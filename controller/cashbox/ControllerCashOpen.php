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
      $opening_date=htmlspecialchars($_POST['opening_date'],ENT_QUOTES,'UTF-8');
      $opening_time=htmlspecialchars($_POST['opening_time'],ENT_QUOTES,'UTF-8');
      $opening_amount=htmlspecialchars($_POST['opening_amount'],ENT_QUOTES,'UTF-8');
      $typeMoney=htmlspecialchars($_POST['typeMoney'],ENT_QUOTES,'UTF-8');
      $state=htmlspecialchars($_POST['state'],ENT_QUOTES,'UTF-8');
      $id_user = $_SESSION["iduser"];

      //validar
      if(isset($state) && $state === 'open'){

        if (empty($opening_date) || empty($opening_time) ||  empty($typeMoney)) {
             echo json_encode(array('status' => false, 'auth' => false,'msg' => 'Fechas o moneda estan vacios.'));
            exit();
        }
      }
      if(isset($state) && $state === 'closed'){
        if (empty($id)){
            echo json_encode(array('status' => false, 'auth' => false,'msg' => 'Caja no identificado'));
            exit();
        }
       }
      
       //validar session
       if(empty($id_user)){ throw new Exception('Usuario no autorizado');}
       require_once __DIR__.'../../base/Controller_data.php';
        if (trim($state) !== clean_input_characters($state)) { throw new Exception('Bad Request');}

        require_once __DIR__.'../../../models/model_cash.php';
        $cashbox = new Cash();
         
        //operations
        if(isset($state) && $state === 'open'){
            //verificar si realmente estubo cerrado
            $currentCashboxState = $cashbox->checkCashboxState($id_user);
            if($currentCashboxState === 'closed'){

                $response =$cashbox->Register_cash($id, '', $opening_amount, 0.0, 0.0, 0.0, $opening_date, $opening_time, null, null, $typeMoney, $cash_user, $state, $status=1);
          
            }elseif ($currentCashboxState === 'open'){
                echo json_encode(array('status' => false, 'auth' => false,'msg' => 'No se pudo completar el registro.'));
                exit();
            }elseif ($currentCashboxState == null){
                $state = 'open';
                $response = $cashbox->Register_cash('New', $opening_amount, 0.0, 0.0, 0.0, $opening_date, $opening_time, null, null, $typeMoney, $id_user, $state, $status=1);
            }
           
           if ($response['status']) {
                $_SESSION['CASHBOX_ID'] = $response['cashboxId']; 
              
            }
         }
         if(isset($state) && $state === 'closed'){

            date_default_timezone_set('America/Lima');
            $currentDate = date('Y-m-d'); 
            $currentTime = date('H:i:s'); 
            $response =$cashbox->Update_cash($id,$currentDate, $currentTime,  $state);
           }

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