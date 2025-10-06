<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_SESSION['username'])) {
        require_once '../../models/model_pay_mode.php';
        $data = $_POST;

        if (empty($data['id']) || empty($data['descripcion'])) {
            http_response_code(400);
            echo json_encode(['status' => false, 'message' => 'ID y descripción son requeridos.']);
            exit;
        }

        $payMode = new PayMode();
        $response = $payMode->updatePaymentMode($data['id'], $data['descripcion']);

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
