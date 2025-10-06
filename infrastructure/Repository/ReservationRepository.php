<?php

namespace Infrastructure\Repository;

use DateTime;
use Infrastructure\Repository\Base\BaseRepository;
use Domain\Entity\Reservation;
use Exception;

class ReservationRepository extends BaseRepository
{
    public function __construct()
    {
        parent::__construct('reservations', Reservation::class);
    }

    public function isOverlappingReservations($id_room, $start_date, $end_date)
    {
        $num_recepciones = 0;
        $sql = "SELECT COUNT(*) AS num_recepciones
                FROM {$this->tableName}
                WHERE room_id = ?
                AND status != -1
                AND ((start_date >= ? AND end_date <= ?)
                OR (start_date <= ? AND end_date >= ?)
                )";

        $stmt = $this->db->prepare($sql);
        $stmt->bind_param("issss", $id_room, $start_date, $end_date, $start_date, $end_date);
        $stmt->execute();
        $stmt->bind_result($num_recepciones);
        $stmt->fetch();
        return $num_recepciones;
    }
    public function getOccupiedDaysByRoom(int $roomId): array
    {
        $occupiedDays = [];

        try {
            $today = new DateTime();
            $todayStr = $today->format('Y-m-d');

            $sql = "SELECT start_date, end_date
                    FROM {$this->tableName}
                    WHERE room_id = ?
                    AND status IN (1, 2, 3, 4)
                    AND start_date >= ?";

            $stmt = $this->db->prepare($sql);
            if (!$stmt) {
                throw new Exception("Error al preparar la consulta SQL: " . $this->db->error);
            }

            $stmt->bind_param("is", $roomId, $todayStr);
            $stmt->execute();

            $stmt->bind_result($startDateDb, $endDateDb);

            while ($stmt->fetch()) {
                $currentDate = new DateTime($startDateDb);
                $endDateObj = new DateTime($endDateDb);

                while ($currentDate <= $endDateObj) {
                    $occupiedDays[] = $currentDate->format('Y-m-d');
                    $currentDate->modify('+1 day');
                }
            }

            $stmt->close();
        } catch (Exception $e) {
            return [
                'status' => false,
                'msg' => 'Error al obtener los días ocupados: ' . $e->getMessage()
            ];
        }

        return [
            'status' => true,
            'data' => $occupiedDays
        ];
    }
}
