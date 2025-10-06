<?php
require_once __DIR__.'../../../models/model_company.php';

$company = new Company();
try {
    $company_id = !empty($_GET['id']) ? $_GET['id'] : 1;
        $response = $company->getClientByTenant($company_id);
        http_response_code(200); 
        echo json_encode($response);
    
} catch (Exception $e) {
    http_response_code(500); 
    echo json_encode(['status' => false, 'msg' => $e->getMessage()]);
}
?>
