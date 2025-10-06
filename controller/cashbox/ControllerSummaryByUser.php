<?php 
session_start();
if ($_SERVER['REQUEST_METHOD'] == 'GET' || $_SERVER['REQUEST_METHOD'] == 'POST') {
 if (isset($_SESSION['username'])) {
     setcookie("activo", 1, time() + 3600);
     try {
        if (!isset($_SESSION['username'])) {
            throw new Exception('No Autorizado', 403);
        }
      $cash_user = $_SESSION["iduser"];

       if(empty($cash_user)){ throw new Exception('Usuario no autorizado');}

        require_once __DIR__.'../../../models/model_cash.php';
        $cashbox = new Cash();

        $response =$cashbox->getSumarryByUser($cash_user);
        error_log(print_r($response, true)); // Check the PHP error log for this output
        header('Content-Type: application/json');
       echo json_encode($response);
    } catch (Exception $e) {
        $response = array('status' => false, 'auth' => false, 'msg' => $e->getMessage(), 'data' => '', 'tipo' => 'alert-danger');
    
        echo json_encode($response);
    }


    } else {
        $response = array('status' => false, 'auth' => false, 'msg' => 'No Autorizado', 'data' => '');
    
        echo json_encode($response);
        return;
    }

}else {
    $response = array('status' => false,'auth' => false,'msg' => 'SOLO SE PUEDE POST.','data'=> '' ,'tipo'=>'alert-danger');

    echo json_encode($response);
}

 ?>