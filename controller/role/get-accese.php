<?php 
header('Content-Type: application/json');
session_start();
if ($_SERVER['REQUEST_METHOD'] == 'GET') {
 if (isset($_SESSION['username'])) {
     setcookie("activo", 1, time() + 3600);

       $idrole = $_SESSION["role_id"];
        require_once __DIR__.'../../../models/models_role.php';
        $role = new Role();
        $consulta =$role->get_user_access_by_role($idrole);
        echo json_encode($consulta);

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