
<?php
// Devuelve la respuesta en formato JSON
header('Content-Type: application/json');

try {
    // Obtener los parámetros de la solicitud
    $year = isset($_GET['year']) ? $_GET['year'] : null;
    $month = isset($_GET['month']) ? $_GET['month'] : null;
    $day = isset($_GET['day']) ? $_GET['day'] : null;
    $typeInvoiced = isset($_GET['type']) ? $_GET['type'] : null;
    $fullDate = isset($_GET['fullDate']) ? $_GET['fullDate'] : null;
    $action = isset($_GET['action']) ? $_GET['action'] : null;

    // Incluir el modelo de ventas
    require_once __DIR__ . '../../../models/model_room.php';
    $room = new Room();
    require_once __DIR__.'../../../models/model_client.php';
    $client = new Client();
    require_once __DIR__ . '../../../models/model_sales.php';
    $sale = new Sales();

    require_once __DIR__ . '../../../models/model_expenses.php';
    $expense = new Expense();
    
    
    // Acciones basadas en el parámetro "action"
        switch ($action) {
            case 'reservation_alls':
               $response =$expense->reservationsByDays($fullDate);
            break;

            case 'confirmedCount':
               $response =$expense->getReservationsByDate($fullDate);
            break;

            case 'exits_rooms':
               $response =$expense->getRoomCheckoutsByDate($fullDate);
            break;

            case 'income_money':
            $response =$sale->getSalesIncomeByDate($fullDate);

            break;

            case 'rooms_satus':
               $response =$room->getRoomStateCounts();
               $response['unconfirmed']=$room->countUnconfirmedReservations();

            break;
            case 'top_products':
               $response = $expense->getTop4BestSellingProductsByDate($fullDate);

            break;
            case 'top_services':
                $response = $expense->getTop4MostConsumedServicesByDate($fullDate);
            break;

            case 'reception':
                $response = $room->get_reservations_for_today("2025-02-06");
            break;

            default:
            // Si la acción no está definida, devolver un mensaje de error
           // echo json_encode(['status' => false, 'msg' => 'Invalid action']);
            exit();
        }

    // Prepara la respuesta final
    $result = ['status' => true, 'data' => $response];
    
    // Envía la respuesta como JSON
    echo json_encode($result);
    
} catch (Exception $e) {
    // Manejar excepciones y devolver un mensaje de error
   // echo json_encode(['status' => false, 'msg' => 'Error: ' . $e->getMessage()]);
}
?>