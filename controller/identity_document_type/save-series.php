<?php
// Establecer el tipo de contenido a JSON
header('Content-Type: application/json');

try {
    // Obtener la entrada JSON
    $input = file_get_contents('php://input');

    // Decodificar el JSON a un array asociativo
    $data = json_decode($input, true);

    // Verificar si se decodificó correctamente
    if (json_last_error() !== JSON_ERROR_NONE) {
        throw new Exception('Invalid JSON format');
    }

 if (empty($data['series'])) {
        throw new Exception('Missing required field: series');
    }

    // Validar si 'correlative' está presente
    if (empty($data['correlative'])) {
        throw new Exception('Missing required field: correlative');
    }

    // Guardar los demás valores en variables
    $code = $data['code'] ?? null; // Usar null si no está definido
    $description = $data['description'] ?? null; // Usar null si no está definido
    $id = $data['id'] ?? null; // Usar null si no está definido
    $series_id = $data['series_id'] ?? null; // Usar null si no está definido

     require_once __DIR__ . '../../../models/model_identity_document_type.php';
     $model = new IdentityDocumentType();

     if(empty($series_id)){
         $response= $model->save_series($id, $data['series'], $data['correlative'], null, null, $description);
     }else{
         $response= $model->update_series($series_id,$id, $data['series'], $data['correlative'], null, null, null,  1);
     }
    


    echo json_encode($response);
    http_response_code(200); // Código de respuesta 200 OK

} catch (Exception $e) {
    // Manejar excepciones y enviar un mensaje de error
    echo json_encode(['status' => false, 'error' => $e->getMessage()]);
    http_response_code(400); // Código de respuesta 400 Bad Request
}
?>
