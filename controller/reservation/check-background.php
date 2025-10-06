<?php
header("Content-Type: application/json");
require_once __DIR__.'/../../models/model_reservation.php';

try {
    $status = isset($_GET['status']) ? (int)$_GET['status'] : 3;
    $reservation = new Reservation();
    date_default_timezone_set('America/Lima');
    $currentDate = date("Y-m-d");

    // Step 1: Get all confirmed reservations affected by the current date //confirmado 1
    $consulta = $reservation->getConfirmedReservationsByStatus(2);
    if ($consulta['status'] === true && !empty($consulta['data'])) {
        $confirmed = $consulta['data'];
        foreach ($confirmed as $reserva) {
            // Step 2: Update confirmed reservations to status 1 (Running)
            if (isDateInRange($reserva['start_date'], $reserva['end_date'])) {
                $status = 1;
                $result = $reservation->updateConfirmedReservationsToRunning($reserva['id'], $status);
                if (!$result['status']) throw new Exception($result['msg']);

                // Step 3: Update rooms associated with running reservations to status 2 (Occupied)
                $roomsUpdated = $reservation->updateRoomsStateByReservationStatus($reserva['room_id'], 2);
                if (!$roomsUpdated['status']) throw new Exception($roomsUpdated['msg']);
            }

            // Step 4: Update past reservations (current date > end_date)
            if (hasCurrentDatePassedEndDate($reserva['end_date'])) {
                $reservationsUpdated = $reservation->updatePastReservations($reserva['id'], 1, 0);
                if (!$reservationsUpdated['status']) throw new Exception($reservationsUpdated['msg']);

                // Step 5: Free rooms from past reservations (status 0 - Free)
                $roomsFreed = $reservation->freeRoomsFromPastReservations(0, $reserva['room_id']);
                if (!$roomsFreed['status']) throw new Exception($roomsFreed['msg']);
                 // 6 : poner a terminado cuando la fecha ya paso
                $status=0;
                $result = $reservation->updateConfirmedReservationsToRunning($reserva['id'], $status);
                if (!$result['status']) throw new Exception($result['msg']);
            }
        }
    }

    echo json_encode($consulta);

} catch (Exception $e) {
    http_response_code($e->getCode() ?: 500);
    echo json_encode(['status' => false, 'msg' => $e->getMessage()]);
}

function isDateInRange($startDate, $endDate) {
    $currentDate = new DateTime(); // Get current date
    $start = new DateTime($startDate); // Convert start date to DateTime
    $end = new DateTime($endDate); // Convert end date to DateTime

    return ($currentDate >= $start && $currentDate <= $end);
}

function hasCurrentDatePassedEndDate($endDate) {
    if ($endDate === null) {
        return false; // Handle null end dates gracefully
    }
    
    $currentDate = new DateTime(); // Get the current date
    $end = new DateTime($endDate); // Convert end date to DateTime

    return $currentDate > $end; // Return true if the current date is greater than end date
}
?>

