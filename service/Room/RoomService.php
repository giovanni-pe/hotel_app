<?php

namespace Service\Room;

use Domain\Entity\Room;
use Infrastructure\Repository\RoomRepository;
use Exception;

class RoomService
{
    private RoomRepository $roomRepository;

    public function __construct(RoomRepository $roomRepository)
    {
        $this->roomRepository = $roomRepository;
    }
    public function saveRoom(Room $room): array
    {
        try {

            $result = $this->roomRepository->save($room);

            return [
                'status' => true,
                'msg' => 'Habitación guardada exitosamente.',
                'data' => $result['data']
            ];
        } catch (Exception $e) {
            return [
                'status' => false,
                'msg' => 'Error al guardar la habitación: ' . $e->getMessage(),
                'data' => null
            ];
        }
    }
    public function getRoomByNumber(int $number): ?Room
    {
        $room = $this->roomRepository->findByNumber($number);
        if (!$room)throw new Exception("Habitación no encontrada con el número: $number");
        return $room;
    }
   
    public function getRoomById(int $id): ?Room
    {
        $room = $this->roomRepository->findById($id);
        if (!$room instanceof Room) throw new Exception("Habitación no encontrada con el id: $id");
        return $room;
    }

    public function calculateRoomPriceForDays(int $roomId, int $days): float
    {
        $room = $this->roomRepository->findById($roomId);
        if (!$room instanceof Room) {
            throw new Exception("Habitación no encontrada con el id: $roomId");
        }
        return $room->get_price() * $days;
    }
}
