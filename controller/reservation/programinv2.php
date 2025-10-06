<?php
session_start();
header("Content-Type: application/json");
require_once __DIR__ . '../../../models/model_client.php';
require_once __DIR__ . '/../../models/model_reservation.php';

$json = file_get_contents('php://input');
$data = json_decode($json, true);
$cashboxId = $_SESSION['CASHBOX_ID'] ?? null;
$id = isset($data['id']) ? $data['id'] : null;
$dni = $data['dni'];
$name = $data['name'];
$last_name = $data['last_name'];
$email = $data['email'];
$phone = $data['phone'];
$start_date = $data['start_date'];
$end_date = $data['end_date'];
$room_id = $data['roomId'];
$adult_quantity = $data['adultQuantity'];
$children_quantity = $data['childrenQuantity'];
$services = !empty($data['services']) ? $data['services'] : [];
$advance_amount = $data['advanceAmount'];
$paymentMethodId = $data['paymentMethodId'];
$typeId = $data['typeId'];
$status = $data['status'];
$allwas_amount = $data['mountPending'] ?? 0;
$discount = $data['discount'] ?? 0;
$isLocal = "islocal";
date_default_timezone_set('America/Lima');
$currentDateTime = date("Y-m-d H:i:s");

try {
    if (empty($data['dni'])) throw new Exception("El DNI es obligatorio.");
    if (empty($data['name'])) throw new Exception("El nombre es obligatorio.");
    if (empty($data['last_name'])) throw new Exception("El apellido es obligatorio.");

    if (empty($data['start_date'])) throw new Exception("La fecha de inicio es obligatoria.");
    if (empty($data['end_date'])) throw new Exception("La fecha de fin es obligatoria.");
    if (empty($data['roomId'])) throw new Exception("El número de habitación es obligatorio.");
    $data['status'] = $data['status'] ?? 3;


    $id_services = json_encode($services);

    $reservation = new Reservation();
    if (!empty($id)) {
        $reservationBD = $reservation->getReservationById($id);
        if ($reservationBD['status']) {
            if (empty($reservationBD['data'])) throw new Exception($reservationBD['msg']);
            $reservationData = $reservationBD['data'];
            if ($start_date !== $reservationData['start_date'] || $end_date !== $reservationData['end_date']) {

                if ($reservation->checkRoomOverlap($room_id, $start_date, $end_date, $reservationData['reservation_id'])) {
                    echo json_encode([
                        'status' => false,
                        'auth' => true,
                        'msg' => 'El rango de fechas desde ' . $reservationData['start_date'] .
                            ' hasta ' . $reservationData['end_date'] .
                            ' ya está ocupado para el cliente: ' . $reservationData['name'] . ' ' . $reservationData['last_name']
                    ]);
                    return;
                }
            }
        } else {
            throw new Exception('No se pudo obtener la reserva: ' . $reservationBD['msg']);
        }
    } else {
        if ($reservation->isOverlappingRecepcions_V2($room_id, $start_date, $end_date)) {
            echo json_encode(['status' => false, 'auth' => true, 'msg' => 'El rango de fechas desde ' . $start_date . ' hasta ' . $end_date . ' ya está ocupado']);
            return;
        }
    }

    $client = new Client();

    if (empty($id)) {
        $result = $client->registerClient('', $name, $last_name, $dni, '', $phone, 'PRE', '', '', $email, 1, '', '', false);
        $client_id = $result['status'] === true ? $result['id'] : exit(json_encode($result));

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
            $cashboxId
        );
    } else {
        $result = $client->getClientByDni($dni);
        $client_id = $result['status'] === true ? $result['id'] : exit(json_encode($result));
        $response =  $reservation->Update_reservationRep(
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
            $discount,
            $isLocal
        );
    }

    echo json_encode($response);
} catch (Exception $e) {
    http_response_code($e->getCode() ?: 500);
    echo json_encode(['status' => false, 'msg' => $e->getMessage()]);
}
