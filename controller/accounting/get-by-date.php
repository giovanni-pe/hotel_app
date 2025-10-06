<?php
header("Content-Type: application/json");
use Dotenv\Dotenv;
use Infrastructure\Api\Repository\ApiSaleRepository;
use Infrastructure\Api\Repository\DbSaleRepository;
use Service\Accountant\ReportParams;
use Service\Accountant\ReportService;

require_once __DIR__ . '/../../vendor/autoload.php';
$dotenv = Dotenv::createImmutable(__DIR__ . '/../../');
require_once __DIR__ . '/Reporte.php';
require_once __DIR__ . '/../../services/accounting/AccountingService.php';
try {
    $reporte = ReportParams::fromArray($_GET);
    $accountingService = new ReportService(
        new DbSaleRepository(),
        new ApiSaleRepository($_ENV['API_RESTAURANT_URL'])
    );

    $response = $accountingService->generateCombinedReport($reporte);
    $ventas_response =   $response['combined_sales'] ?? [];

    $jsonString = json_encode($ventas_response);
    $empresa = [] ?? null;
    $ventas = json_decode($jsonString, true);

  
    echo json_encode(['data'=> $ventas ,'status'=>true]);
    
    }catch (Exception $e) {
    $response = [  'success' => false ,'msg'  =>''];
}