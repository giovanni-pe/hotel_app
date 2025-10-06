<?php

use Domain\Constant\HotelFees;
use Service\Services\ServiceService;
use Infrastructure\Repository\ServiceRepository;

session_start();
header('Content-Type: application/json');
date_default_timezone_set('America/Lima');
require_once __DIR__ . '/../../vendor/autoload.php';

try {
    if(!isset($_SESSION['username']) )throw new Exception('Session expired or not logged in');
    setcookie("activo", 1, time() + 3600);
    $servicesService = new ServiceService(new ServiceRepository());
    $ChekinLateCheckout = $servicesService->getServiceById(HotelFees::EARLY_CHECKIN_LATE_CHECKOUT_ID);
    if (!$ChekinLateCheckout) throw new Exception('Servicio no encontrado, por favor contactese con soporte');
    echo json_encode(['status' => true, 'msg' => 'Servicio encontrado', 'data' => $ChekinLateCheckout]);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['status' => false, 'msg' => $e->getMessage()]);
}
