<?php 
session_start();

if ($_SERVER['REQUEST_METHOD'] == 'GET') {
    if (isset($_SESSION['username'])) {
        setcookie("activo", 1, time() + 3600);

        require_once __DIR__.'../../../models/model_room.php';
        $room = new Room();
        $search = isset($_GET['search']) ? $_GET['search'] : null;
        $response = $room->servicesSearchByAll($search);
        echo json_encode($response);
    } else {
        http_response_code(401); // Código de estado HTTP 401 para no autorizado
        $response = array('status' => false, 'auth' => false, 'msg' => 'No Autorizado', 'data' => '');
        echo json_encode($response);
        return;
    }
} else {
    http_response_code(400); // Código de estado HTTP 400 para métodos no permitidos
    $response = array('status' => false, 'auth' => false, 'msg' => 'SOLO SE PUEDE POST.', 'data' => '', 'tipo' => 'alert-danger');
    echo json_encode($response);
}
?>
