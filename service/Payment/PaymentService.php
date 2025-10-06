<?php

namespace Service\Payment;

use Domain\Entity\Payment;
use Exception;
use Infrastructure\Repository\PaymentRepository;

class PaymentService
{
    private PaymentRepository $paymentsRepository;

    public function __construct(
        PaymentRepository $paymentsRepository,
    ) {
        $this->paymentsRepository = $paymentsRepository;
    }

    public function getPaymentsByReservationId(int $id): Payment
    {
        $result = $this->paymentsRepository->findById($id);
        if (!$result instanceof Payment) {
            throw new Exception("Payment with ID {$id} not found.");
        }
        return $result;
    }
    public function savePaymentTransactional(Payment $payment, $connection):array
    {
        return $this->paymentsRepository->saveTransactional($payment, $connection);
    }
    public function getBySaleId(int $saleId): ?Payment
    {
        $PaymentDB=$this->paymentsRepository->findBySaleId($saleId);
        return $PaymentDB;
    }
    public function getByReservationId(int $reservation_id):?Payment{
        $PaymentDB=$this->paymentsRepository->findOneByReservationId($reservation_id);
        return $PaymentDB;
    }
}
