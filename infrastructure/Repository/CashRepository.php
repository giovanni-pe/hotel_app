<?php

namespace Infrastructure\Repository;

use Domain\Entity\Cash;
use Infrastructure\Repository\Base\BaseRepository;
use Exception;

class CashRepository extends BaseRepository
{
    public function __construct()
    {
        parent::__construct('cash', Cash::class);
    }
    public function updateLodgingAmountTransactional($id_user, $newLodgingAmount, $connection)
    {
        try {
            $sql = "UPDATE cash SET lodging_amount = lodging_amount + ? WHERE cash_user = ? AND closing_date IS NULL AND closing_time IS NULL";

            $stmt = $connection->prepare($sql);
            $stmt->bind_param("di", $newLodgingAmount, $id_user);

            if ($stmt->execute()) {
                return ['status' => true, 'auth' => true, 'msg' => 'Operacion completada correctamente', 'data' => ''];
            } else {
                return ['status' => false, 'auth' => true, 'msg' => 'Error en la ejecución de la consulta: ' . $stmt->error, 'data' => ''];
            }
        } catch (Exception $e) {
            return ['status' => false, 'auth' => true, 'msg' => 'Error: ' . $e->getMessage(), 'data' => ''];
        }
    }

    public function updateSalesAmountRoomTransactional($id_user, $totalAmount, $connection)
    {
        try {
            $sql = "UPDATE cash SET sales_amount = sales_amount + ? WHERE cash_user = ? AND closing_date IS NULL AND closing_time IS NULL";

            $stmt = $connection->prepare($sql);
            $stmt->bind_param("di", $totalAmount, $id_user);

            if ($stmt->execute()) {
                return ['status' => true, 'auth' => true, 'msg' => 'Operacion completada correctamente', 'data' => ''];
            } else {
                return ['status' => false, 'auth' => true, 'msg' => 'Error en la ejecución de la consulta: ' . $stmt->error, 'data' => ''];
            }
        } catch (Exception $e) {
            return ['status' => false, 'auth' => true, 'msg' => 'Error: ' . $e->getMessage(), 'data' => ''];
        }
    }



    public function checkCashboxState($id_user)
    {
        $sql = "SELECT state FROM cash WHERE cash_user = ? AND closing_date IS NULL AND closing_time IS NULL";

        $stmt = $this->db->prepare($sql);
        $stmt->bind_param("i", $id_user);

        if ($stmt->execute()) {
            $result = $stmt->get_result();
            $row = $result->fetch_assoc();

            if ($row) {
                return $row['state'];
            } else {
                return null;
            }
        } else {
            return null;
        }
    }
}
