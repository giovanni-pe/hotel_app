<?php
header('Content-Type: application/json');
require_once __DIR__.'/../../models/model_receptions.php';

// Asegúrate de que el método de la solicitud sea POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Obtén el contenido JSON de la solicitud
    $json = file_get_contents('php://input');

    // Decodifica el JSON a un array asociativo
    $data = json_decode($json, true);

    // Verifica si 'ids' está presente en los datos recibidos
    if (isset($data['ids'])) {
        // Si 'ids' es una cadena, intenta convertirla a un array
        if (is_string($data['ids'])) {
            $ids = json_decode($data['ids'], true); // Decodifica la cadena JSON a un array
        } else {
            $ids = $data['ids']; // Asume que ya es un array
        }

        // Verifica si se obtuvo un array válido
        if (is_array($ids)) {
            $recepcion = new Recepcion();
            $response = $recepcion->get_client_by_reception($ids); // Pasamos el array como parte de un nuevo array asociativo
            echo json_encode($response);

        } else {
            echo "No se recibieron IDs válidos.";
        }
    } else {
        echo "No se recibieron IDs válidos.";
    }
} else {
    echo "Método no permitido.";
}
?>


