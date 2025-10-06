<?php

require_once __DIR__.'/../../models/model_company.php';
$company = new Company();
try {
    $tenant = !empty($_GET['id']) ? $_GET['id'] : 1;

    if (!empty($tenant)) {
        $response = $company->getCompanyById2($tenant);
        http_response_code(200); 
        echo json_encode($response);
    } else {
        $response = array('status' => false, 'auth' => false, 'msg' => 'No Autorizado', 'data' => '');
        http_response_code(401); 
        echo json_encode($response);
    }
} catch (Exception $e) {
    http_response_code(500); 
    echo json_encode(['status' => false, 'msg' => $e->getMessage()]);
}
?>

