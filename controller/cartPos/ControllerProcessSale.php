<?php

use Domain\Enum\PayStatus;

session_start();
date_default_timezone_set('America/Lima');

use Service\Payment\PaymentDetailService;
use Infrastructure\DataProvider\DataProvider;
use Infrastructure\Repository\ClientRepository;
use Infrastructure\Repository\SaleRepository;
use Infrastructure\Repository\SaleDetailsRepository;
use Service\Series\SeriesService;
use Service\Client\ClientService;
use Domain\Entity\Sale;
use Domain\Enum\Currency;
use Infrastructure\Transaction\TransactionManager;
use UseCase\Sale\RegisterPosSaleUseCase;
use Service\Payment\PaymentDetailDto;
use Service\Payment\PaymentDto;
use Service\Payment\PaymentService;
use Service\Payment\PaymentManager;
use Infrastructure\Repository\PaymentDetailRepository;
use Infrastructure\Repository\PaymentRepository;

require_once __DIR__ . '/../../models/model_product.php';
require_once __DIR__ . '/../../models/model_cash.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        if (!isset($_SESSION['username'])) {
            throw new Exception('No autorizado. Inicie sesión para continuar.', 403);
        }
        $paymentAmount = isset($_POST['payment_amount']) ? str_replace(',', '.', $_POST['payment_amount']) : '';
        $paymentAmount = filter_var($paymentAmount, FILTER_VALIDATE_FLOAT);
        $clientId = htmlspecialchars($_POST['client_id'] ?? '', ENT_QUOTES, 'UTF-8');
        $documentTypeId = htmlspecialchars($_POST['document_type_id'] ?? '', ENT_QUOTES, 'UTF-8');
        $payments = isset($_POST['payments']) ? json_decode($_POST['payments'], true) : [];
        $payModeId = count($payments) === 1 ? intval($payments[0]['id']) : 6;
        $id_user = $_SESSION["iduser"];
        $cashboxId = $_SESSION['CASHBOX_ID'];
        $details = $_SESSION['cartPos'] ?? null;
        if ($paymentAmount === false || $paymentAmount <= 0) {
            throw new Exception("El monto de pago debe ser un número válido mayor a 0.");
        }
        $paymentAmount = round($paymentAmount, 2);
        if (!$details || !isset($details['items'])) {
            throw new Exception('No hay productos o servicios en el carrito para registrar la venta.');
        }
        if (empty($payments)) {
            throw new Exception("El método de pago es requerido.");
        }
        if (!empty($payments)) {
            foreach ($payments as $payment) {
                $amount = floatval($payment['amount'] ?? 0);
                if ($amount <= 0) {
                    throw new Exception("Todos los pagos deben tener un monto mayor a cero. Se encontró un pago con monto: $amount");
                }
            }
        }

        $subtotal = $details['subtotal'] ?? 0;
        $igv = $details['igv'] ?? 0;
        $total = round(floatval($details['total'] ?? 0), 2);

        if (empty($total) || empty($clientId) || empty($documentTypeId)) {
            throw new Exception("Faltan datos obligatorios.");
        }

        $cashbox = new Cash();
        if ($cashbox->checkCashboxState($id_user) != 'open') {
            throw new Exception('Caja no está aperturada.');
        }

        $totalPaymentAmount = 0;
        foreach ($payments as $payment) {
            if (!isset($payment['id'])) throw new Exception("Falta el ID del método de pago en uno de los pagos.");
            if (!isset($payment['amount'])) throw new Exception("Falta el monto en uno de los pagos.");

            $amount = floatval($payment['amount']);
            if ($amount <= 0) throw new Exception("El monto de cada pago debe ser mayor a cero.");

            $totalPaymentAmount += $amount;
        }
        $allowedAmountDifference = 0.01;
        if ($totalPaymentAmount + $allowedAmountDifference < $total) {
            throw new Exception("El monto total de pagos ($totalPaymentAmount) no cubre el total de la venta ($total).");
        }
        $changeAmount = $totalPaymentAmount - $total;
        if ($changeAmount > $allowedAmountDifference) {
            if (count($payments) > 1) {
                throw new Exception("No se permite vuelto con múltiples métodos de pago. El vuelto de " . number_format($changeAmount, 2) . " solo es válido con un único método de pago.");
            }
            if (count($payments) === 1) {
                $paymentMethod = intval($payments[0]['id']);
                $allowedChangePaymentMethods = [1];

                if (!in_array($paymentMethod, $allowedChangePaymentMethods)) {
                    throw new Exception("El método de pago seleccionado no permite vuelto. Solo se permite vuelto con efectivo.");
                }
            }
        }

        $clientService = new ClientService(new ClientRepository());
        $client = $clientService->getClientById($clientId);

        $seriesService = new SeriesService();
        $series = $seriesService->getSeriesAndUpdateCorrelative($documentTypeId);
        if (!$series) {
            throw new Exception('Error al obtener la serie y el correlativo.');
        }
        $newSale = new Sale();
        $newSale->set_amount($total);
        $newSale->set_id_client($clientId);
        $newSale->set_document_number($client->get_dni());
        $newSale->set_denomination(trim($client->get_name() . ' ' . $client->get_last_name()) ?: $client->get_reason());
        $newSale->set_id_typeReceipt($documentTypeId);
        $newSale->set_series($series->get_series());
        $newSale->set_correlative($series->get_correlative());
        $newSale->set_id_payment_method($payModeId);
        $newSale->set_total_igv($igv);
        $newSale->set_subtotal($subtotal);
        $newSale->set_emission_date(date('Y-m-d H:i:s'));
        $newSale->set_expiration_date(date('Y-m-d H:i:s', strtotime('+2 days')));
        $newSale->set_series_correlative(sprintf('%s - %08d', $series->get_series(), $series->get_correlative()));
        $newSale->set_id_operation_type('0101');
        $newSale->set_id_serie($series->get_id());
        $newSale->set_id_currency(Currency::PEN->value);
        $changeDue = round($totalPaymentAmount - $total, 2);
        $newSale->set_total_paid($totalPaymentAmount);
        $newSale->set_change_due($changeDue);
        $newSale->setCashboxId($cashboxId);
        $newSale->set_id_user($id_user);
        $transactionManager = new TransactionManager(new DataProvider());
        $saleRepository = new SaleRepository();
        $saleDetailsRepository = new SaleDetailsRepository();
        $productModel = new Product();
        $registerSaleUseCase = new RegisterPosSaleUseCase(
            $transactionManager,
            $saleRepository,
            $saleDetailsRepository,
            $cashbox,
            $seriesService,
            $productModel
        );

        $saleId = $registerSaleUseCase->execute($newSale, $details['items'], $id_user);

        if ($saleId) {
            if (!$seriesService->saveSeries($series)) {
                throw new Exception('Error al guardar la serie.');
            }
        } else {
            throw new Exception('Error al registrar la venta.');
        }

        unset($_SESSION['cartPos']);

        $paymentDto = null;
        if (!empty($payments)) {


            $paymentDto = new PaymentDto(null, $saleId, $totalPaymentAmount, PayStatus::IN_PROGRESS->value);
            $paymentDescription = "Pago por compras POS. ";
            foreach ($payments as $payment) {
                $detailDto = new PaymentDetailDto(
                    $id_user,
                    null,
                    $payment['description'] ?? $paymentDescription,
                    floatval($payment['amount']),
                    intval($payment['id']),
                    $cashboxId,
                    'reception',
                    PayStatus::PAID->value
                );

                $paymentDto->addPaymentDetail($detailDto);
            }
        }

        $dataProvider = new DataProvider();
        $connection = $dataProvider->getConnection();
        $paymentManager = new PaymentManager(new PaymentService(new PaymentRepository()), new PaymentDetailService(new PaymentDetailRepository()));
        $paymentManager->processPaymentFromDto($saleId, $paymentDto, $connection);


        echo json_encode(['status' => true, 'msg' => 'Venta registrada correctamente.', 'data' => $saleId]);
    } catch (Exception $e) {
        echo json_encode(['status' => false, 'msg' => $e->getMessage()]);
    }
} else {
    echo json_encode(['status' => false, 'msg' => 'Método no permitido. Use POST.']);
}
