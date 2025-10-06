<?php
session_start();

use Domain\Enum\PayStatus;
use Infrastructure\DataProvider\DataProvider;
use Infrastructure\Transaction\TransactionManager;

header("Content-Type: application/json");
require_once __DIR__ . '/../../vendor/autoload.php';
require_once __DIR__ . '/../../models/model_reservation.php';
require_once __DIR__ . '/../../models/model_receptions.php';
require_once __DIR__ . '/../../models/model_cash.php';
require_once __DIR__ . '/../../models/model_sales.php';

use Service\Sale\RoomSaleService;
use Infrastructure\Repository\SaleRepository;
use Infrastructure\Repository\SaleDetailsRepository;
use Service\Series\SeriesService;
use Service\Product\ProductService;
use Service\Cash\CashService;
use Infrastructure\Repository\ClientRepository;
use Infrastructure\Repository\RoomRepository;
use Service\Client\ClientService;
use Service\Payment\PaymentManager;
use Service\Room\RoomService;
use Service\Payment\PaymentDetailService;
use Infrastructure\Repository\PaymentRepository;
use Infrastructure\Repository\PaymentDetailRepository;
use Service\Payment\PaymentDetailDto;
use Service\Payment\PaymentDto;
use Service\Payment\PaymentService;

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
  if (isset($_SESSION['username'])) {
    setcookie("activo", 1, time() + 3600);
    $id_user = $_SESSION["iduser"];
    $cashboxId = $_SESSION['CASHBOX_ID'];
    $id_service = null;
    $id_company = 1;
    $description = '';
    $status = 2;
    date_default_timezone_set('America/Lima');
    $json = file_get_contents('php://input');
    $data = json_decode($json, true);
    $currentTime = date('H:i:s');

    try {
      if (json_last_error() !== JSON_ERROR_NONE) throw new Exception("Error al decodificar JSON.");


      $end_date = $data['end_date'];
      $amountPendig = $data['amountPendig'];
      $amountTotal = isset($data['amountTotal']) ? floatval($data['amountTotal']) : null;
      $start_date = isset($data['start_date']) ? $data['start_date'] : null;
      $room_id = isset($data['id_room']) ? (int)$data['id_room'] : null;
      $amount = isset($data['amount']) ? floatval($data['amount']) : null;
      $advanceAmount = isset($data['advanceAmount']) ? floatval($data['advanceAmount']) : 0;
      $discount = isset($data['discount']) ? floatval($data['discount']) : 0;
      $clients = isset($data['clients']) ? $data['clients'] : []; // Asegurarse 
      $payments = isset($data['payments']) ? $data['payments'] : [];
      $paymentMethod_ = count($payments) === 1 ? intval($payments[0]['id']) : 6;

      if (empty($start_date))  throw new Exception("La fecha de inicio es requerida.");
      if (empty($end_date))  throw new Exception("La fecha de fin es requerida.");
      if (empty($paymentMethod_))   throw new Exception("El método de pago es requerido.");
      if ($advanceAmount > $amountTotal) throw new Exception("El monto del adelanto no puede ser mayor al monto total.");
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
      $totalPaymentAmount = 0;
      foreach ($payments as $payment) {
        if (!isset($payment['id'])) throw new Exception("Falta el ID del método de pago en uno de los pagos.");
        if (!isset($payment['amount'])) throw new Exception("Falta el monto en uno de los pagos.");

        $amount = floatval($payment['amount']);
        if ($amount <= 0) throw new Exception("El monto de cada pago debe ser mayor a cero.");

        $totalPaymentAmount += $amount;
      }
      if (abs($totalPaymentAmount - $advanceAmount) > 0.01) throw new Exception("La suma de los pagos ({$totalPaymentAmount}) no coincide con el monto adelantado ({$advanceAmount}).");


      $currentDate = date('Y-m-d');
      if ($currentDate !== date('Y-m-d', strtotime($start_date)))  throw new Exception("Aqui Solo se permite alquiler, no reservas.");


      $discount = is_numeric($discount) && $discount >= 0 ? floatval($discount) : 0.0;
      $startDateObj = new DateTime($start_date);
      $endDateObj = new DateTime($end_date);
      $interval = $startDateObj->diff($endDateObj);
      $days = $interval->days;

      $amountAfterDiscount = ($amountTotal - ($discount * $days));

      if ($advanceAmount < $amountAfterDiscount * 0.5) {
        throw new Exception("El monto adelantado debe ser mayor al 50% del monto a pagar");
      }

      $discount = $discount * $days;

      $reservationModel = new Reservation;

      $isReserved = $reservationModel->checkRoomAvailability_V3($room_id, $start_date);
      if ($isReserved) {
        $message = "La habitación no está disponible para alquilar en esta fecha.\n";
        foreach ($isReserved as $reservation) {
          $message .= "Ya está reservada desde " . $reservation['start_date'] . " hasta " . $reservation['end_date'] . ".\n";
        }
        echo json_encode(['status' => false, 'msg' => nl2br($message)]);
        exit;
      }

      $resultado = $reservationModel->getRoomById($room_id);

      if ($resultado['status'] && !empty($resultado['data'])) {
        $romBD = $resultado['data'];
        $amount = number_format($romBD['price'], 2);
      } else {
        throw new Exception('No se encontraron datos para la habitacion o hubo un error');
      }

      $reservas = $reservationModel->isRoomAvailableForDates_V3($start_date, $end_date, $room_id);
      if (!empty($reservas)) {
        $message = "La habitación no está disponible para alquilar en esta fecha.\n";
        foreach ($reservas as $reservation) {
          $message .= "Ya está reservada desde " . $reservation['start_date'] . " hasta " . $reservation['end_date'] . ".\n";
        }
        echo json_encode(['status' => false, 'msg' => nl2br($message)]);
        exit;
      }

      // Verificar el estado de la habitación
      $isAvailable = $reservationModel->isRoomAvailable($room_id);
      if (!$isAvailable) {
        echo json_encode(['status' => false, 'msg' => "La habitación no está disponible."]);
        exit;
      }

      $firstClient = array_shift($clients);
      //VERIFICAR CAJA IS oPEN

      $cashbox = new Cash();
      $isOpenChash = $cashbox->checkCashboxState($id_user);
      if (is_null($isOpenChash) || $isOpenChash != 'open') throw new Exception('Caja no esta aperturado.');


      $recepcion = new Recepcion();

      $clients_ = json_encode($clients);

      $result = $recepcion->registerRecepcion(
        null,
        $firstClient,
        $id_user,
        $room_id,
        $id_service,
        $id_company,
        $start_date,
        $end_date,
        $currentTime,
        $amountTotal,
        $discount,
        $description,
        $status,
        $amount,
        $advanceAmount,
        $clients_,
        $cashboxId
      );
      $roomService = new RoomService(new RoomRepository());
      $room = $roomService->getRoomById($room_id);
      $id_reception = $result['id'];
      $sales = new Sales();
      $cliente_result = $sales->get_client_by_dni($firstClient);
      $client = $cliente_result['status'] === true ? $cliente_result['data'] : throw new Exception($cliente_result['msg']);

      $items[] = [
        'id_room' => $room_id,
        'quantity' => $days,
        'unit_price' => $room->get_price() - $discount / $days,
        'name' => 'HAB. ' . $room->get_number() . ' - ' .
          date('d/m/Y', strtotime($start_date)) .
          ' al ' . date('d/m/Y', strtotime($end_date)) .
          ' (' . $days . 'd)',
        'pendingP' => 0.0,
        'isPaid' => 0,
        'discount' => $discount / $days,
      ];

      $paymentDto = null;
      if (!empty($payments)) {


        $paymentDto = new PaymentDto(null, 0, $totalPaymentAmount, PayStatus::IN_PROGRESS->value);
        $paymentDescription = "Pago por alquiler habitación " . $room->get_number() . " del " .
          date('d/m/Y', strtotime($start_date)) . " al " .
          date('d/m/Y', strtotime($end_date));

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

      $saleRepository        = new SaleRepository();
      $saleDetailsRepository = new SaleDetailsRepository();
      $seriesService         = new SeriesService();
      $productService        = new ProductService();
      $cashService           = new CashService();
      $clientRepositoriy     = new ClientRepository();
      $clientService         = new ClientService($clientRepositoriy);
      $dataProvider          = new DataProvider();
      $paymentManager       = new   PaymentManager(new PaymentService(new PaymentRepository()), new PaymentDetailService(new PaymentDetailRepository()));

      $roomSaleService = new RoomSaleService(
        new TransactionManager($dataProvider),
        $saleRepository,
        $saleDetailsRepository,
        $seriesService,
        $productService,
        $cashService,
        $clientService,
        $paymentManager,
      );

      $result = $roomSaleService->registerRoomSale(
        $client['id'],
        $room_id,
        $id_reception,
        $id_user,
        $items,
        $paymentMethod_,
        $cashboxId,
        $paymentDto
      );

      if (!$result['status']) {

        throw new \Exception($result['msg']);
      }
      echo json_encode(array('status' => true, 'auth' => true, 'msg' => 'succes', 'data' => ''));
    } catch (Exception $e) {
      $response = array('status' => false, 'auth' => false, 'msg' => $e->getMessage(), 'data' => '', 'tipo' => 'alert-danger');
      echo json_encode($response);
      exit;
    }
  } else {
    $response = array('status' => false, 'auth' => false, 'msg' => 'No Autorizado', 'data' => '');
    http_response_code(403);
    echo json_encode($response);
    return;
  }
} else {
  $response = array('status' => false, 'auth' => false, 'msg' => 'SOLO SE PUEDE POST.', 'data' => '', 'tipo' => 'alert-danger');
  http_response_code(405);
  echo json_encode($response);
}
