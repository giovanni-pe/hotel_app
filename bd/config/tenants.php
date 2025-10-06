<?php
// auth.php
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Authorization, x-tenant, authen');
header('Content-Type: application/json');
header('Access-Control-Max-Age: 86400'); // Cachear la respuesta OPTIONS por 24 horas

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

// Registrar una función de apagado para manejar errores fatales
register_shutdown_function(function () {
    $last_error = error_get_last();
    if ($last_error && in_array($last_error['type'], [E_ERROR, E_PARSE, E_COMPILE_ERROR, E_CORE_ERROR])) {
        http_response_code(500);
        echo json_encode(['status' => false, 'msg' => 'Error interno del servidor']);
        exit;
    }
});

// Configurar un manejador de excepciones
set_exception_handler(function ($exception) {
    http_response_code(500);
    echo json_encode(['status' => false, 'msg' => $exception->getMessage()]);
    exit;
});

$authen = isset($_SERVER['HTTP_X_AUTHEN']) ? $_SERVER['HTTP_X_AUTHEN'] : null;
try {
    $authen_permits = ['SUGAMA' => 'sugama-hotel'];
    $database = isset($authen_permits[$authen]) ? $authen_permits[$authen] : null;
    if (!$database) throw new Exception("Origen no permitido: $authen", 403);
} catch (Exception $e) {
    http_response_code($e->getCode() ?: 500);
    echo json_encode(['status' => false, 'auth' => false, 'msg' => $e->getMessage()], JSON_UNESCAPED_UNICODE);
    exit(); 
}



?>
