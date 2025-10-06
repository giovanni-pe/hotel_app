<?php
session_start();
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    try {
        if (isset($_SESSION['username'])) {
            setcookie("activo", 1, time() + 3600);
            $id_room = htmlspecialchars($_POST['id_room'], ENT_QUOTES, 'UTF-8');
            $status = isset($_POST['status']) ? htmlspecialchars($_POST['status'], ENT_QUOTES, 'UTF-8') : 2;
            $id_reception = htmlspecialchars($_POST['id_reception'], ENT_QUOTES, 'UTF-8');

            require_once __DIR__.'../../../models/model_sales.php';
            $sales = new Sales();
            $response = $sales->getClientProductRoom($id_room, $id_reception, $status);
            echo json_encode($response);
        } else {
            $response = array('status' => false, 'auth' => false, 'msg' => 'No Autorizado', 'data' => '');
            http_response_code(403);
            echo json_encode($response);
            return;
        }
    } catch (Exception $e) {
        $response = array('status' => false, 'auth' => false, 'msg' => 'Error en el servidor: ' . $e->getMessage(), 'data' => '');
        http_response_code(500);
        echo json_encode($response);
    }
} else {
    $response = array('status' => false, 'auth' => false, 'msg' => 'SOLO SE PUEDE POST.', 'data' => '', 'tipo' => 'alert-danger');
    http_response_code(405);
    echo json_encode($response);
}
?>
