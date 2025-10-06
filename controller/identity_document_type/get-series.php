<?php
// Establecer el tipo de contenido a JSON
header('Content-Type: application/json');
try {
    // Obtener el ID de la URL
     require_once __DIR__ . '../../../models/model_identity_document_type.php';
     $model = new IdentityDocumentType();

      $responseData= $model->get_series_with_document_types();
    

    echo json_encode($responseData);
    http_response_code(200); // Código de respuesta 200 OK

} catch (Exception $e) {
    // Manejar excepciones y enviar un mensaje de error
    echo json_encode(['error' => $e->getMessage()]);
    http_response_code(400); // Código de respuesta 400 Bad Request
}
?>
