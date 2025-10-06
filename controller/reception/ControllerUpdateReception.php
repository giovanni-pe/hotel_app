<?php
require_once __DIR__ . '../../../models/model_receptions.php';
require_once __DIR__ . '../../../models/model_reservation.php';
require_once __DIR__ . '../../../models/model_cash.php';
session_start();
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
  if (isset($_SESSION['username'])) {
    setcookie("activo", 1, time() + 3600);

    $json_data = json_decode($_POST["data"], true);
    // valores generales:
    $id_client = isset($json_data["id_client"]) ? $json_data["id_client"] : null;
    $id_room = isset($json_data["id_room"]) ? $json_data["id_room"] : null;
    $id_reception = isset($json_data["id_reception"]) ? $json_data["id_reception"] : null;
    $isLocal =  isset($json_data["isLocal"]) ? $json_data["isLocal"] : null;
    $sales = isset($json_data["sales"]) ? $json_data["sales"] : [];

    $start_date = isset($json_data["start_date"]) ? $json_data["start_date"] : null;
    $end_date = isset($json_data["end_date"]) ? $json_data["end_date"] : null;
    //valores predetenminados 
    $id_user = $_SESSION["iduser"];
    $description = 'Hospedaje';
    $status = 3; //Establecer reserve en limpieza
    date_default_timezone_set('America/Lima');
    $dateCurrent = new DateTime('now');
    $time = $dateCurrent->format('H:i:s');

    //VERIFICAR CAJA IS oPEN
    $cashbox = new Cash();
    $isOpenChash = $cashbox->checkCashboxState($id_user);
    if (is_null($isOpenChash) || $isOpenChash != 'open') throw new Exception('Caja no esta aperturado.');

    $recepcion = new Recepcion();
    $response = $recepcion->updateRecepcionByStatus($id_reception, $status, $id_client, $id_room);
    if (!$response['status'])    throw new Exception("Reception update failed: " . $response['msg']);

    $reservation = new Reservation();
    if ($reservation->reservationExists($id_room, $start_date, $end_date, $id_client)) {

      $reservationId = $reservation->getReservationByRoomAndClientAndDates($id_room, $start_date, $end_date, $id_client);
      if (empty($reservationId))   throw new Exception("Reception not fountd: " . $response['msg']);

      $status = 0;
      $updateStatusResponse = $reservation->updateReservationStatus($status, $reservationId);
      if (!$updateStatusResponse['status'])  throw new Exception("Failed to update reservation status: " . $updateStatusResponse['msg']);
    }

    $roomStateResponse = $recepcion->changeRoomStateById($id_room, 3);
    if (!$roomStateResponse['status'])   throw new Exception("Failed to update room state: " . $roomStateResponse['msg']);


    // if (!empty($sales)) {
    //   require_once __DIR__ . '../../../models/model_sales.php';
    //   $sale = new Sales();
    //   try {

    //     foreach ($sales as $item) {

    //       $response = $sale->updateSale($item['id_sales'], $id_client, $id_room, $id_user, $item["id_product"] ?? null, $id_reception, $item["id_service"] ?? null, $item["amount"], $item["quantity"], $description, $item["pendingP"], $time, $photo = '', $item["isPaid"]);
    //     }
    //     echo json_encode($response);
    //   } catch (Exception $e) {

    //     echo json_encode(['status' => false, 'auth' => false, 'msg' => 'Error al insertar en la base de datos: ' . $e->getMessage()]);
    //   }
    // } else {
    //   echo json_encode($response);
    // }
    echo json_encode($response);
  } else {
    $response = array('status' => false, 'auth' => false, 'msg' => 'No Autorizado', 'data' => '');
    echo json_encode($response);
    return;
  }
} else {
  $response = array('status' => false, 'auth' => false, 'msg' => 'SOLO SE PUEDE POST.', 'data' => '', 'tipo' => 'alert-danger');
  echo json_encode($response);
}
//listo
