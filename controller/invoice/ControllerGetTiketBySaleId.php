<?php

require_once __DIR__ . '/../../vendor/autoload.php';

use Infrastructure\Repository\SaleRepository;
use Infrastructure\Repository\SaleDetailsRepository;
use Infrastructure\Repository\CompanyRepository;
use Service\Company\CompanyService;
use Service\Sale\SaleService;
use App\Sunat\InvoiceProcessor;
use UseCase\Invoice\GenerateInvoiceTicketUseCase;

session_start();

(new class {
    public function __invoke(): void
    {
        if (!isset($_SESSION['username'])) {
            echo json_encode(['msg' => 'User not logged in']);
            return;
        }
        setcookie("activo", 1, time() + 3600);

        $id = isset($_GET['id']) ? (int)$_GET['id'] : null;
        $isStoredPdf = isset($_GET['is_stored']) ? (int)$_GET['is_stored'] : null;

        if (!$id) {
            http_response_code(400);
            header('Content-Type: application/json');
            echo json_encode(['status' => false, 'msg' => 'Falta parámetro ID']);
            return;
        }

        try {
            // Instanciar dependencias
            $saleService = new SaleService(new SaleRepository(), new SaleDetailsRepository());
            $companyService = new CompanyService(new CompanyRepository());
            $invoiceProcessor = new InvoiceProcessor($saleService, $companyService);
            $useCase = new GenerateInvoiceTicketUseCase($saleService, $companyService, $invoiceProcessor);

            // Ejecutar caso de uso
            $pdfContent = $useCase->execute($id, $isStoredPdf);

            // Enviar el PDF directamente
            header("Content-Type: application/pdf");
            header("Content-Disposition: inline; filename=ticket_$id.pdf");
            echo $pdfContent;
        } catch (Exception $e) {
            http_response_code(500);
            header('Content-Type: application/json');
            echo json_encode([
                'status' => false,
                'msg' => 'Error generando boleto: ' . $e->getMessage()
            ]);
        }
    }
})();
