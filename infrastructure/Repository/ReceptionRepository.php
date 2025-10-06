<?php

namespace Infrastructure\Repository;

use Domain\Entity\Reception;
use Infrastructure\Repository\Base\BaseRepository;
use RuntimeException;

class ReceptionRepository extends BaseRepository
{
    public function __construct()
    {
        parent::__construct('recepcions', Reception::class);
    }
    public function findProductByName(string $name): ?Reception
    {
        $sql = "SELECT * FROM {$this->tableName} WHERE name = ? ";
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param('s', $name);
        $stmt->execute();
        $result = $stmt->get_result();
        if ($row = $result->fetch_assoc()) {
            return $this->mapToEntity($row);
        }
        return null;
    }

    public function showReceptionDetailById(int $id): ?array
    {
        $sql = "
        SELECT
            recepcions.id AS id_reception,
            recepcions.start_date,
            recepcions.end_date,
            rooms.price                               AS room_price_without_discount,
            IFNULL(recepcions.discount, 0)            AS discount,
            rooms.number,
            rooms.detail,
            categories.name          AS category
        FROM recepcions
        INNER JOIN rooms      ON rooms.id  = recepcions.id_room
        LEFT  JOIN categories ON categories.id = rooms.id_category
        WHERE recepcions.id = ?
       ";

        $stmt = $this->db->prepare($sql);
        if (!$stmt) {
            throw new RuntimeException('Error al preparar la consulta: ' . $this->db->error);
        }

        $stmt->bind_param('i', $id);
        $stmt->execute();

        $result = $stmt->get_result();
        $row    = $result->fetch_assoc();


        $result->free();
        $stmt->close();

        return $row ?: null;
    }
    public function getMinceturReport(?string $startDate = null, ?string $endDate = null): array
    {
        $where = "1=1";
        $params = [];
        $types = "";

        if ($startDate) {
            $where .= " AND r.start_date >= ?";
            $params[] = $startDate;
            $types .= "s";
        }

        if ($endDate) {
            $where .= " AND r.start_date <= ?";
            $params[] = $endDate;
            $types .= "s";
        }

        $sql = "
        -- TITULAR
        SELECT 
            r.id AS recepcion_id,
            c.id AS cliente_id,
            CONCAT(c.name, ' ', c.last_name) AS nombre_completo,
            CASE c.code
                WHEN '1' THEN 'DNI'
                WHEN '4' THEN 'CE'
                WHEN '6' THEN 'RUC'
                WHEN '7' THEN 'Pasaporte'
                ELSE 'Otro'
            END AS tipo_documento,
            c.dni AS numero_documento,
            c.birthdate,
            c.nationality AS nacionalidad,
            r.start_date AS fecha_ingreso,
            r.end_date AS fecha_salida,
            r.time AS hora_ingreso,
            'Titular' AS tipo_cliente,
            c.address,
            c.email,
            c.phone,
            ro.name AS nombre_habitacion,
            ro.number AS numero_habitacion,
            ro.floor AS piso,
            ro.price AS precio_habitacion,
            ro.detail AS detalle_habitacion
        FROM recepcions r
        JOIN clients c ON r.id_client = c.id
        LEFT JOIN rooms ro ON r.id_room = ro.id
        WHERE $where

        UNION ALL

        -- ACOMPAÑANTES
        SELECT 
            r.id AS recepcion_id,
            c.id AS cliente_id,
            CONCAT(c.name, ' ', c.last_name) AS nombre_completo,
            CASE c.code
                WHEN '1' THEN 'DNI'
                WHEN '4' THEN 'CE'
                WHEN '6' THEN 'RUC'
                WHEN '7' THEN 'Pasaporte'
                ELSE 'Otro'
            END AS tipo_documento,
            c.dni AS numero_documento,
            c.birthdate,
            c.origin AS nacionalidad,
            r.start_date AS fecha_ingreso,
            r.end_date AS fecha_salida,
            r.time AS hora_ingreso,
            'Acompañante' AS tipo_cliente,
            c.address,
            c.email,
            c.phone,
            ro.name AS nombre_habitacion,
            ro.number AS numero_habitacion,
            ro.floor AS piso,
            ro.price AS precio_habitacion,
            ro.detail AS detalle_habitacion
        FROM recepcions r
        JOIN JSON_TABLE(
            r.client_reference,
            '$[*]' COLUMNS(cliente_id INT PATH '$')
        ) AS refs
        JOIN clients c ON c.id = refs.cliente_id
        LEFT JOIN rooms ro ON r.id_room = ro.id
        WHERE $where

        ORDER BY recepcion_id, tipo_cliente DESC, nombre_completo
    ";

        $stmt = $this->db->prepare($sql);
        if (!$stmt) {
            throw new RuntimeException("Error al preparar la consulta: " . $this->db->error);
        }

        if (!empty($params)) {
            $stmt->bind_param($types . $types, ...$params, ...$params); // duplicamos porque hay 2 WHEREs (titular + acompañante)
        }

        $stmt->execute();
        $result = $stmt->get_result();
        $data = [];

        while ($row = $result->fetch_assoc()) {
            $data[] = $row;
        }

        $stmt->close();
        return $data;
    }
}
