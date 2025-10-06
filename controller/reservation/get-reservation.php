<?php
header("Content-Type: application/json");
   try{
  
    $page = isset($_GET['page']) ? (int)$_GET['page'] : 1; 
    $size = isset($_GET['size']) ? (int)$_GET['size'] : 10; 
    $search = isset($_GET['search']) ? trim($_GET['search']) : ''; 
    $start_date = isset($_GET['start_date']) ? trim($_GET['start_date']) : null; 
    $end_date = isset($_GET['end_date']) ? trim($_GET['end_date']) : null;

    $year = isset($_GET['year']) ? (int)trim($_GET['year']) : null;
    $month = isset($_GET['month']) ? (int)trim($_GET['month']) : null;
    if ($month < 1 || $month > 12)  throw new Exception('El mes debe estar entre 1 y 12.');
    
    require_once __DIR__.'/../../models/model_reservation.php';
   $reservation = new Reservation();
    $consulta=$reservation->list_reservations_by_month_year($month, $year,$page,$size);
    $consulta['size'] = $size;
    $consulta['page'] =$page;
    $total = $reservation->totalAlls($month, $year, $page, $size);
    if (is_array($total))  $consulta['total'] = $total['total'] ?? 0; // Asegúrate de que 'total' esté definido
    else  $consulta['total'] = $total;
    
   echo json_encode($consulta);
          
} catch (Exception $e) {
  http_response_code($e->getCode() ?: 500);
    echo json_encode(['status' => false, 'msg' => $e->getMessage()]);
}

?>