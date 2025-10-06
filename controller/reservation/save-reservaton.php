<?php
session_start();
header("Content-Type: application/json");
require_once __DIR__ . '../../../models/model_client.php';
require_once __DIR__ . '/../../models/model_reservation.php';

use Domain\Enum\PayStatus;
use Infrastructure\DataProvider\DataProvider;
use Infrastructure\Repository\PaymentDetailRepository;
use Infrastructure\Repository\PaymentRepository;
use Service\Cash\CashService;
use Service\Payment\PaymentDetailDto;
use Service\Payment\PaymentDetailService;
use Service\Payment\PaymentDto;
use Service\Payment\PaymentManager;
use Service\Payment\PaymentService;

$json = file_get_contents('php://input');
$data = json_decode($json, true);
$cashboxId = $_SESSION['CASHBOX_ID'] ?? null;
$userId  = $_SESSION["iduser"];
$id = isset($data['id']) ? $data['id'] : null;
$dni = $data['dni'];
$name = isset($data['name']) && !empty($data['name']) ? $data['name'] : "";
$last_name = isset($data['last_name']) && !empty($data['last_name']) ? $data['last_name'] : "---";
$email = $data['email'];
$phone = $data['phone'];
$start_date = $data['start_date'];
$end_date = $data['end_date'];
$room_id = $data['roomId'];
$adult_quantity = $data['adultQuantity'];
$children_quantity = $data['childrenQuantity'];
$services = !empty($data['services']) ? $data['services'] : [];
$advance_amount = isset($data['advanceAmount']) && is_numeric($data['advanceAmount']) ? floatval($data['advanceAmount']) : 0;
$paymentMethodId = $data['paymentMethodId'];
$typeId = $data['typeId'];
$status = $data['status'];
$isLocal = "";
$id_category = $data['id_categorys'];
$allwas_amount = $data['mountPending'];
$name = empty($name) ? (isset($data['legal_name']) && !empty($data['legal_name']) ? $data['legal_name'] : "") : $name;
$client_document_type = $data['typeDoctment'];
$discount = isset($data['discount']) ? floatval($data['discount']) : 0;
$amountTotal = floatval($allwas_amount) + floatval($advance_amount);

$birthDate = empty($data['birthDate']) ? null : $data['birthDate'];
$nationality = $data['nationality'];

$reservation = new Reservation();
$cashService = new CashService();

try {
    if (empty($cashService->isCashboxOpen($userId))) {
        $username = $_SESSION["username"] ?? "Usuario";
        throw new Exception("$username por favor abre la caja.");
    }

    if ($allwas_amount < 0 || $advance_amount < 0) {
        throw new Exception("Los montos no pueden ser negativos.");
    }

    if (empty($data['dni'])) throw new Exception("El DNI es obligatorio.");
    if (empty($name)) throw new Exception("El nombre es obligatorio.");
    if (empty($last_name)) throw new Exception("El apellido es obligatorio.");
    // if (empty($data['email'])) throw new Exception("El correo electrónico es obligatorio.");
    // if (empty($data['phone'])) throw new Exception("El teléfono es obligatorio.");
    if (empty($data['start_date'])) throw new Exception("La fecha de inicio es obligatoria.");
    if (empty($data['end_date'])) throw new Exception("La fecha de fin es obligatoria.");
    if (empty($data['roomId'])) throw new Exception("El número de habitación es obligatorio.");
    if (empty($data['status'])) throw new Exception("El estado es obligatorio.");
    if (empty($data['advanceAmount']) || !is_numeric($data['advanceAmount']) || (float)$data['advanceAmount'] <= 0) {
        throw new Exception("El adelanto debe ser un número mayor a cero.");
    }
    if (!isset($adult_quantity) || (int)$adult_quantity < 0) {
        throw new Exception("La cantidad de adultos debe ser un número mayor o igual a cero.");
    }
    if (!isset($children_quantity) || (int)$children_quantity < 0) {
        throw new Exception("La cantidad de niños debe ser un número mayor o igual a cero.");
    }
    $startDateObj = new DateTime($start_date);
    $endDateObj = new DateTime($end_date);
    if ($startDateObj > $endDateObj) {
        throw new Exception("La fecha de inicio no puede ser posterior a la fecha de fin.");
    }
    if ($advance_amount > $amountTotal) {
        throw new Exception("El monto adelantado no puede ser mayor al monto total.");
    }
    if ($discount > $amountTotal) {
        throw new Exception("El descuento no puede ser mayor que el monto total.");
    }
    $discount = is_numeric($discount) && $discount >= 0 ? floatval($discount) : 0.0;
    $startDateObj = new DateTime($start_date);
    $endDateObj = new DateTime($end_date);
    $interval = $startDateObj->diff($endDateObj);
    $days = $interval->days;
    $amountAfterDiscount = $amountTotal;
    if ($advance_amount < $amountAfterDiscount * 0.5) {
        throw new Exception("El monto adelantado debe ser mayor al 50% del monto a pagar");
    }
    $discount = $discount * $days;

    // Obtener la información de la habitación
    $resultado = $reservation->getRoomById($room_id);

    // Validar si el adelanto (advanceAmount) está presente y no vacío, y asignarlo
    $advance_amount = isset($data['advanceAmount']) && !empty($data['advanceAmount']) ? (int) $data['advanceAmount'] : 0;

    if ($resultado['status'] && !empty($resultado['data'])) {
        // Obtener los datos de la habitación
        $romBD = $resultado['data'];
        // Obtener el precio de la habitación formateado
        $amount = number_format($romBD['price'], 2);

        // Calcular el 50% del precio de la habitación
        $expected_minimum_advance = ($romBD['price'] - $discount) * $days * 0.5;

        // Validar que el adelanto sea mayor o igual al 50% del precio de la habitación
        if ($advance_amount < $expected_minimum_advance) {
            throw new Exception("El adelanto debe ser mayor o igual al 50% del monto precio final de la reserva.");
        }
    } else {
        // Si no se encuentra la habitación, lanzar un error
        throw new Exception("La habitación no existe o no está disponible.");
    }

    $id_services = json_encode($services);

    if (!empty($id)) {
        $reservationBD = $reservation->getReservationById($id);
        if ($reservationBD['status']) {
            if (empty($reservationBD['data'])) throw new Exception($reservationBD['msg']);
            $reservationData = $reservationBD['data'];
            if ($start_date !== $reservationData['start_date'] || $end_date !== $reservationData['end_date']) {
                if ($reservation->isOverlappingRecepcions_V2($room_id, $start_date, $end_date)) {
                    echo json_encode(['status' => false, 'auth' => true, 'msg' => 'El rango de fechas desde ' . $start_date . ' hasta ' . $end_date . ' ya está ocupado']);
                    return;
                }
            }
        } else {
            throw new Exception('No se pudo obtener la reserva: ' . $reservationBD['msg']);
        }
    } else {
        if ($reservation->isOverlappingRecepcions_V3($room_id, $start_date, $end_date)) {
            echo json_encode(['status' => false, 'auth' => true, 'msg' => 'El rango de fechas desde ' . $start_date . ' hasta ' . $end_date . ' ya está ocupado']);
            return;
        }
    }


    $client = new Client();
    $response=null;
    if (empty($id)) {
        $resultBD = $client->getClientByDni($dni);

        if (empty($data['client_id']) &&  empty($resultBD['id'])) {
            $result = $client->registerClient('', $name, $last_name, $dni, $client_document_type, $phone, 'PRE', '', '', $email, 1, '', '', false, $birthDate, $nationality);
            $client_id = $result['status'] === true ? $result['id'] : exit(json_encode($result));
        } else {
            $client_id = $data['client_id'];
        }

        if (empty($client_id)) {
            $client_id =  $resultBD['id'];
        }

        $response = $reservation->register_reservation(
            $client_id,
            $start_date,
            $end_date,
            $room_id,
            $adult_quantity,
            $children_quantity,
            $advance_amount,
            $id_services,
            $paymentMethodId,
            $typeId,
            $status,
            $allwas_amount,
            $isLocal,
            $discount,
            $cashboxId
        );
    } else {
        $result = $client->getClientByDni($dni);
        $client_id = $result['status'] === true ? $result['id'] : exit(json_encode($result));
        $response =  $reservation->Update_reservation(
            $id,
            $client_id,
            $start_date,
            $end_date,
            $room_id,
            $adult_quantity,
            $children_quantity,
            $advance_amount,
            $id_services,
            $paymentMethodId,
            $typeId,
            $status,
            $allwas_amount,
            $isLocal
        );
    }
    $reservationId=(int)$response['data'];
    $cashService->updateLodgingAmount($userId, $advance_amount);
    
       $paymentDto = new PaymentDto(null,null,$advance_amount,PayStatus::IN_PROGRESS->value);

        $paymentDescription = "Pago por adelanto reservacion habitación con id: " .$room_id. " del " .
          date('d/m/Y', strtotime($start_date)) . " al " .
          date('d/m/Y', strtotime($end_date));
        $detailDto = new PaymentDetailDto(
            $userId,
            null,
           $paymentDescription,
            floatval($advance_amount),
            intval($paymentMethodId),
            $cashboxId,
            'rental',
            PayStatus::PAID->value
          );
          $dataProvider=new DataProvider();
          $connection=$dataProvider->getConnection();
          $paymentDto->addPaymentDetail($detailDto);
          $paymentDto->setReservationId($reservationId);
          $paymentManager=new PaymentManager(new PaymentService(new PaymentRepository()),new PaymentDetailService(new PaymentDetailRepository()));
          $paymentManager->processPaymentFromDto(0,$paymentDto,$connection);

    echo json_encode($response);
} catch (Exception $e) {
    http_response_code($e->getCode() ?: 500);
    echo json_encode(['status' => false, 'msg' => $e->getMessage()]);
}
