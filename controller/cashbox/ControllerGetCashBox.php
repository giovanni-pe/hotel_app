<?php 
session_start();
if ($_SERVER['REQUEST_METHOD'] == 'GET') {
 if (isset($_SESSION['username'])) {
     setcookie("activo", 1, time() + 3600);
     
     try {

        if (!isset($_SESSION['username'])) {
            throw new Exception('No Autorizado', 403);
        }

        $id_user = $_SESSION["iduser"];
        if(empty($id_user)){ throw new Exception('Usuario no autorizado');}

        require_once __DIR__.'../../../models/model_cash.php';
        $cashbox = new Cash();
        $consulta =$cashbox->get_cash($id_user ,$date_init=null, $date_end=null ,$search=null);
        
            error_log(print_r($consulta, true)); // Check the PHP error log for this output
            header('Content-Type: application/json');

        if($consulta){
        echo json_encode($consulta);
          }else{
        echo '{
            "sEcho": 1,
            "iTotalRecords": "0",
            "iTotalDisplayRecords": "0",
            "aaData": []
           }';
         }
         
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