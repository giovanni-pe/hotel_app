<?php

namespace Infrastructure\Repository\Web;

use Infrastructure\Repository\Base\BaseRepository;
use Domain\Entity\Web\Payment;

class PaymentRepository extends BaseRepository
{
    public function __construct()
    {
        parent::__construct('payments', Payment::class);
    }

    public function getPaymentsByReservation(int $reservation_id): array
    {
        $sql = "SELECT * FROM {$this->tableName} WHERE reservation_id = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param("i", $reservation_id);
        $stmt->execute();
        $result = $stmt->get_result();

        $payments = [];
        while ($row = $result->fetch_assoc()) {
            $payments[] = $this->mapToEntity($row);  
        }
        return $payments;
    }

    public function getPaymentStatus(int $payment_id): ?int
    {
        $sql = "SELECT payment_status FROM {$this->tableName} WHERE id = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param("i", $payment_id);
        $stmt->execute();
        $stmt->bind_result($payment_status);
        $stmt->fetch();
        return $payment_status ?? null;
    }
     /**
     * Fetches a report with reservation, payment, payment_method information with pagination.
     *
     * @param int $start Start index for pagination.
     * @param int $length Number of records per page.
     * @param string|null $search Search term (optional).
     * ...
     * @return array An array containing the report data and total records.
     */
    public function getPaymentReport(
        int $start, 
        int $length, 
        ?string $search = null, 
        ?int $paymentStatus = null, 
        ?string $paymentMethod = null, 
        ?string $clientName = null, 
        ?float $amountMin = null, 
        ?float $amountMax = null, 
        ?string $startDate = null, 
        ?string $endDate = null,
        ?string $createdAtStart = null, 
        ?string $createdAtEnd = null   
    ): array {
        $sql = "SELECT 
                    p.id AS payment_id,
                    r.id AS reservation_id,
                    r.start_date AS check_in_date,
                    r.end_date AS check_out_date,
                    pm.method_name AS payment_method,
                    p.amount,
                    p.payment_status,
                    p.created_at as reservation_date,
                    c.name AS client_name,
                    c.last_name AS client_last_name,
                    c.email AS client_email
                FROM payments p
                JOIN reservations r ON r.id = p.reservation_id
                JOIN payment_methods pm ON pm.id = p.payment_method_id
                LEFT JOIN clients c ON r.client_id = c.id
                ";
        
        $conditions = [];
        $params = [];
        $paramTypes = '';
        if ($search) {
            $searchTerm = '%' . $search . '%';
            $conditions[] = "(r.id LIKE ? OR pm.method_name LIKE ? OR p.amount LIKE ? OR c.name LIKE ? OR c.last_name LIKE ? OR c.email LIKE ?)";
            array_push($params, $searchTerm, $searchTerm, $searchTerm, $searchTerm, $searchTerm, $searchTerm);
            $paramTypes .= 'ssssss';
        }
        if ($paymentStatus !== null) {
            $conditions[] = "p.payment_status = ?";
            $params[] = $paymentStatus;
            $paramTypes .= 'i';
        }
        if ($paymentMethod) {
            $conditions[] = "pm.method_name LIKE ?";
            $params[] = '%' . $paymentMethod . '%';
            $paramTypes .= 's';
        }
        if ($clientName) {
            $conditions[] = "(c.name LIKE ? OR c.last_name LIKE ?)";
            array_push($params, '%' . $clientName . '%', '%' . $clientName . '%');
            $paramTypes .= 'ss';
        }
        if ($amountMin !== null) {
            $conditions[] = "p.amount >= ?";
            $params[] = $amountMin;
            $paramTypes .= 'd';
        }
    
        if ($amountMax !== null) {
            $conditions[] = "p.amount <= ?";
            $params[] = $amountMax;
            $paramTypes .= 'd';
        }
        if ($startDate) {
            $conditions[] = "r.start_date >= ?";
            $params[] = $startDate;
            $paramTypes .= 's';
        }
    
        if ($endDate) {
            $conditions[] = "r.end_date <= ?";
            $params[] = $endDate;
            $paramTypes .= 's';
        }
        if ($createdAtStart) {
            $conditions[] = "p.created_at >= ?";
            $params[] = $createdAtStart;
            $paramTypes .= 's';
        }
    
        if ($createdAtEnd) {
            $conditions[] = "p.created_at <= ?";
            $params[] = $createdAtEnd;
            $paramTypes .= 's';
        }
        if (!empty($conditions)) {
            $sql .= " WHERE " . implode(" AND ", $conditions);
        }
    
        $paramsTotal = $params;
        $paramTypesTotal = $paramTypes;
        $sql .= " ORDER BY p.created_at DESC";
        $sql .= " LIMIT ? OFFSET ?";
        array_push($params, $length, $start);
        $paramTypes .= 'ii';
        $stmt = $this->db->prepare($sql);
        if (count($params) !== substr_count($sql, '?')) {
            throw new \Exception("Número de parámetros no coincide con el número de placeholders.");
        }
    
        $stmt->bind_param($paramTypes, ...$params);
        $stmt->execute();
        $result = $stmt->get_result();
    
        $data = [];
        while ($row = $result->fetch_assoc()) {
            $data[] = $row;
        }
        $sqlTotal = "SELECT COUNT(*) AS total
                     FROM payments p
                     JOIN reservations r ON r.id = p.reservation_id
                     JOIN payment_methods pm ON pm.id = p.payment_method_id
                     LEFT JOIN clients c ON r.client_id = c.id
                     ";
    
        if (!empty($conditions)) {
            $sqlTotal .= " WHERE " . implode(" AND ", $conditions);
        }
    
        $stmtTotal = $this->db->prepare($sqlTotal);
        if (count($paramsTotal) !== substr_count($sqlTotal, '?')) {
            throw new \Exception("Número de parámetros no coincide en la consulta total.");
        }
    
        if (count($paramsTotal) > 0) {
            $stmtTotal->bind_param($paramTypesTotal, ...$paramsTotal);
        }
    
        $stmtTotal->execute();
        $totalResult = $stmtTotal->get_result()->fetch_assoc();
    
        return [
            'data' => $data,
            'recordsTotal' => $totalResult['total'],
            'recordsFiltered' => $totalResult['total']
        ];
    } 
}
