<?php

namespace Service\Payment\Web;

use Infrastructure\Repository\Web\PaymentHistoryRepository;
use Domain\Entity\Web\PaymentHistory;
use Exception;
use DateTime;

class PaymentHistoryService
{
    private PaymentHistoryRepository $paymentHistoryRepository;

    public function __construct(PaymentHistoryRepository $paymentHistoryRepository)
    {
        $this->paymentHistoryRepository = $paymentHistoryRepository;
    }

    /**
     * Crea un registro del historial de un pago.
     */
    public function createPaymentHistory(int $paymentId, int $attemptStatus, ?string $errorDetails = null): void
    {
        try {
            $paymentHistory = new PaymentHistory();
            $paymentHistory->set_payment_id($paymentId);
            $paymentHistory->set_attempt_status($attemptStatus);
            $paymentHistory->set_attempt_date((new DateTime())->format('Y-m-d H:i:s'));
            $paymentHistory->set_error_details($errorDetails);

            $result = $this->paymentHistoryRepository->save($paymentHistory);

            if (!$result['status']) {
                throw new Exception("Error creating payment history.");
            }
        } catch (Exception $e) {
            throw new Exception("Error al crear el historial del pago: " . $e->getMessage(), $e->getCode());
        }
    }
}
