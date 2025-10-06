<?php

namespace Infrastructure\Repository;

use Domain\Entity\Payment;
use Infrastructure\Repository\Base\BaseRepository;

class PaymentRepository extends BaseRepository
{
    public function __construct()
    {
        parent::__construct('payment', Payment::class);
    }



    public function findBySaleId(int $saleId): ?Payment
    {
        $sql = "SELECT * FROM {$this->tableName} WHERE sales_id = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param('i', $saleId);
        $stmt->execute();
        $result = $stmt->get_result();
        if ($row = $result->fetch_assoc()) {
            return $this->mapToEntity($row);
        }
        return null;
    }
    public function findOneByReservationId(int $reservationId): ?Payment
    {
        $sql = "SELECT * FROM {$this->tableName} WHERE reservation_id = ? LIMIT 1";
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param('i', $reservationId);
        $stmt->execute();

        $result = $stmt->get_result();
        if ($row = $result->fetch_assoc()) {
            return $this->mapToEntity($row);
        }

        return null;
    }
}
