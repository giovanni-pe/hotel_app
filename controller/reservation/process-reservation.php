<?php
header('Content-Type: application/json');
require_once __DIR__.'/../../models/model_reservation.php';

$id = isset($_GET['id']) ? (int)trim($_GET['id']) : null;
$action = isset($_GET['action']) ? trim($_GET['action']) : null;


try {
    $reservation = new Reservation();
    
    if ($action === 'cancel') {

         $response = $reservation->getReservationById($id);
        http_response_code(200); 
        echo json_encode($response);

    } elseif ($action === 'details') {

        $response = $reservation->getReservationById($id);
        http_response_code(200); 
        echo json_encode($response);

    } elseif ($action === 'edit') {

        $response = $reservation->getReservationById($id);
        http_response_code(200); 
        echo json_encode($response);

    } elseif ($action === 'reschedule') {

        $response = $reservation->getReservationById($id);
        http_response_code(200); 
        echo json_encode($response);

    } elseif ($action === 'confirmation') {
          $response = $reservation->getReservationById($id);
        http_response_code(200); 
        echo json_encode($response);


    } else {
        echo json_encode(['message' => 'No valid action specified', 'id' => $id]);
    }
} catch (Exception $e) {
    http_response_code(500); 
    echo json_encode(['status' => false, 'msg' => $e->getMessage()]);
}
