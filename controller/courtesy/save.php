<?php
header("Content-Type: application/json");
require_once __DIR__ . "/../../vendor/autoload.php";
require_once __DIR__ . "/../../service/CourtesyRoom/CourtesyRoomService.php";
use Domain\Entity\CourtesyRoom;
use Infrastructure\Repository\CourtesyRoomRepository;

$rawData = file_get_contents("php://input");

// Decodificar el JSON a un array asociativo
$data = json_decode($rawData, true);
$clientId = $data['client_id'];
$roomId = $data['room_id'];
$receptionId = $data['reception_id'];
$selectedProducts = $data['products'] ?? [];

try {
    if (empty($clientId) || !is_numeric($clientId)) 
        throw new Exception("El identificador del cliente es inválido o está vacío.");
    if (empty($roomId) || !is_numeric($roomId)) 
        throw new Exception("El identificador de la habitación es inválido o está vacío.");
    if (empty($receptionId) || !is_numeric($receptionId)) 
        throw new Exception("El identificador de la recepción es inválido o está vacío.");
    // Validar que al menos un producto esté seleccionado con status = 1
    $hasSelectedProduct = false;
    foreach ($selectedProducts as $product) {
        if (isset($product['status']) && (int)$product['status'] === 1) {
            $hasSelectedProduct = true;
            break;
        }
    }
    if (!$hasSelectedProduct) 
        throw new Exception("Debe seleccionar al menos un producto de cortesía.");
    
    $courtesyRoomService = new CourtesyRoomService(new CourtesyRoomRepository());
    $result = $courtesyRoomService->processCourtesyProducts($clientId,$receptionId, $roomId, $selectedProducts);
    echo json_encode($result);
} catch (Exception $e) {
    echo json_encode(['success' => false, 'msg' => $e->getMessage()]);
}
