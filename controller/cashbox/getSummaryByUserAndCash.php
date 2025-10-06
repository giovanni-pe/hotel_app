<?php 
session_start();
if ($_SERVER['REQUEST_METHOD'] == 'GET') {
    if (isset($_SESSION['username'])) {
        setcookie("activo", 1, time() + 3600);

        $cash_user  = $_SESSION["iduser"];
        $cashboxId = $_SESSION['CASHBOX_ID'];
        $cash_id = htmlspecialchars($_GET['cash_id'], ENT_QUOTES, 'UTF-8');

        require_once __DIR__ . '../../base/Controller_data.php';

        if (!is_numeric($cash_user) || !is_numeric($cash_id)) {
            $response = array('status' => false, 'auth' => true, 'msg' => 'Parámetros inválidos', 'data' => []);
            echo json_encode($response);
            return;
        }

        require_once __DIR__.'../../../models/model_cash.php';
        $cash = new Cash();
        $response = $cash->getSummaryByUserAndCash((int)$cash_user, (int)$cash_id, $cashboxId);
        header('Content-Type: application/json');
        echo json_encode($response);
    } else {
        $response = array('status' => false, 'auth' => false, 'msg' => 'No Autorizado', 'data' => '');
        http_response_code(403);
        echo json_encode($response);
        return;
    }
} else {
    $response = array('status' => false, 'auth' => false, 'msg' => 'SOLO SE ACEPTAN PETICIONES POST', 'data' => '', 'tipo' => 'alert-danger');
    http_response_code(405);
    echo json_encode($response);
}
?>
