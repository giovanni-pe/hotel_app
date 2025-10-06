<?php

namespace Service\Payment\Web;

use Infrastructure\Repository\Web\PaymentRepository;
use Infrastructure\Repository\Web\PaymentHistoryRepository;
use Domain\Entity\Web\Payment;
use Domain\Entity\Web\PaymentHistory;
use Exception;
use DateTime;

class PaymentService
{
    private PaymentRepository $paymentRepository;

    public function __construct(
        PaymentRepository $paymentRepository,

    ) {
        $this->paymentRepository = $paymentRepository;
    }

    public function createPayment(int $reservationId, int $paymentMethodId, float $amount, string $culqiPaymentToken): int
    {
        try {
            $payment = new Payment();
            $payment->set_reservation_id($reservationId);
            $payment->set_payment_method_id($paymentMethodId);
            $payment->set_amount($amount);
            $payment->set_payment_date((new DateTime())->format('Y-m-d H:i:s'));
            $payment->set_payment_status(0);  // Pending
            $payment->set_culqi_payment_token($culqiPaymentToken);

            $result = $this->paymentRepository->save($payment);

            if (!$result['status']) {
                throw new Exception("Error creating payment. Please verify the data and try again.");
            }

            return $result['data'];
        } catch (Exception $e) {
            throw new Exception("Error al crear el pago: " . $e->getMessage(), $e->getCode());
        }
    }

    /**
     * Actualiza el estado de un pago.
     */
    public function updatePaymentStatus(int $paymentId, int $paymentStatus): void
    {
        try {
            $payment = $this->paymentRepository->findById($paymentId);

            if (!$payment instanceof Payment) {
                throw new Exception("Payment with ID {$paymentId} not found.");
            }

            $payment->set_payment_status($paymentStatus);
            $payment->set_updated_at((new DateTime())->format('Y-m-d H:i:s'));

            $result = $this->paymentRepository->save($payment);

            if (!$result['status']) {
                throw new Exception("Error updating payment status.");
            }
        } catch (Exception $e) {
            throw new Exception("Error al actualizar el estado del pago: " . $e->getMessage(), $e->getCode());
        }
    }
    public function updatePayment(Payment $payment): void
    {
        try {
            $payment->set_updated_at((new DateTime())->format('Y-m-d H:i:s'));
            $result = $this->paymentRepository->save($payment);

            if (!$result['status']) {
                throw new Exception("Error updating payment status.");
            }
        } catch (Exception $e) {
            throw new Exception("Error al actualizar el estado del pago: " . $e->getMessage(), $e->getCode());
        }
    }
    /**
     * Retrieves a payment by its ID.
     * @param int $paymentId
     * @return Payment|null
     */
    public function getPaymentById(int $paymentId): ?Payment
    {
        return $this->paymentRepository->findById($paymentId);
    }

    /**
     * Retrieves all payments associated with a reservation.
     * @param int $reservationId
     * @return array
     */
    public function getPaymentsByReservation(int $reservationId): array
    {
        return $this->paymentRepository->getPaymentsByReservation($reservationId);
    }

    /**
     * Retrieves the payment report with pagination.
     * 
     * @param int $start
     * @param int $length
     * @param string|null $search
     * @return array
     */
    public function getPaymentReport(int $start, int $length, ?string $search = null, ?int $paymentStatus = null, ?string $paymentMethod = null, ?string $clientName = null, ?float $amountMin = null, ?float $amountMax = null, ?string $startDate = null, ?string $endDate = null ,  ?string $createdAtStart = null, 
    ?string $createdAtEnd = null): array
    {
        // Llamada al repositorio para obtener los datos con filtros
        $report = $this->paymentRepository->getPaymentReport(
            $start, $length, $search, $paymentStatus, $paymentMethod, 
            $clientName, $amountMin, $amountMax, $startDate, $endDate,$createdAtStart, 
           $createdAtEnd
        );

        // Procesar los resultados para devolverlos en el formato esperado
        return [
            'recordsTotal' => $report['recordsTotal'],
            'recordsFiltered' => $report['recordsFiltered'],
            'data' => $report['data']
        ];
    }
}
