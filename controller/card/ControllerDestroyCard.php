<?php
session_start();
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_SESSION['username'])) {
        unset($_SESSION['cart']);
        echo json_encode(['status' => true, 'msg' => 'Carrito eliminado correctamente']);
    } else {
        http_response_code(403);
        echo json_encode(['status' => false, 'msg' => 'No autorizado']);
    }
} else {
    http_response_code(405);
    echo json_encode(['status' => false, 'msg' => 'Método no permitido']);
}
