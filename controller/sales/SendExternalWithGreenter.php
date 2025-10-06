<?php

use App\Sunat\InvoiceProcessor;
use App\Sunat\SunatResponseDto;
use Infrastructure\Repository\CompanyRepository;
use Infrastructure\Repository\SaleDetailsRepository;
use Infrastructure\Repository\SaleRepository;
use Service\Company\CompanyService;
use Service\Sale\SaleService;

header("Content-Type: application/json");
require_once __DIR__ . '/../../vendor/autoload.php';
$see = require_once __DIR__ . '/../../greenterconfig/config.php';
require_once __DIR__ . '/../base/ControllerManagementFiles.php';
session_start();
if (isset($_SESSION['username'])) {
    setcookie("activo", 1, time() + 3600);
} else {
    http_response_code(401);
    echo json_encode(['status' => false, 'msg' => 'Acceso no autorizado, sesión requerida.']);
    exit;
}

register_shutdown_function(function () {
    $last_error = error_get_last();
    if ($last_error && in_array($last_error['type'], [E_ERROR, E_PARSE, E_COMPILE_ERROR, E_CORE_ERROR])) {
        http_response_code(500);
        echo json_encode(['status' => false, 'msg' => 'Error interno del servidor']);
    }
});

set_exception_handler(function ($exception) {
    http_response_code(500);
    echo json_encode(['status' => false, 'msg' => $exception->getMessage()]);
});

$id = $_GET['id'] ?? null;

if (!$id) {
    echo json_encode(['status' => false, 'msg' => 'Parámetros insuficientes ("id ").']);
    exit;
}

try {
    $saleService = new SaleService(new SaleRepository(), new SaleDetailsRepository());
    $companyService = new CompanyService(new CompanyRepository());
    $invoiceProcessor = new InvoiceProcessor($saleService, $companyService);

    $invoiceData = $invoiceProcessor->getInvoiceData($id);

    if (!$invoiceData['status']) throw new Exception($invoiceData['msg'] ?? 'No se pudo obtener datos de la venta.');

    if ($invoiceData['voucher_status'] == 'ACEPTADO') throw new Exception($invoiceData['msg'] ?? 'El Documento ya fue aceptado.');

    $invoice = $invoiceData['invoice'];

    if (!in_array($invoice->getTipoDoc(), ["01", "03"])) throw new Exception('Tipo de comprobante no soportado: ' . $invoice->getTipoDoc());

    $company = $invoice->getCompany();
    $nameInvoice = sprintf('%s-%s-%s-%s', $company->getRuc(), $invoice->getTipoDoc(), $invoice->getSerie(), $invoice->getCorrelativo());
    // Crear directorios
    $paths = [];
    foreach (['unsigned_xml', 'cdr', 'zips', 'pdfs'] as $dir) {
        $result = createOrGetCompanyDirectory("{$dir}/", '../../storage/');
        if (!$result['status']) throw new Exception($result['error']);
        $paths[$dir] = $result['path'];
    }

    // Enviar factura a SUNAT
    $resultSunat = $see->send($invoice);

    if (!$resultSunat->isSuccess()) {
        $error = $resultSunat->getError();
        throw new Exception("SUNAT Error ({$error->getCode()}): {$error->getMessage()}");
    }

    // Guardar XML firmado y CDR
    $signedXml = $see->getFactory()->getLastXml();
    file_put_contents("{$paths['unsigned_xml']}/{$nameInvoice}.xml", $signedXml);

    $cdrZip = $resultSunat->getCdrZip();
    $cdrFilename = "R-{$nameInvoice}.zip";
    file_put_contents("{$paths['cdr']}/{$cdrFilename}", $cdrZip);

    // Obtener respuesta SUNAT
    $cdr = $resultSunat->getCdrResponse();
    $code = (int)$cdr->getCode();
    $statusSunat = $code === 0 ? '1' : (($code >= 2000 && $code <= 3999) ? '2' : '0');
    $voucherStatus = $statusSunat === '1' ? 'ACEPTADO' : 'RECHAZADO';

    $xmlHash = hash('sha256', $signedXml);        // o: hash_file('sha256', $xmlPath)
    $cdrHash = hash('sha256', $cdrZip);           // o: hash_file('sha256', $cdrPath)
    // Preparar respuesta DTO
    $sunatResponseDto = new SunatResponseDto(
        $id,
        $statusSunat,
        200,
        $cdr->getDescription(),
        "{$nameInvoice}.xml",
        $xmlHash,
        $cdrHash,
        $cdrFilename,
        $voucherStatus,
        1
    );

    // Actualizar BD con respuesta SUNAT
    $invoiceProcessor->updateSalesWhitResponseSunat($sunatResponseDto);

    echo json_encode([
        'status' => true,
        'msg'    => $voucherStatus,
        'description' => $cdr->getDescription(),
    ]);
} catch (Exception $e) {
    http_response_code($e->getCode() ?: 500);
    echo json_encode([
        'status' => false,
        'msg'    => 'Error: ' . $e->getMessage()
    ]);
    exit;
}
