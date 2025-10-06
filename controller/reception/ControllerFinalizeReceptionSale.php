<?php

use App\Sunat\InvoiceProcessor;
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
use Infrastructure\Repository\PaymentDetailRepository;
use Infrastructure\Repository\PaymentRepository;
use Service\Series\SeriesService;
use UseCase\Invoice\GenerateInvoiceTicketUseCase;
use Service\Cash\CashService;
use Service\Payment\PaymentDetailDto;
use Service\Payment\PaymentDetailService;
use Service\Payment\PaymentDto;
use Service\Payment\PaymentManager;
use Service\Payment\PaymentService;

if (isset($_GET['id']) && isset($_GET['room_id']) && isset($_GET['serie']) && isset($_GET['numero'])) {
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
        // Validar que los parámetros sean enteros
        $id_reception = filter_var($_GET['id'], FILTER_VALIDATE_INT);
        $id_client = filter_var($_GET['id_client'], FILTER_VALIDATE_INT);
        $room_id = filter_var($_GET['room_id'], FILTER_VALIDATE_INT);
        $invoice_document_type = filter_var($_GET['document_type_id'], FILTER_VALIDATE_INT);
        $serie_up = $_GET['serie'];
        $correlative = (int)$_GET['numero'];
        $paymentAmount = $_GET['payment_amount'];
        $payModeId = $_GET['pay_mode_id'];
        $isStoredPdf = true;
        $new_document_number = $_GET['new_document_number'];
        $new_client_denomination = $_GET['new_client_denomination'];
        $new_client_phone_number = $_GET['new_client_phone_number'];
        $new_client_address = $_GET['new_client_address'];
        $new_client_document_type = $_GET['new_client_document_type'];
        $invoice_data_changed = $_GET['invoice_data_changed'] ?? false;
        $invoice_data_changed = ($invoice_data_changed === 'true' || $invoice_data_changed === true) ? true : false;
        $payments = isset($_GET['payments']) ? json_decode($_GET['payments'], true) : [];
        $payModeId = count($payments) === 1 ? intval($payments[0]['id']) : 6;
        if ($id_reception === false || $id_client === false || $room_id === false || $invoice_document_type === false || $correlative === false) {
            throw new Exception('Invalid parameter type');
        }
        if (!empty($payments)) {
            $payModeIds = array_column($payments, 'id');
            if (count($payModeIds) !== count(array_unique($payModeIds))) {
                throw new Exception("No puede haber dos pagos con el mismo método de pago en una sola transacción.");
            }
            foreach ($payments as $payment) {
                $amount = floatval($payment['amount'] ?? 0);
                if ($amount <= 0) {
                    throw new Exception("Todos los pagos deben tener un monto mayor a cero. Se encontró un pago con monto: $amount");
                }
            }
        }
        $sale_repository = new SaleRepository();
        $sale_db = $sale_repository->findSaleByClientRoomReception($id_client, $room_id, $id_reception);
        $sale_id = $sale_db->get_id();
        if ($sale_db->get_correlative() !== null && $sale_db->get_correlative() != 0) {
            throw new Exception('La venta ya fue procesada');
        }


        $saleDetailsRepository = new SaleDetailsRepository();
        if (!$saleDetailsRepository->hasDetails($sale_id)) {
            echo json_encode([
                'status' => true,  
                'msg'    => "La reserva no tiene detalles, puede salir",
                'data'   => []
            ]);
            return;
        }

        $pendingDetails = $saleDetailsRepository->findPayPendingBySaleId($sale_id)['data'];
        $totalPendingAmount = [
            'ROOM' => 0,
            'SALE' => 0,
        ];

        if (!empty($pendingDetails)) {
            $totalPendingAmount = array_reduce($pendingDetails, function ($totals, $pendingDetail) {
                $type = $pendingDetail->get_item_type();
                $amount = $pendingDetail->get_mto_precio_unitario() * $pendingDetail->get_quantity();
                if ($type === 'ROOM') {
                    $totals['ROOM'] += $amount;
                } else {
                    $totals['SALE'] += $amount;
                }
                return $totals;
            }, $totalPendingAmount);

            $grandTotal = $totalPendingAmount['ROOM'] + $totalPendingAmount['SALE'];
            $allowedAmountDifference = 0.01;
            $totalPaymentReceived = 0;
            if (!empty($payments)) {
                $totalPaymentReceived = array_sum(array_column($payments, 'amount'));
            } else {
                $totalPaymentReceived = floatval($paymentAmount);
            }

            if ($totalPaymentReceived + $allowedAmountDifference < $grandTotal) {
                throw new Exception("El monto enviado ($totalPaymentReceived) no cubre el total de pagos pendientes ($grandTotal).");
            }
            $changeAmount = $totalPaymentReceived - $grandTotal;
            if ($changeAmount > $allowedAmountDifference) {
                if (count($payments) > 1) {
                    throw new Exception("No se permite vuelto con múltiples métodos de pago. El vuelto de $changeAmount solo es válido con un único método de pago.");
                }
                if (count($payments) === 1) {
                    $paymentMethod = intval($payments[0]['id']);
                    $allowedChangePaymentMethods = [1];

                    if (!in_array($paymentMethod, $allowedChangePaymentMethods)) {
                        throw new Exception("El método de pago seleccionado no permite vuelto. Solo se permite vuelto con efectivo.");
                    }
                }
            }

            $cashService->updateSalesAmount($idUser,  $totalPendingAmount['SALE']);
            $cashService->updateLodgingAmount($idUser,  $totalPendingAmount['ROOM']);
            foreach ($pendingDetails as $pendingDetail) {
                $pendingDetail->set_pendingP(0);
                $saleDetailsRepository->save($pendingDetail);
            }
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
        $sale_db->set_amount($sale_db->get_amount() + $totalPendingAmount['ROOM'] + $totalPendingAmount['SALE']);
        if ((int) $sale_db->get_id_payment_method() !== (int) $payModeId) $sale_db->set_id_payment_method(6);


        $saveResponse = $sale_repository->save($sale_db);
        if (!$saveResponse['status']) {
            throw new Exception($saveResponse['msg']);
        }


        $saleService = new SaleService($sale_repository, new SaleDetailsRepository());
        $companyService = new CompanyService(new CompanyRepository());
        $invoiceProcessor = new InvoiceProcessor($saleService, $companyService);
        $useCase = new GenerateInvoiceTicketUseCase($saleService, $companyService, $invoiceProcessor);


        $paymentDto = null;
        $totalPaymentAmount = ($totalPendingAmount['ROOM'] ?? 0) + ($totalPendingAmount['SALE'] ?? 0);
        if (!empty($payments) && !empty($pendingDetails)) {
            $paymentDto = new PaymentDto(null, $sale_id, $totalPaymentAmount, PayStatus::PAID->value);
            $paymentDescription = "Finalizar Recepcion";
            foreach ($payments as $payment) {
                $detailDto = new PaymentDetailDto(
                    $idUser,
                    null,
                    $paymentDescription,
                    floatval($payment['amount']),
                    intval($payment['id']),
                    $cashboxId,
                    'end_reception',
                    PayStatus::PAID->value
                );

                $paymentDto->addPaymentDetail($detailDto);
            }
        }
        $dataProvider = new DataProvider();
        $connection = $dataProvider->getConnection();
        $paymentManager       = new   PaymentManager(new PaymentService(new PaymentRepository()), new PaymentDetailService(new PaymentDetailRepository()));
        if ($paymentDto !== null) {
            $paymentManager->processPaymentFromDto($sale_id, $paymentDto, $connection);
        }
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
