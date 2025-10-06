<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] == 'GET') {
    if (isset($_SESSION['username'])) {
        require_once '../../models/model_pay_mode.php';
        $payMode = new PayMode();
        $response = $payMode->getAllPaymentModes();

        header('Content-Type: application/json');
        echo json_encode($response);
    } else {
        http_response_code(403);
        echo json_encode(['status' => false, 'message' => 'No autorizado.']);
    }
} else {
    http_response_code(405);
    echo json_encode(['status' => false, 'message' => 'Método no permitido.']);
}
