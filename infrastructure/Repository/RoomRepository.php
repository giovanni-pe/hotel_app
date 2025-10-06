<?php

namespace Infrastructure\Repository;

use Infrastructure\Repository\Base\BaseRepository;
use Domain\Entity\Room;

class RoomRepository extends BaseRepository
{
    public function __construct()
    {
        parent::__construct('rooms', Room::class);
    }

    public function findByNumber(int $number): ?Room
    {
        $sql = "SELECT * FROM {$this->tableName} WHERE number = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param("i", $number);
        $stmt->execute();
        $result = $stmt->get_result();

        $row = $result->fetch_assoc();
        return $row ? $this->mapToEntity($row) : null;
    }

}
