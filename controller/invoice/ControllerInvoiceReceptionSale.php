<?php

use App\Sunat\InvoiceProcessor;
use Domain\Constant\SaleConstants;
use Domain\Entity\Sale;
use Domain\Enum\Currency;
use Domain\Enum\PayStatus;
use Infrastructure\DataProvider\DataProvider;
use Infrastructure\Repository\SaleDetailsRepository;
use Service\Company\CompanyService;
use Service\Sale\SaleService;

ob_start();
session_start(); // Inicia la sesión
header('Content-Type: application/json');
date_default_timezone_set('America/Lima');
require_once __DIR__ . "/../../vendor/autoload.php";
require_once __DIR__ . '/../../models/model_client.php';
require_once __DIR__ . '/../../models/model_company.php';
require_once __DIR__ . '/../../models/model_sales.php';

use Infrastructure\Repository\SaleRepository;
use Infrastructure\Repository\CompanyRepository;
use Service\Series\SeriesService;
use UseCase\Invoice\GenerateInvoiceTicketUseCase;
use Service\Cash\CashService;


if (isset($_GET['id_reception']) && isset($_GET['room_id']) && isset($_GET['serie']) && isset($_GET['numero'])) {
    try {
        if (!isset($_SESSION['username'])) {
            throw new Exception('User not logged in');
        }
        setcookie("activo", 1, time() + 3600);
        $idUser = $_SESSION["iduser"] ?? null;
        $cashboxId = $_SESSION['CASHBOX_ID'];
        if (is_null($idUser)) {
            throw new \Exception('Usuario no identificado en la sesión.');
        }

        $cashService = new CashService();
        if (!$cashService->isCashboxOpen($idUser)) throw new \Exception('Caja no esta abierta');
        $id_reception = filter_var($_GET['id_reception'], FILTER_VALIDATE_INT);
        $id_client = filter_var($_GET['id_client'], FILTER_VALIDATE_INT);
        $room_id = filter_var($_GET['room_id'], FILTER_VALIDATE_INT);
        $invoice_document_type = filter_var($_GET['document_type_id'], FILTER_VALIDATE_INT);
        $serie_up = $_GET['serie'];
        $correlative = (int)$_GET['numero'];
        $isStoredPdf = true;
        $new_document_number = $_GET['new_document_number'];
        $new_client_denomination = $_GET['new_client_denomination'];
        $new_client_phone_number = $_GET['new_client_phone_number'];
        $new_client_address = $_GET['new_client_address'];
        $new_client_document_type = $_GET['new_client_document_type'];
        $invoice_data_changed = $_GET['invoice_data_changed'] ?? false;
        $invoice_data_changed = ($invoice_data_changed === 'true' || $invoice_data_changed === true) ? true : false;

        if ($id_reception === false || $id_client === false || $room_id === false || $invoice_document_type === false || $correlative === false) {
            throw new Exception('Invalid parameter type');
        }

        $sale_repository = new SaleRepository();
        $sale_db = $sale_repository->findSaleByClientRoomReception($id_client, $room_id, $id_reception);
        $sale_id = $sale_db->get_id();
        if ($sale_db->get_correlative() !== null && $sale_db->get_correlative() != 0) {
            throw new Exception('La venta ya fue procesada');
        }
        $saleDetailsRepository = new SaleDetailsRepository();
        $pendingDetails = $saleDetailsRepository->findPayPendingBySaleId($sale_id)['data'];
        $saleDetailsRepository = new SaleDetailsRepository();
        if (!$saleDetailsRepository->hasDetails($sale_id)) {
            echo json_encode([
                'status' => false,  
                'msg'    => "La reserva no tiene detalles, puede salir",
                'data'   => []
            ]);
            return;
        }
        $id_company = 1;
        $company_model = new Company();
        $company_result = $company_model->getCompanyById($id_company);
        if (!$company_result['status']) {
            throw new Exception($company_result['msg']);
        }
        $company = $company_result['data'];

        $client_model = new Client();
        $response = $client_model->showClient($id_client);
        if (!$response['status']) {
            throw new Exception($response['msg']);
        }

        $client = $response['data'];

        $series_service = new SeriesService();
        $series_service->updateCorrelative($invoice_document_type, $correlative);

        $denomination = $client['name'] . ' ' . $client['last_name'];
        $sale_db->set_id_typeReceipt($invoice_document_type);
        $sale_db->set_correlative($correlative);
        $sale_db->set_series($serie_up);

        $formatted_correlative = sprintf("%08d", (int)$correlative);
        $sale_db->set_series_correlative($serie_up . ' - ' . $formatted_correlative);

        if ($invoice_data_changed) {
            $sale_db->set_client_document_type_code($new_client_document_type);
            $documentNumber = ($new_document_number === '0')
                ? '00000000'
                : ($new_document_number ?? $client['dni']);
            $sale_db->set_document_number($documentNumber);
            $sale_db->set_denomination($new_client_denomination);
            $sale_db->set_client_phone_number($new_client_phone_number);
            $sale_db->set_client_address($new_client_address ? $new_client_address : 'not provided');
        } else {
            $sale_db->set_document_number($client['dni']);
            $sale_db->set_denomination($client['name'] . ' ' . $client['last_name']);
        }
        $sale_db->set_created_at((new DateTime('now'))->format('Y-m-d H:i:s'));
        $sale_db->set_emission_date((new DateTime('now'))->format('Y-m-d H:i:s'));
        $sale_db->set_expiration_date((new DateTime('now'))->add(new DateInterval('P2D'))->format('Y-m-d H:i:s'));



        $saveResponse = $sale_repository->save($sale_db);
        if (!$saveResponse['status'])
            throw new Exception($saveResponse['msg']);
        $newSale = new Sale();
        $newSale->set_id_operation_type(SaleConstants::TYPE_OPERATION_VENTA_INTERNA);
        $newSale->set_id_currency(Currency::PEN->value);
        $newSale->set_id_client($sale_db->get_id_client());
        $newSale->set_denomination($sale_db->get_denomination());
        $newSale->set_document_number($sale_db->get_document_number());
        $newSale->set_id_room($sale_db->get_id_room());
        $newSale->set_id_reception($sale_db->get_id_reception());
        $newSale->set_id_user($idUser);
        $newSale->set_series_correlative('NOT_EMIT');
        $newSale->set_id_payment_method(6);
        $now = new DateTime();
        $newSale->set_emission_date($now->format('Y-m-d H:i:s'));
        $newSale->set_expiration_date($now->add(new DateInterval('P2D'))->format('Y-m-d H:i:s'));
        $newSale->set_series('not_invoice');
        $newSale->set_correlative('0');
        $newSale->set_isPaid(0);
        $newSale->validate();
        $sale_repository->save($newSale);

        $saveResponse = $sale_repository->save($sale_db);
        if (!$saveResponse['status'])
            throw new Exception($saveResponse['msg']);
        $saveResponse = $sale_repository->save($newSale);

        if (!$saveResponse['status'])
            throw new Exception($saveResponse['msg']);
        $move = $saleDetailsRepository->movePendingToSale($sale_id,$saveResponse['data']);
        if (!$move['status']) {
            throw new Exception($move['msg']);
        }
        $saleService = new SaleService($sale_repository, new SaleDetailsRepository());
        $companyService = new CompanyService(new CompanyRepository());
        $invoiceProcessor = new InvoiceProcessor($saleService, $companyService);
        $useCase = new GenerateInvoiceTicketUseCase($saleService, $companyService, $invoiceProcessor);
        $pdfContent = $useCase->execute($sale_id, $isStoredPdf);
        header("Content-Type: application/pdf");
        header("Content-Disposition: inline; filename=ticket_$id.pdf");
        echo $pdfContent;
    } catch (Exception $e) {
        echo json_encode(['status' => false, 'msg' => $e->getMessage()]);
    }
} else {
    echo json_encode(['status' => false, 'error' => 'Missing parameters']);
}
