<?php 
session_start();
if ($_SERVER['REQUEST_METHOD'] == 'GET') {
   if (isset($_SESSION['username'])) {
       setcookie("activo", 1, time() + 3600);
       
       require_once __DIR__.'../../../models/model_receptions.php';
       
       // Cambié $_POST a $_GET ya que estás enviando la información en la URL
       $id = htmlspecialchars($_GET['id_room'], ENT_QUOTES, 'UTF-8');
       $recepcion = new Recepcion();
       $response = $recepcion->getDateReserbertRoomDyId($id);

       echo json_encode($response);
   } else {
    $response = array('status' => false, 'auth' => false, 'msg' => 'No Autorizado', 'data' => '');
    http_response_code(403);
    echo json_encode($response);
    return;
}

} else {
    $response = array('status' => false, 'auth' => false, 'msg' => 'SOLO SE PUEDE POST.', 'data' => '', 'tipo' => 'alert-danger');
    http_response_code(405);
    echo json_encode($response);
}


?>