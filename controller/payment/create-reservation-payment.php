<?php
session_start();
require_once __DIR__ . '/../../vendor/autoload.php';

use Infrastructure\DataProvider\DataProvider;
use Infrastructure\Repository\PaymentDetailRepository;
use Infrastructure\Repository\PaymentRepository;
use UseCase\Reservation\ReprogramReservationPaymentUseCase;
use Infrastructure\Transaction\TransactionManager;
use Service\Cash\CashService;
use Service\Payment\PaymentService;
use Service\Payment\PaymentDetailService;

header('Content-Type: application/json');

if (!isset($_SESSION['username'])) {
    http_response_code(401);
    echo json_encode(['status' => false, 'msg' => 'Acceso no autorizado, sesión requerida.']);
    exit;
}

try {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        http_response_code(405);
        echo json_encode(['status' => false, 'msg' => 'Método no permitido']);
        exit;
    }

    $raw = file_get_contents('php://input');
    $data = json_decode($raw, true);

    $reservationId = intval($data['reservation_id'] ?? 0);
    $payments = $data['payments'] ?? [];

    $currentUserId = $_SESSION['iduser'];
    $cashboxId = $_SESSION['CASHBOX_ID'];

    $useCase = new ReprogramReservationPaymentUseCase(
        new TransactionManager(new DataProvider()),
        new CashService(),
        new PaymentService(new PaymentRepository),
        new PaymentDetailService(new PaymentDetailRepository())
    );

    $result = $useCase->execute($reservationId, $cashboxId, $currentUserId, $payments);

    echo json_encode([
        'status' => true,
        'msg' => 'Pago registrado correctamente.',
        'data' => $result
    ]);
} catch (Throwable $e) {
    http_response_code(400);
    echo json_encode(['status' => false, 'msg' => $e->getMessage()]);
}
