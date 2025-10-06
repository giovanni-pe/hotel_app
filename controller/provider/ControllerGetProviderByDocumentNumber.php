<?php
session_start();
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_SESSION['username'])) {
        setcookie("activo", 1, time() + 3600);
        try {
            $number = isset($_POST['number']) ? (int)$_POST['number'] : null;
            $code   = isset($_POST['code']) ? (int)$_POST['code'] : null;

            require_once __DIR__ . '../../../models/model_provider.php';
            require_once __DIR__ . "/../../services/api/apis_net.php";

            $apisNet =  new ApisNet($number,$code);
            $product = new Provider();

            $response = $apisNet->getApisData();

            echo json_encode($response);
            // if ($response) {
            //     echo json_encode($response);
            // } else {
            //     echo
            //     '{
            //         "sEcho": 1,
            //         "iTotalRecords": "0",
            //         "iTotalDisplayRecords": "0",
            //         "aaData": []
            //     }';
            // }
        } catch (Exception $e) {
            // Manejar la excepción
            $response = array('status' => false, 'auth' => false, 'msg' => 'Excepción: ' . $e->getMessage(), 'data' => '');
            echo json_encode($response);
        }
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
