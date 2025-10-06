<?php 
session_start();
if ($_SERVER['REQUEST_METHOD'] == 'GET') {
 if (isset($_SESSION['username'])) {
     setcookie("activo", 1, time() + 3600);

  try {

           $date_init = isset($_GET['date_init']) ? $_GET['date_init'] : null;
           $date_end = isset($_GET['date_end']) ? $_GET['date_end'] : null;
           $search = isset($_GET['search']) ? $_GET['search'] : null;
            $status = isset($_GET['status']) ? $_GET['status'] : null;
           $id = isset($_GET['id']) ? $_GET['id'] : "";
          require_once __DIR__.'../../../models/model_receptions.php';
           $recepcion = new Recepcion();
           $response =$recepcion->getRecepionsPendings($status);
           echo json_encode($response);
      
    } catch (Exception $e) {
            $response = array('status' => false, 'auth' => false, 'msg' => 'Error: ' . $e->getMessage(), 'data' => '');
            echo json_encode($response);
        }

    } else {
        $response = array('status' => false, 'auth' => false, 'msg' => 'No Autorizado', 'data' => '');
        echo json_encode($response);
        return;
    }

}else {
    $response = array('status' => false,'auth' => false,'msg' => 'SOLO SE PUEDE GET.','data'=> '' ,'tipo'=>'alert-danger');
    echo json_encode($response);
}

 ?>