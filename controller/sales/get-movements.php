<?php 
header('Content-Type: application/json');
try {
    // Decodificar el JSON recibido
// get-purchase.php


// Verificar si los parámetros están presentes en la solicitud

$date_init = isset($_GET['start']) ? $_GET['start'] : null;
$date_end = isset($_GET['end']) ? $_GET['end'] : null;

    require_once __DIR__ . '/../../models/model_sales.php';
    $sales = new Sales();

    $response = $sales->get_movemets($date_init, $date_end, $search=null);
    
    if ($response['status']) {
        // Limpiar registros repetidos por 'id_room' y 'id_reception', eligiendo el de mayor 'correlative' y 'series'
        $uniqueSales = [];
        $seenRooms = [];
        $seenReceptions = [];

        foreach ($response['data'] as $sale) {
            // Verificamos si ya existe un registro con el mismo id_room y id_reception
            if (!in_array($sale['room_id'], $seenRooms) && !in_array($sale['id'], $seenReceptions)) {
                $uniqueSales[] = $sale;  // Agregar el primer registro encontrado
                $seenRooms[] = $sale['room_id'];  // Marcar la habitación como vista
                $seenReceptions[] = $sale['id'];  // Marcar la recepción como vista
            } else {
                // Si ya existe, comparar por 'correlative' y 'series' y mantener el de mayor valor
                foreach ($uniqueSales as &$existingSale) {
                    if ($existingSale['room_id'] == $sale['room_id'] && $existingSale['id'] == $sale['id']) {
                        // Si 'correlative' o 'series' son mayores, reemplazar el registro
                        if ($sale['correlative'] > $existingSale['correlative'] || 
                            ($sale['correlative'] == $existingSale['correlative'] && $sale['series'] > $existingSale['series'])) {
                            $existingSale = $sale;
                        }
                    }
                }
            }
        }

        // Devolver la respuesta sin duplicados
        $response['data'] = $uniqueSales;
        echo json_encode($response);
    } else {
        echo json_encode([
            "sEcho" => 1,
            "iTotalRecords" => "0",
            "iTotalDisplayRecords" => "0",
            "aaData" => []
        ]);
    }

} catch (Exception $e) {
    echo json_encode([  
        "error" => true, 
        "message" => $e->getMessage()
    ]);
}

?>


