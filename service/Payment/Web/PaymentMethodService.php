<?php

namespace Service\Payment\Web;

use Infrastructure\Repository\Web\PaymentMethodRepository;
use Domain\Entity\Web\PaymentMethod;
use Exception;

class PaymentMethodService
{
    private PaymentMethodRepository $paymentMethodRepository;

    public function __construct(PaymentMethodRepository $paymentMethodRepository)
    {
        $this->paymentMethodRepository = $paymentMethodRepository;
    }

    public function getOrCreatePaymentMethod(string $methodName): PaymentMethod
    {
        $paymentMethod = $this->paymentMethodRepository->getPaymentMethodByName($methodName);

        if (!$paymentMethod) {
            $paymentMethod = new PaymentMethod();
            $paymentMethod->set_method_name($methodName);
            $result = $this->paymentMethodRepository->save($paymentMethod);

            if (!$result['status']) {
                throw new Exception("Error creando método de pago: {$methodName}");
            }

            $paymentMethod->set_id($result['data']);
        }

        return $paymentMethod;
    }
    public function getActivePaymentMethods(): array
    {
        return $this->paymentMethodRepository->getActivePaymentMethods();
    }
}
