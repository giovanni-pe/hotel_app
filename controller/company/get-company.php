<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *'); 
header('Access-Control-Allow-Methods: GET');
header('Access-Control-Allow-Headers: Content-Type, Authorization, server-header');
require '../../models/model_company.php';

$company = new Company();
$authKey = "lince!#"; // Define aquí la clave que quieres usar para autenticar

// Verificar si la cabecera contiene la clave correcta
if (isset($_SERVER['HTTP_SERVER_HEADER']) && $_SERVER['HTTP_SERVER_HEADER'] === $authKey) {
    try {
        $response = $company->getAllCompaniesWithBranches();
        http_response_code(200);
        echo json_encode($response);
    } catch (Exception $e) {
        http_response_code(500);
        echo json_encode(array('status' => false, 'auth' => true, 'msg' => 'Error del servidor: ' . $e->getMessage(), 'data' => ''));
    }
} else {
    http_response_code(401);
    echo json_encode(array('status' => false, 'auth' => false, 'msg' => 'Clave de autenticación incorrecta', 'data' => ''));
}
?>
