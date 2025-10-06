<?php

use Domain\Entity\PaymentDetail;
use Infrastructure\DataProvider\DataProvider;
use Infrastructure\Repository\PaymentDetailRepository;
use Infrastructure\Repository\ReservationRepository;
use Infrastructure\Repository\PaymentRepository;
use Infrastructure\Transaction\TransactionManager;
use Service\Cash\CashService;
use Service\Payment\PaymentDetailService;
use Service\Payment\PaymentService;
use Service\Reservation\ReservationServiceShort;
use UseCase\Reservation\CancelReservationUseCase;

session_start();
header('Content-Type: application/json');
date_default_timezone_set('America/Lima');
require_once __DIR__ . '/../../vendor/autoload.php';

try {
  $id = isset($_GET['id']) ? $_GET['id'] : null;
  $status = isset($_GET['status']) ? $_GET['status'] : null;
  $id_user = $_SESSION["iduser"];

  $resevationService = new ReservationServiceShort(new ReservationRepository());
  $transactionManager = new TransactionManager(new DataProvider());
  $cashService=new CashService();
  $paymentService=new PaymentService(new PaymentRepository());
  $paymentDetailSevice=new PaymentDetailService(new PaymentDetailRepository);

  $cancelReservationUseCase = new CancelReservationUseCase($transactionManager, $resevationService,$cashService,$paymentService,$paymentDetailSevice);
  $reservationId= $cancelReservationUseCase->execute($id, $id_user);
  echo json_encode(['status' => true, 'msg' =>'success','data'=> $reservationId ]);
} catch (Exception $e) {
  http_response_code($e->getCode() ?: 500);
  echo json_encode(['status' => false, 'msg' => $e->getMessage()]);
}
