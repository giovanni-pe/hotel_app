<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] == 'GET') {
    if (isset($_SESSION['username'])) {
        try {
            require_once __DIR__ . '../../../models/model_provider.php';

            $provider = new Provider();
            $response = $provider->getAllProviders();

            header('Content-Type: application/json');
            echo json_encode($response);

        } catch (Exception $e) {
            http_response_code(500);
            echo json_encode(['status' => false, 'message' => 'Error del servidor: ' . $e->getMessage()]);
        }
    } else {
        http_response_code(403);
        echo json_encode(['status' => false, 'message' => 'No autorizado. Por favor inicie sesión.']);
    }
} else {
    http_response_code(405);
    echo json_encode(['status' => false, 'message' => 'Método no permitido. Use una solicitud GET.']);
}
