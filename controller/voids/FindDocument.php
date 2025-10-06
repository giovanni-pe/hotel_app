<?php
header('Content-Type: application/json; charset=utf-8');


require_once __DIR__ . '/../../vendor/autoload.php';

use Domain\Entity\Sale;
use Infrastructure\Repository\SaleRepository;
session_start();

if (!isset($_SESSION['username'])) {
    echo json_encode(['status' => false, "auth" => false, 'msg' => 'unauthorized']);
    exit;
}
try {
    $id = isset($_GET['id']) ? trim($_GET['id']) : null;
    $serie = isset($_GET['serie']) ? strtoupper(trim($_GET['serie'])) : null;
    $correlative = isset($_GET['correlative']) ? trim($_GET['correlative']) : null;

    if (!$id && (!$serie || !$correlative)) {
        throw new Exception('Parámetros insuficientes.');
    }
    $saleRepo = new SaleRepository();
    $sale = $saleRepo->findBySeriesAndCorrelative($serie, $correlative);
    if(!$sale instanceof Sale) throw new Exception('No se encontró la venta con los parámetros proporcionados.');
    if($sale->get_voucher_status()==="ANULADO") throw new Exception('El documento ya fue anulado');
    if ($sale->get_isSubmit() != 1) throw new Exception('El documento debe estar enviado a SUNAT para generar nota de crédito');
        
    $doc = [
        'id' =>$sale->get_id(),
        'series' => $sale->get_series(),
        'correlative' => $sale->get_correlative(),
        'series_correlative' => $sale->get_series_correlative(),
        'emission_date' => $sale->get_emission_date(),
        'client' => $sale->get_denomination(),
        'denomination' => null,
        'document_number' => $sale->get_document_number(),
        'amount' => $sale->get_amount(),
        'isSubmit' => $sale->get_isSubmit(), 
    ];

    echo json_encode(['status' => true, 'data' => $doc]);
} catch (Throwable $e) {
    echo json_encode(['status' => false, 'msg' => $e->getMessage()]);
}
