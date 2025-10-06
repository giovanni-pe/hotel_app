<?php

use Dotenv\Dotenv;
use Infrastructure\Api\Repository\ApiSaleRepository;
use Infrastructure\Api\Repository\DbSaleRepository;
use Service\Accountant\ReportParams;
use Service\Accountant\ReportService;
use Spipu\Html2Pdf\Tag\Html\Em;

require_once __DIR__ . '/../../vendor/autoload.php';
$dotenv = Dotenv::createImmutable(__DIR__ . '/../../');
try {
    $reporte = ReportParams::fromArray($_GET);
    $accountingService = new ReportService(
        new DbSaleRepository(),
        new ApiSaleRepository($_ENV['API_RESTAURANT_URL'])
    );

    $nameTitle = empty($reporte->getReportType()) ?
     "HOTEL SUGAMA & ROOFTOP SKY VIEW":($reporte->getReportType() =="internal" ? 'HOTEL SUGAMA':'ROOFTOP SKY VIEW');
    $period = " DEL ".$reporte->getStartDate()." AL ".$reporte->getEndDate(); 

    $response = $accountingService->generateCombinedReport($reporte);
    $ventas_response =   $response['combined_sales'] ?? [];

    $jsonString = json_encode($ventas_response);
    $empresa = [] ?? null;
    $ventas = json_decode($jsonString, true);

    ob_start();
    if (!file_exists('realtiTemplates.php')) die("Error: Archivo template.php no encontrado");
    include 'realtiTemplates.php';
    $html = ob_get_clean();

    header('Content-Type: application/vnd.ms-excel');
    header('Content-Disposition: attachment; filename="reporte_ventas.xls"');
    echo $html;
    exit;
} catch (Exception $e) {
    $response = ['success' => false];
}
