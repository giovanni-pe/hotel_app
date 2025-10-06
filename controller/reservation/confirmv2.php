<?php

use Service\Payment\PaymentDetailService;


session_start();
header('Content-Type: application/json');
date_default_timezone_set('America/Lima');
require_once __DIR__ . '/../../vendor/autoload.php';

use Infrastructure\DataProvider\DataProvider;
use Infrastructure\Transaction\TransactionManager;
use Infrastructure\Repository\SaleRepository;
use Infrastructure\Repository\SaleDetailsRepository;
use Infrastructure\Repository\ClientRepository;
use Infrastructure\Repository\PaymentDetailRepository;
use Infrastructure\Repository\RoomRepository;
use Infrastructure\Repository\ReservationRepository;
use Infrastructure\Repository\ReceptionRepository;
use Infrastructure\Repository\ServiceRepository;
use Service\Cash\CashService;
use Service\Client\ClientService;
use Service\Product\ProductService;
use Service\Room\RoomService;
use Service\Reception\ReceptionService;
use Service\Services\ServiceService;
use Service\Sale\SaleService;
use Service\Sale\SaleDetailsService;
use Service\Sale\SaleManager;
use Service\Payment\PaymentManager;
use Service\Reception\ConfirmReceptionUseCase;
use Service\Reservation\ReservationServiceShort;
use Service\Payment\PaymentService;

try {
    $cashboxId = $_SESSION['CASHBOX_ID'];

    $data = json_decode(file_get_contents('php://input'), true);
    if (!$data) throw new Exception('Invalid JSON data');

    $id = isset($data['id']) ? $data['id'] : null;
    $amount = isset($data['amount']) ? floatval($data['amount']) : 0.0;
    
    if (empty($id)) throw new Exception('la reserva es is required');
    if (!isset($amount)) throw new Exception('el monto is required');
    
    $id_user = $_SESSION["iduser"];
    
    $dataProvider = new DataProvider();
    $transactionManager = new TransactionManager($dataProvider);
    

    $saleRepository = new SaleRepository();
    $saleDetailsRepository = new SaleDetailsRepository();
    $clientRepository = new ClientRepository();
    $roomRepository = new RoomRepository();
    $reservationRepository = new ReservationRepository();
    $receptionRepository = new ReceptionRepository();
    $serviceRepository = new ServiceRepository();
    

    $clientService = new ClientService($clientRepository);
    $roomService = new RoomService($roomRepository);
    $cashService = new CashService();
    $productService = new ProductService();
    $reservationService = new ReservationServiceShort($reservationRepository);
    $receptionService = new ReceptionService($receptionRepository);
    $serviceService = new ServiceService($serviceRepository);
    $paymentDetailRepository= new PaymentDetailRepository();
    $paymentManager = new PaymentManager(new PaymentService($paymentRepository), new PaymentDetailService($paymentDetailRepository)); 
    $saleService = new SaleService($saleRepository,$saleDetailsRepository);
    $saleDetailsService = new SaleDetailsService($saleDetailsRepository);
     
    $saleManager = new SaleManager(
        $saleService,
        $saleDetailsService
    );

    $confirmReceptionUseCase = new ConfirmReceptionUseCase(
        $transactionManager,
        $roomService,
        $cashService,
        $clientService,
        $productService,
        $reservationService,
        $receptionService,
        $serviceService,
        $saleManager,
        $paymentManager
    );
    
    $result = $confirmReceptionUseCase->execute(
        $id,
        $amount,
        $id_user,
        $cashboxId
    );
    
    echo json_encode($result);
} catch (Exception $e) {
    http_response_code($e->getCode() ?: 500);
    echo json_encode(['status' => false, 'msg' => $e->getMessage()]);
}