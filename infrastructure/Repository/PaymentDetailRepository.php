<?php

namespace Infrastructure\Repository;

use Domain\Entity\PaymentDetail;
use Infrastructure\Repository\Base\BaseRepository;

class PaymentDetailRepository extends BaseRepository
{
    public function __construct()
    {
        parent::__construct('payment_details', PaymentDetail::class);
    }
    public function findByPaymentId(int $paymentId): array
    {
        $sql = "SELECT * FROM {$this->tableName} WHERE payment_id = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param('i', $paymentId);
        $stmt->execute();

        $result = $stmt->get_result();

        $details = [];
        while ($row = $result->fetch_assoc()) {
            $details[] = $this->mapToEntity($row);
        }

        return $details;
    }
}
