<?php
session_start();
header('Content-Type: application/json');
date_default_timezone_set('America/Lima');
require_once __DIR__ . '/../../vendor/autoload.php';
use Infrastructure\DataProvider\DataProvider;
use Infrastructure\Transaction\TransactionManager;
use Infrastructure\Repository\PaymentDetailRepository;
use Infrastructure\Repository\SaleDetailsRepository;
use Infrastructure\Repository\SaleRepository;
use Infrastructure\Repository\RoomRepository;
use Infrastructure\Repository\ReceptionRepository;
use Infrastructure\Repository\PaymentRepository;
use Infrastructure\Repository\ReservationRepository;
use Service\Cash\CashService;
use Service\Payment\PaymentDetailService;
use Service\Room\RoomService;
use Service\Reception\ReceptionService;
use Service\Sale\SaleManager;
use Service\Payment\PaymentManager;
use Service\Payment\PaymentService;
use Service\Reservation\ReservationServiceShort;
use Service\Sale\SaleService;
use UseCase\Reception\ExtendReceptionUseCase;
use Service\Sale\SaleDetailsService;
try {
    $cashboxId = $_SESSION['CASHBOX_ID'];
    $data = $_POST;
    if (!$data) throw new Exception('Invalid JSON data');
    $receptionId = isset($data['id_reception']) ? intval($data['id_reception']) : null;
    $extendDays = isset($data['extend_days']) ? intval($data['extend_days']) : null;
    $untilDate = isset($data['until_date']) ? $data['until_date'] : null;
    $roomPriceDay = isset($data['room_price_day']) ? floatval($data['room_price_day']) : null;
    $totalPrice = isset($data['total_price']) ? floatval($data['total_price']) : null;
    $isPaid = isset($data['pay_status']) && $data['pay_status'] == 'true';
    $paymentMethodId = isset($data['pay_mode_id']) ? intval($data['pay_mode_id']) : null;
     
    if (!$receptionId) throw new Exception('ID de recepción es requerido');
    if (!$extendDays) throw new Exception('Días de extensión son requeridos');
    if (!$untilDate) throw new Exception('Fecha hasta es requerida');
    if (!$roomPriceDay) throw new Exception('Precio por día es requerido');
    if (!$totalPrice) throw new Exception('Precio total es requerido');
    if ($isPaid && !$paymentMethodId) throw new Exception('Método de pago es requerido para registrar el pago');
    
    $id_user = $_SESSION["iduser"];
    $dataProvider = new DataProvider();
    $transactionManager = new TransactionManager($dataProvider);

    $receptionRepository = new ReceptionRepository();
    $roomRepository = new RoomRepository();
    $saleDetailsRepository = new SaleDetailsRepository();
    $paymentDetailRepository = new PaymentDetailRepository();
    $paymentRepository = new PaymentRepository();
    $reservationRepository = new ReservationRepository();

    $roomService = new RoomService($roomRepository);
    $receptionService = new ReceptionService($receptionRepository);
    $cashService = new CashService();
    $saleService = new SaleService(new SaleRepository(),$saleDetailsRepository);
    $saleDetailsService= new SaleDetailsService($saleDetailsRepository);
    $paymentService = new PaymentService($paymentRepository);
    $paymentDetailService = new PaymentDetailService($paymentDetailRepository);
    $reservationServiceShort = new ReservationServiceShort($reservationRepository);

    $paymentManager = new PaymentManager($paymentService, $paymentDetailService) ;
    $saleManager = new SaleManager($saleService,$saleDetailsService);

    $extendReceptionUseCase = new ExtendReceptionUseCase(
        $transactionManager,
        $receptionService,
        $roomService,
        $cashService,
        $saleManager,
        $paymentManager,
        $reservationServiceShort
    );


    $result = $extendReceptionUseCase->execute(
        $receptionId,
        $extendDays,
        $untilDate,
        $roomPriceDay,
        $totalPrice,
        $isPaid,
        $id_user,
        $cashboxId,
        $paymentMethodId,
    );

    echo json_encode($result);
} catch (Exception $e) {
    http_response_code($e->getCode() ?: 500);
    echo json_encode(['status' => false, 'msg' => $e->getMessage()]);
}
