<?php

namespace Infrastructure\Repository\Web;

use Infrastructure\Repository\Base\BaseRepository;
use Domain\Entity\Web\PaymentMethod;

class PaymentMethodRepository extends BaseRepository
{
    public function __construct()
    {
        parent::__construct('payment_methods', PaymentMethod::class);
    }
    public function getPaymentMethodByName(string $method_name): ?PaymentMethod
    {
        $sql = "SELECT * FROM {$this->tableName} WHERE method_name = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param("s", $method_name);
        $stmt->execute();
        $result = $stmt->get_result();

        $row = $result->fetch_assoc();
        return $row ? $this->mapToEntity($row) : null;  
    }

    public function getActivePaymentMethods(): array
    {
        $sql = "SELECT * FROM {$this->tableName} WHERE status = 1";
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        $result = $stmt->get_result();

        $paymentMethods = [];
        while ($row = $result->fetch_assoc()) {
            $paymentMethods[] = $this->mapToEntity($row); 
        }
        return $paymentMethods;
    }
}
