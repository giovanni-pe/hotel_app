<?php

namespace Service\Payment;

use Domain\Entity\Payment;
use Domain\Entity\PaymentDetail;
use Exception;

class PaymentManager
{
    private PaymentService $paymentService;
    private PaymentDetailService $paymentDetailService;
    

    public function __construct(
        PaymentService $paymentService,
        PaymentDetailService $paymentDetailService
    ) {
        $this->paymentService = $paymentService;
        $this->paymentDetailService = $paymentDetailService;
    }


    public function preparePaymentEntities(PaymentDto $paymentDto): array
    {

        if (empty($paymentDto->getPaymentDetails())) throw new Exception("No hay detalles de pago para procesar");

        $calculatedTotal = 0;
        foreach ($paymentDto->getPaymentDetails() as $detailDto) $calculatedTotal += $detailDto->getAmount();

        if (abs($calculatedTotal - $paymentDto->getTotal()) > 0.01) $paymentDto->setTotal($calculatedTotal);
        $payment=null;
        if ($paymentDto->getSalesId() != null) {
            $payment = $this->paymentService->getBySaleId($paymentDto->getSalesId());
        }
        if($paymentDto->getReservationId()!=null){
          $payment=$this->paymentService->getByReservationId($paymentDto->getReservationId());
        }
        if ($payment === null) $payment = new Payment();

        $payment->set_total($payment->get_total() + $paymentDto->getTotal());
        $payment->set_status($paymentDto->getStatus());
       if($paymentDto->getReservationId()!=null){
          $payment->set_reservation_id($paymentDto->getReservationId());
        }

        $details = [];
        foreach ($paymentDto->getPaymentDetails() as $detailDto) {
            $detail = new PaymentDetail();
            $detail->set_user_id($detailDto->getUserId());
            $detail->set_description($detailDto->getDescription());
            $detail->set_amount($detailDto->getAmount());
            $detail->set_pay_mode_id($detailDto->getPayModeId());
            $detail->set_point($detailDto->getPoint());
            $detail->set_status($detailDto->getStatus());
            $detail->set_cash_id($detailDto->getCashId());
            $details[] = $detail;
        }

        return ['payment' => $payment, 'details' => $details];
    }


    public function processPaymentEntities($salesId, Payment $payment, array $details, $connection)
    {   
        $salesId= $salesId==0?null: $salesId;
        $payment->set_sales_id($salesId);
        $paymentResult = $this->paymentService->savePaymentTransactional($payment, $connection);
        if (!$paymentResult['status']) throw new Exception("Error al guardar el pago: " . $paymentResult['msg']);


        if (isset($paymentResult['data']) && is_numeric($paymentResult['data'])) $payment->set_id($paymentResult['data']);
        foreach ($details as $detail) {
            $detail->set_payment_id($payment->get_id());
            $detailResult = $this->paymentDetailService->savePaymentDetailTransactional($detail, $connection);
            if (!$detailResult['status']) {
                throw new Exception("Error al guardar el detalle de pago: " . $detailResult['msg']);
            }
        }
    }


    public function processPaymentFromDto(int $salesId, PaymentDto $paymentDto, $connection)
    {

        $entities = $this->preparePaymentEntities($paymentDto);
        $this->processPaymentEntities(
            $salesId,
            $entities['payment'],
            $entities['details'],
            $connection
        );
    }
}
