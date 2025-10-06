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
        case 'rooms':
            // Obtiene el conteo de habitaciones disponibles y ocupadas
            $response['available'] = $room->getTotalRoomCount(null); // 1 para habitaciones disponibles
            $response['occupied'] = $room->getRrecepcionsCountByStatusOccupied(2); // 2 para habitaciones ocupadas
            break;
        
        case 'client':
            // Aquí puedes agregar la lógica para obtener datos del cliente
            $response['clients'] = $client->getClientCountByStatusNotEqualMinusOne();
            break;
        
        case 'top_sales':
            require_once __DIR__ . '../../../models/model_product.php';
            $product = new Product();
               $response = $product->get_top_selling_products();
            // $response['top_sales'] = $room->getTopSales($year, $month); // Ejemplo
            break;
        
        case 'top_client':
            $response = $sale->getTopClients($fullDate);
            break;
        case 'sales_days':
            $response = $sale->getSalesComparisonByDate($fullDate);
            break;

        case 'bar_expenses':
             $response['expense'] =$expense->getExpensesByYear($year);
             $response['sales'] =$expense->getSalesByYear($year);
            break;

        case 'count_reservation':
             $response =$expense->getReservationsByMonth($month);
           
            break;

        case 'top_services':
            $response =$expense->getClientsByServiceAndMonth($month);
            
            break;

        case 'today_reservation':
            $response =$expense->reservationsToday($fullDate);
            $response[]['total']=$expense->getCountOfUnconfirmedReservations();
            
            break;

        case 'expenses':
          
            if ($month == 1) { $previousMonth = 12;  
                $previousYear = $year - 1;  // Año anterior
            } else {  $previousMonth = $month - 1;
                $previousYear = $year;  // Año actual
            }
            // Llamada a la función
            $response = $expense->getMonthlyExpenses($month, $previousMonth, $previousYear);
            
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
    //echo json_encode(['status' => false, 'msg' => 'Error: ' . $e->getMessage()]);
}
?>