<?php
header("Content-Type: application/json");
require_once __DIR__ . "/../../vendor/autoload.php";
require_once __DIR__ . "/../../service/CourtesyRoom/CourtesyRoomService.php";
use Infrastructure\Repository\CourtesyRoomRepository;
$categoryId = isset($_GET['categoryId']) ? (int)$_GET['categoryId'] : null;
$clientId = isset($_GET['clientId']) ? (int)$_GET['clientId'] : null;
$roomId = isset($_GET['roomId']) ? (int)$_GET['roomId'] : null;
$receptionId = isset($_GET['receptionId']) ? (int)$_GET['receptionId'] : null;

try {
    $courtesyRoomService = new CourtesyRoomService(new CourtesyRoomRepository());
    $response = $courtesyRoomService->getProductsStatusByCategoryAndClientRoom($clientId ,$roomId ,$categoryId,$receptionId);

       echo json_encode($response);
} catch (Exception $e) {
    echo "Error: " . $e->getMessage();
    exit;
}