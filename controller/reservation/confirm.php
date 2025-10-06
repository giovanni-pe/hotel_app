<?php
session_start();

use Domain\Enum\PayStatus;
use Infrastructure\DataProvider\DataProvider;
use Infrastructure\Transaction\TransactionManager;

header('Content-Type: application/json');
date_default_timezone_set('America/Lima');
require_once __DIR__ . '/../../vendor/autoload.php';

use Infrastructure\Repository\ClientRepository;
use Infrastructure\Repository\PaymentDetailRepository;
use Infrastructure\Repository\PaymentRepository as RepositoryPaymentRepository;
use Infrastructure\Repository\RoomRepository;
use Service\Sale\RoomSaleService;
use Infrastructure\Repository\SaleRepository;
use Infrastructure\Repository\SaleDetailsRepository;
use Infrastructure\Repository\Web\PaymentRepository;
use Service\Series\SeriesService;
use Service\Product\ProductService;
use Service\Cash\CashService;
use Service\Client\ClientService;
use Service\Payment\PaymentDetailDto;
use Service\Payment\PaymentDetailService;
use Service\Payment\PaymentDto;
use Service\Payment\PaymentManager;
use Service\Payment\PaymentService as PaymentPaymentService;
use Service\Payment\Web\PaymentService;
use Service\Room\RoomService;

require_once __DIR__ . '/../../models/model_reservation.php';
require_once __DIR__ . '/../../models/model_receptions.php';
require_once __DIR__ . '/../../models/model_sales.php';
require_once __DIR__ . '/../../models/model_service.php';
try {
  $cashboxId = $_SESSION['CASHBOX_ID'];
  $data = json_decode(file_get_contents('php://input'), true);
  if (!$data)  throw new Exception('Invalid JSON data');

  $id = isset($data['id']) ? $data['id'] : null;
  $amount = isset($data['amount']) ? floatval($data['amount']) : 0.0;
  if (empty($id))  throw new Exception('la reserva es is required');
  if (!isset($amount))   throw new Exception('el monto is required');
  $reservation = new Reservation();
  $reservationBD = $reservation->getReservationById($id);
  $_reservation = $reservationBD['data'];
  if (empty($_reservation)) throw new Exception("Reserva no encontrado");
  if (!preg_match('/^\d{8}$|^\d{11}$|^[A-Z0-9]{9,12}$/i', $_reservation['dni'])) throw new Exception("El número de documento no es válido.");
  $payments = isset($data['payments']) ? $data['payments'] : [];
  if (empty($_reservation['status']) || (int)$_reservation['status'] !== 3)  throw new Exception("La reserva ya ha sido confirmada");
  $id_user = $_SESSION["iduser"];

  $id_services_string = $_reservation['id_services'];
  $discount = (float)$_reservation['discount'];

  if (!empty($payments)) {
    foreach ($payments as $payment) {
      $item_amount = floatval($payment['amount'] ?? 0);
      if ($item_amount <= 0) {
        throw new Exception("Todos los pagos deben tener un monto mayor a cero. Se encontró un pago con monto: $item_amount");
      }
    }
  }
  // Convertir a array
  $id_services_array = json_decode($id_services_string, true);

  if (!is_array($id_services_array)) {
    throw new Exception("Error al convertir id_services a un array");
  }

  $model_service = new Service();
  $services = array_map(fn($id) => $model_service->showService($id)['data'], $id_services_array);

  // Crear array de items basado en los servicios obtenidos
  $items = [];

  foreach ($services as $service) {
    if (!$service) continue; // Evita servicios nulos o inválidos
    $items[] = [
      'id_product'  => null,
      'id_service'  => $service['id'],
      'quantity'    => 1,
      'unit_price'  => $service['price'] ?? 0.0,
      'name'        => $service['name'] ?? 'Servicio desconocido',
      'pendingP'    => 1,
      'isPaid'      => 1,
    ];
  }

  $startDateObj = new DateTime($_reservation['start_date']);
  $endDateObj = new DateTime($_reservation['end_date']);
  $interval = $startDateObj->diff($endDateObj);
  $days = $interval->days;
  if ($days === 0)   throw new Exception("El rango de fechas no puede ser 0 días.");
  $price = isset($_reservation['price']) ? floatval($_reservation['price']) : 0;
  $advanceAmount = isset($_reservation['advance_amount']) ? floatval($_reservation['advance_amount']) : 0;
  $totalCost = $days * ($price - $discount / $days);
  $allwasCoste =  $totalCost - $advanceAmount;
  if ($amount !== $allwasCoste) throw new Exception("Discordancia de montos: El monto ingresado ($amount) no coincide con el monto total.");

  $totalPaymentAmount = 0;
  foreach ($payments as $payment) {
    if (!isset($payment['id'])) throw new Exception("Falta el ID del método de pago en uno de los pagos.");
    if (!isset($payment['amount'])) throw new Exception("Falta el monto en uno de los pagos.");

    $detail_amount = floatval($payment['amount']);
    if ($detail_amount <= 0) throw new Exception("El monto de cada pago debe ser mayor a cero.");

    $totalPaymentAmount +=    $detail_amount;
  }
  if (abs($totalPaymentAmount - $amount) > 0.01) throw new Exception("La suma de los pagos ({$totalPaymentAmount}) no coincide con el monto adelantado ({$amount}).");



  $status = 2; //RESERVA CONFIRMADO
  $id_company = 1;

  $time = date("H:i:s");
  $description = '';
  $response = $reservation->confirmReservation_update_StatusAndAmount($id, $status, $allwasCoste);
  if (!$response['status']) throw new Exception(("Error confirm " . $response['msg']));
  //LA CONFIRMACION DEBE PASAR A RECEPCIONES
  $recepcion = new Recepcion();
  $status = 2; //ESTADO DEL ALQUILER CONFIRMADO
  $reservation_room_id = $_reservation['room_id'];
  $result = $recepcion->registerRecepcion(
    null,
    $_reservation['client_id'],
    $id_user,
    $reservation_room_id,
    null,
    $id_company,
    $_reservation['start_date'],
    $_reservation['end_date'],
    $time,
    $totalCost,
    $discount,
    $description,
    $status,
    $_reservation['price'],
    $advanceAmount,
    null,
    $cashboxId
  );
  $roomService = new RoomService(new RoomRepository());
  $room = $roomService->getRoomById($reservation_room_id);
  $sales = new Sales();
  $items[] = [
    'id_product'  => null,
    'id_service'  => null,
    'id_room' => $_reservation['room_id'],
    'quantity'    => $days,
    'unit_price'  => (float)($room->get_price() - (float)$discount / $days),
    'name'        => 'HAB. ' . $room->get_number() . ' - ' .
      date('d/m/Y', strtotime($_reservation['start_date'])) .
      ' al ' . date('d/m/Y', strtotime($_reservation['end_date'])) .
      ' (' . $days . 'd)',
    'pendingP'    => 0,
    'isPaid'      => 0,
    'discount' => $discount / $days,
    'advance' =>  $advanceAmount,
  ];

  $paymentDto = null;
  if (!empty($payments)) {
    $paymentDto = new PaymentDto(null, 0, $totalPaymentAmount, PayStatus::IN_PROGRESS->value);
    $paymentDescription = "Pago por confirmacion de reservacion de la  habitacion " . $room->get_number() . " del " .
      date('d/m/Y', strtotime($_reservation['start_date'])) . " al " .
      date('d/m/Y', strtotime($_reservation['end_date']));

    foreach ($payments as $payment) {
      $detailDto = new PaymentDetailDto(
        $id_user,
        null,
        $payment['description'] ?? $paymentDescription,
        floatval($payment['amount']),
        intval($payment['id']),
        $cashboxId,
        'confirm_reservation',
        PayStatus::PAID->value
      );

      $paymentDto->addPaymentDetail($detailDto);
    }
  }
  if (!$sales->exists_reservation($result['id'])) {
    $saleRepository        = new SaleRepository();
    $saleDetailsRepository = new SaleDetailsRepository();
    $seriesService         = new SeriesService();
    $productService        = new ProductService();
    $cashService           = new CashService();
    $clientRepository      = new ClientRepository;
    $clientService         = new ClientService($clientRepository);
    $paymentManager       = new   PaymentManager(new PaymentPaymentService(new RepositoryPaymentRepository()), new PaymentDetailService(new PaymentDetailRepository()));


    $roomSaleService = new RoomSaleService(
      new TransactionManager(new DataProvider()),
      $saleRepository,
      $saleDetailsRepository,
      $seriesService,
      $productService,
      $cashService,
      $clientService,
      $paymentManager,
    );
    $payModeId = count($payments) === 1 ? (int) $payments[0]['id'] : 6;
    $reservationPayModeId = isset($_reservation['payment_method_id']) ? (int) $_reservation['payment_method_id'] : 0;
    $currentPaymodeId = ($reservationPayModeId !== $payModeId) ? 6 : $payModeId;
    $result = $roomSaleService->registerRoomSale(
      $_reservation['client_id'],
      $_reservation['room_id'],
      $result['id'],
      $id_user,
      $items,
      $currentPaymodeId,
      $cashboxId,
      $paymentDto
    );
  }
  echo json_encode($result);
} catch (Exception $e) {
  http_response_code($e->getCode() ?: 500);
  echo json_encode(['status' => false, 'msg' => $e->getMessage()]);
}
