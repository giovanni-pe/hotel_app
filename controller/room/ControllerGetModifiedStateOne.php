<?php 
session_start();
if ($_SERVER['REQUEST_METHOD'] == 'GET') {
 if (isset($_SESSION['username'])) {
     setcookie("activo", 1, time() + 3600);

    $search = (!empty($_GET['search'])) ? $_GET['search'] : '';
    $page = !empty($_GET['page']) ? (int)$_GET['page'] : 1;
   $xpage = !empty($_GET['xpage']) ? (int)$_GET['xpage'] : 10;

    $levelId = (!empty($_GET['levelId'])) ? $_GET['levelId'] : null;
    
    $start = (!empty($_GET['search'])) ? 0 : (($page - 1) * $xpage);

     
         require_once __DIR__.'../../../models/model_room.php';
         $room = new Room();
        $consulta =$room->getRoomModifiedSStausInOne($search,$start, $xpage,$levelId);
        $consulta['total'] =$room->getTotalRoomCount($search,$levelId);
        echo json_encode($consulta);
          
    } else {
        $response = array('status' => false, 'auth' => false, 'msg' => 'No Autorizado', 'data' => '');
        http_response_code(403);
        echo json_encode($response);
        return;
    }

}else {
    $response = array('status' => false,'auth' => false,'msg' => 'SOLO SE PUEDE GET.','data'=> '' ,'tipo'=>'alert-danger');
    http_response_code(405);
    echo json_encode($response);
}

 ?>