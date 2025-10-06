<?php

namespace Service\Reservation;

use Domain\Constant\ReservationStatus;
use Infrastructure\Repository\ReservationRepository;
use Domain\Entity\Reservation;
use Exception;


class ReservationServiceShort
{
    private ReservationRepository $reservationRepository;


    public function __construct(ReservationRepository $reservationRepository)
    {
        $this->reservationRepository = $reservationRepository;
    }

    public function releaseReservation(int $reservationId): void
    {
        try {
            $reservation = $this->reservationRepository->findById($reservationId);

            if (!$reservation instanceof Reservation) throw new Exception("Reserva no encontrada o no es válida.");

            $reservation->set_status(ReservationStatus::DELETED);
            $result = $this->reservationRepository->save($reservation);

            if (!$result['status']) throw new Exception("Error al liberar la reserva.");
        } catch (Exception $e) {
            throw new Exception("Error al liberar la reserva: " . $e->getMessage());
        }
    }

    public function getOpiedDaysByRoom(int $roomId): array
    {
        try {

            $response = $this->reservationRepository->getOccupiedDaysByRoom($roomId);
            if (!$response['status']) throw new Exception("Error al obtener los días ocupados.");
            return $response['data'];
        } catch (Exception $e) {
            throw new Exception("Error al obtener los días ocupados: " . $e->getMessage());
        }
    }

    public function UpdateReservationStatus(int $reservationId): void
    {
        try {
            $reservation = $this->reservationRepository->findById($reservationId);

            if (!$reservation instanceof Reservation) throw new Exception("Reserva no encontrada o no es válida.");

            $reservation->set_status(ReservationStatus::PENDING_CONFIRMATION);
            $result = $this->reservationRepository->save($reservation);

            if (!$result['status']) throw new Exception("Error al liberar la reserva.");
        } catch (Exception $e) {
            throw new Exception("Error al liberar la reserva: " . $e->getMessage());
        }
    }
    public function getReservationById(int $reservationId): Reservation
    {
        $reservation = $this->reservationRepository->findById($reservationId);
        if (!$reservation instanceof Reservation) throw new Exception("Reserva no encontrada o no es válida.");
        return $reservation;
    }


    public function createReservation(Reservation $reservation, $conection): array
    {
        $result = $this->reservationRepository->saveTransactional($reservation, $conection);
        if (!$result['status']) throw new Exception("Error al crear la reserva.");
        return $result;
    }
    public function checkRoomAvailability(int $room_id, $start_date, $end_date): void
    {
        $numReservations = $this->reservationRepository->isOverlappingReservations(
            $room_id,
            $start_date,
            $end_date
        );

        if ($numReservations > 0) {
            throw new Exception('La habitación está ocupada en las fechas seleccionadas.');
        }
    }
    public function updateEndDate(string $endDate, $connection, int $reservationId): void
    {
        if ($reservationId === 0) return; 

        $reservation = $this->reservationRepository->findById($reservationId);
        if (!$reservation instanceof Reservation) throw new Exception("Reserva no encontrada o no es válida.");

        $reservation->set_end_date($endDate);
        $result = $this->reservationRepository->saveTransactional($reservation, $connection);
        if (!$result['status']) throw new Exception("Error al actualizar la fecha de fin de la reserva.");
    }
    
    public function UpdateReservation(Reservation $reservation, $conection): array
    {
        $result = $this->reservationRepository->saveTransactional($reservation, $conection);
        if (!$result['status']) throw new Exception("Error al crear la reserva.");
        return $result;
    }
}
