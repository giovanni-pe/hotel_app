<?php

namespace Service\Payment;

use Domain\Entity\Payment;
use Domain\Entity\PaymentDetail;
use Exception;
use Infrastructure\Repository\PaymentDetailRepository;


class PaymentDetailService
{
    private PaymentDetailRepository $paymentsRepository;

    public function __construct(
        PaymentDetailRepository  $paymentsRepository,
    ) {
        $this->paymentsRepository = $paymentsRepository;
    }


    public function savePaymentDetailTransactional(PaymentDetail $paymentDetail, $connection): array
    {
        return $this->paymentsRepository->saveTransactional($paymentDetail, $connection);
    }

    public function findByPaymentId(int $paymentId): array
    {
        $details = $this->paymentsRepository->findByPaymentId($paymentId);
        return !empty($details) ? $details : throw new \Exception("El pago ID {$paymentId} no tiene detalles.");
    }
}
