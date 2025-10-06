<?php


namespace Infrastructure\Repository;

use Infrastructure\Repository\Base\BaseRepository;
use Domain\Entity\Sale;
use Infrastructure\Repository\Base\RepositoryException;
use InvalidArgumentException;
use mysqli_result;
use RuntimeException;

class SaleRepository extends BaseRepository
{


    public function __construct()
    {
        parent::__construct('sales', Sale::class);
    }

    public function findSaleByClientRoomReception(int $clientId, int $roomId, int $receptionId): ?Sale
    {
        $sql = "SELECT * FROM {$this->tableName} WHERE id_client = ? AND id_room = ? AND id_reception = ?
        ORDER BY ID DESC LIMIT 1";
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param("iii", $clientId, $roomId, $receptionId);
        $stmt->execute();
        $result = $stmt->get_result();
        if ($row = $result->fetch_assoc()) {
            return $this->mapToEntity($row);
        }
        return null;
    }

    public function findSalesByFilters(?string $startDate = null, ?string $endDate = null, ?string $search = null, ?string $typeDocument = null): array
    {
        $sql = "SELECT 
                    emission_date AS fecha,
                    id_typeReceipt AS documento,
                    id_payment_method AS pago,
                    id_typeReceipt AS doc_relacionado,
                    sales.id_client AS ruc_dni,
                    clients.name AS razon_social,
                    totalExemptOperations AS exonerada,
                    totalTaxedOperations AS gravada,
                    totalUnaffectedOperations AS inafecta,
                    total_igv AS igv,
                    (subtotal + total_igv) AS importe
                FROM {$this->tableName} AS sales
                INNER JOIN clients ON sales.id_client = clients.id
                WHERE 1=1";

        $params = [];
        $types = "";

        if ($startDate) {
            $sql .= " AND emission_date >= ?";
            $params[] = $startDate;
            $types .= "s";
        }
        if ($endDate) {
            $sql .= " AND emission_date <= ?";
            $params[] = $endDate;
            $types .= "s";
        }
        if ($search) {
            $sql .= " AND sales.id_client LIKE ?";
            $params[] = "%$search%";
            $types .= "s";
        }
        if ($typeDocument) {
            $sql .= " AND id_typeReceipt = ?";
            $params[] = $typeDocument;
            $types .= "s";
        }

        $stmt = $this->db->prepare($sql);
        if (!empty($params)) {
            $stmt->bind_param($types, ...$params);
        }

        $stmt->execute();
        $result = $stmt->get_result();

        $sales = [];
        while ($row = $result->fetch_assoc()) {
            $sales[] = $row;
        }

        return $sales;
    }


    public function getSalesComparisonByDate(string $date): array
    {
        $sql = "
                SELECT 
                    SUM(CASE WHEN DATE(created_at) = ? THEN amount ELSE 0 END) AS sales_selected_day,
                    SUM(CASE WHEN DATE(created_at) = DATE_SUB(?, INTERVAL 1 DAY) THEN amount ELSE 0 END) AS sales_previous_day
                FROM {$this->tableName}
            ";

        $stmt = $this->db->prepare($sql);
        $stmt->bind_param("ss", $date, $date);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($row = $result->fetch_assoc()) {
            return [
                'sales_selected_day' => (float) $row['sales_selected_day'],
                'sales_previous_day' => (float) $row['sales_previous_day'],
                'percentage_change' => $this->calculatePercentageChange($row['sales_selected_day'], $row['sales_previous_day'])
            ];
        }

        return ['sales_selected_day' => 0, 'sales_previous_day' => 0, 'percentage_change' => 0];
    }

    public function findSaleWithClientById(int $saleId)
    {

        $sql = "SELECT s.series_correlative, s.ticket_pdf_url, s.id AS sale_id, s.id_client, 
                        c.name, c.last_name, c.phone, c.email
                FROM {$this->tableName} s
                INNER JOIN clients c ON s.id_client = c.id
                WHERE s.id = ?";

        $stmt = $this->db->prepare($sql);
        if (!$stmt) {
            return [
                'status' => false,
                'msg' => 'Error in preparing the query',
                'data' => null
            ];
        }

        // Bind parameters and execute the statement
        $stmt->bind_param("i", $saleId);
        $stmt->execute();
        $result = $stmt->get_result();

        // Check if data is found
        if ($row = $result->fetch_assoc()) {
            return [
                'status' => true,
                'msg' => 'Sale found successfully',
                'data' => [
                    'sale' => [
                        'series_correlative' => $row['series_correlative'],
                        'ticket_pdf_url' => $row['ticket_pdf_url'],
                        'id_sale' => $row['sale_id'],
                    ],
                    'client' => [
                        'id_client' => $row['id_client'],
                        'name' => $row['name'],
                        'last_name' => $row['last_name'],
                        'phone' => $row['phone'],
                        'email' => $row['email'],
                    ]
                ]
            ];
        } else {
            return [
                'status' => false,
                'msg' => 'Sale not found with the specified ID',
                'data' => null
            ];
        }
    }

    private function calculatePercentageChange($salesToday, $salesYesterday): float
    {
        if ($salesYesterday == 0) {
            return $salesToday > 0 ? 100.0 : 0.0;
        }
        return round((($salesToday - $salesYesterday) / $salesYesterday) * 100, 2);
    }

    public function findSaleByReceptionId(int $receptionId): ?Sale
    {
        $sql = "SELECT * FROM {$this->tableName} WHERE id_reception = ?
        ORDER BY id DESC LIMIT 1";
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param("i", $receptionId);
        $stmt->execute();
        $result = $stmt->get_result();
        if ($row = $result->fetch_assoc()) {
            return $this->mapToEntity($row);
        }
        return null;
    }
    public function findBySeriesAndCorrelative(string $series, string $correlative): ?Sale
    {
        $series = strtoupper(trim($series));
        $digits = preg_replace('/\D+/', '', $correlative);
        if ($digits === '') {
            throw new InvalidArgumentException('Correlativo inválido.');
        }
        $correlativeNorm = str_pad($digits, 8, '0', STR_PAD_LEFT);

        $sql  = "SELECT * FROM {$this->tableName} WHERE series = ? AND correlative = ? LIMIT 1";
        $stmt = $this->db->prepare($sql);

        try {
            if (!$stmt->bind_param('ss', $series, $correlativeNorm)) throw RepositoryException::bind($stmt);
            if (!$stmt->execute())                                   throw RepositoryException::execute($stmt);

            $result = $stmt->get_result();
            if (!$result) throw RepositoryException::result($stmt);

            $row = $result->fetch_assoc();
            return $row ? $this->mapToEntity($row) : null;
        } finally {
            if (isset($result) && $result instanceof mysqli_result) $result->free();
            $stmt->close();
        }
    }
}
