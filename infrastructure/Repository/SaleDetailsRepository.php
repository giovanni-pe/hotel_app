<?php

namespace Infrastructure\Repository;

use Infrastructure\Repository\Base\BaseRepository;

use Domain\Entity\SaleDetails;
use Exception;

class SaleDetailsRepository extends BaseRepository
{
    public function __construct()
    {
        parent::__construct('sale_details', SaleDetails::class);
    }
    public function findBySaleId(int $saleId): array
    {
        try {
            $sql = "SELECT * FROM {$this->tableName} WHERE sale_id = ?";
            $stmt = $this->db->prepare($sql);
            $stmt->bind_param("i", $saleId);
            $stmt->execute();
            $result = $stmt->get_result();

            $details = [];
            while ($row = $result->fetch_assoc()) {
                $details[] = $this->mapToEntity($row);
            }

            if (empty($details)) {
                return [
                    'status' => false,
                    'auth' => true,
                    'msg' => 'No se encontraron registros',
                    'data' => []
                ];
            }

            return [
                'status' => true,
                'auth' => true,
                'msg' => 'Registros encontrados exitosamente',
                'data' => $details
            ];
        } catch (Exception $e) {
            return [
                'status' => false,
                'auth' => true,
                'msg' => 'Excepción: ' . $e->getMessage(),
                'data' => []
            ];
        }
    }
    public function findPayPendingBySaleId(int $saleId): array
    {
        try {
            $sql = "SELECT * FROM {$this->tableName} WHERE sale_id = ? AND pendingP = 1";
            $stmt = $this->db->prepare($sql);
            $stmt->bind_param("i", $saleId);
            $stmt->execute();
            $result = $stmt->get_result();

            $details = [];
            while ($row = $result->fetch_assoc()) {
                $details[] = $this->mapToEntity($row);
            }

            return [
                'status' => !empty($details),
                'auth' => true,
                'msg' => !empty($details) ? 'Registros encontrados exitosamente' : 'No se encontraron registros',
                'data' => $details
            ];
        } catch (Exception $e) {
            return [
                'status' => false,
                'auth' => true,
                'msg' => 'Excepción: ' . $e->getMessage(),
                'data' => []
            ];
        }
    }
    public function hasDetails(int $saleId): bool
    {
        try {
            $sql = "SELECT 1 FROM {$this->tableName} WHERE sale_id = ? LIMIT 1";
            $stmt = $this->db->prepare($sql);
            $stmt->bind_param("i", $saleId);
            $stmt->execute();
            $result = $stmt->get_result();

            return $result->num_rows > 0;
        } catch (Exception $e) {
            return false;
        }
    }
    public function movePendingToSale(int $fromSaleId, int $toSaleId): array
    {
        try {
            $sql = "UPDATE {$this->tableName}
                SET sale_id = ?
                WHERE sale_id = ? AND pendingP = 1";
            $stmt = $this->db->prepare($sql);
            $stmt->bind_param("ii", $toSaleId, $fromSaleId);
            $stmt->execute();

            return [
                'status'   => true,
                'affected' => $stmt->affected_rows,
                'msg'      => 'Detalles movidos correctamente'
            ];
        } catch (\Exception $e) {
            return ['status' => false, 'msg' => $e->getMessage()];
        }
    }
}
