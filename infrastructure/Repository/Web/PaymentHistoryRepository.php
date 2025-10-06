<?php

namespace Infrastructure\Repository\Web;

use Infrastructure\Repository\Base\BaseRepository;
use Domain\Entity\Web\PaymentHistory;

class PaymentHistoryRepository extends BaseRepository
{
    public function __construct()
    {
        parent::__construct('payment_history', PaymentHistory::class);
    }

    public function getHistoryByPayment(int $payment_id): array
    {
        $sql = "SELECT * FROM {$this->tableName} WHERE payment_id = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param("i", $payment_id);
        $stmt->execute();
        $result = $stmt->get_result();

        $paymentHistory = [];
        while ($row = $result->fetch_assoc()) {
            $paymentHistory[] = $this->mapToEntity($row); 
        }
        return $paymentHistory;
    }

    public function addPaymentHistory(int $payment_id, int $attempt_status, ?string $error_details = null): bool
    {
        $sql = "INSERT INTO {$this->tableName} (payment_id, attempt_status, error_details) VALUES (?, ?, ?)";
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param("iis", $payment_id, $attempt_status, $error_details);
        return $stmt->execute();
    }
}
