<?php
header("Content-Type: application/json");
require_once __DIR__ . "/../../vendor/autoload.php";
require_once __DIR__ . "/../../service/CourtesyRoom/CourtesyRoomService.php";
use Infrastructure\Repository\CourtesyRoomRepository;
$clientId = isset($_GET['clientId']) ? (int)$_GET['clientId'] : null;
$roomId = isset($_GET['roomId']) ? (int)$_GET['roomId'] : null;
try {
    $courtesyRoomService = new CourtesyRoomService(new CourtesyRoomRepository());
    $response = $courtesyRoomService->listProductsWithCourtesy($clientId, $roomId);
       echo json_encode($response);
} catch (Exception $e) {
    echo "Error: " . $e->getMessage();
    exit;
}


