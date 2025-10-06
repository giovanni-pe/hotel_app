<?php
session_start();
header('Content-Type: application/json');
date_default_timezone_set('America/Lima');
require_once __DIR__ . "/../../vendor/autoload.php";
use Infrastructure\Repository\SaleRepository;
use Infrastructure\Repository\SaleDetailsRepository;

try {
    if (!isset($_SESSION['username'])) {
        throw new Exception('User not logged in');
    }
    $idUser = $_SESSION["iduser"] ?? null;
    if (is_null($idUser)) {
        throw new Exception('Usuario no identificado en la sesión.');
    }

    if (!isset($_GET['id'], $_GET['room_id'], $_GET['id_client'])) {
        echo json_encode(['status' => false, 'msg' => 'Missing parameters']);
        exit;
    }

    $id_reception = filter_var($_GET['id'], FILTER_VALIDATE_INT);
    $id_client    = filter_var($_GET['id_client'], FILTER_VALIDATE_INT);
    $room_id      = filter_var($_GET['room_id'], FILTER_VALIDATE_INT);

    setcookie("activo", 1, time() + 3600);

    $sale_repository = new SaleRepository();
    $sale_db = $sale_repository->findSaleByClientRoomReception($id_client, $room_id, $id_reception);
    if (!$sale_db) {
        throw new Exception('No se encontró venta para esta recepción.');
    }

    if ($sale_db->get_correlative() !== null && $sale_db->get_correlative() != 0) {
        throw new Exception('La venta ya fue procesada');
    }

    $sale_id = (int) $sale_db->get_id();
    $saleDetailsRepository = new SaleDetailsRepository();

    if (!$saleDetailsRepository->hasDetails($sale_id)) {
        echo json_encode([
            'status'   => true,
            'can_exit' => true,
            'msg'      => 'La reserva no tiene detalles, puede salir',
            'data'     => [ 'sale_id' => $sale_id ]
        ]);
        exit;
    }

    echo json_encode([
        'status'   => true,
        'can_exit' => false,
        'msg'      => 'Existen detalles/consumos. Debe pasar por el flujo de pago.',
        'data'     => [ 'sale_id' => $sale_id ]
    ]);
} catch (Exception $e) {
    echo json_encode(['status' => false, 'msg' => $e->getMessage()]);
}
