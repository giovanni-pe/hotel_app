<?php
require_once __DIR__ . '/../../vendor/autoload.php';
use Infrastructure\Repository\Web\PaymentHistoryRepository;

header('Content-Type: application/json');

(new class {
    private PaymentHistoryRepository $repository;

    public function __construct()
    {
        $this->repository = new PaymentHistoryRepository();
    }

    public function run(): void
    {
        try {
            if (!isset($_GET['payment_id'])) {
                throw new Exception('Se requiere el ID de pago');
            }

            $paymentId = (int)$_GET['payment_id'];
            $history = $this->repository->getHistoryByPayment($paymentId);

            echo json_encode([
                'status' => true,
                'data' => array_map(function($item) {
                    return [
                        'id' => $item->get_id(),
                        'payment_id' => $item->get_payment_id(),
                        'attempt_status' => $item->get_attempt_status(),
                        'error_details' => $item->get_error_details(),
                        'created_at' => $item->get_created_at()
                    ];
                }, $history)
            ]);

        } catch (Exception $e) {
            echo json_encode([
                'status' => false,
                'error' => $e->getMessage()
            ]);
        }
    }
})->run();