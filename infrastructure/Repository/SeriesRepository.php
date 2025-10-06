<?php


namespace Infrastructure\Repository;

use Infrastructure\Repository\Base\BaseRepository;
use Domain\Entity\Series;

class SeriesRepository extends BaseRepository
{
    public function __construct()
    {
        parent::__construct('series', Series::class);
    }
    public function findSeriesByDocumentTypeId($document_type_id): ?Series
    {
        $sql = "SELECT * FROM {$this->tableName} WHERE document_typeId = ? ";
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param('d', $document_type_id);
        $stmt->execute();
        $result = $stmt->get_result();
        if ($row = $result->fetch_assoc()) {
            return $this->mapToEntity($row);
        }
        return null;
    }
    public function findByCode(string $code): ?Series
    {
        $sql  = "SELECT * FROM {$this->tableName} WHERE series = ? LIMIT 1";
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param('s', $code);   // 's' = string
        $stmt->execute();

        $result = $stmt->get_result();
        if ($row = $result->fetch_assoc()) {
            return $this->mapToEntity($row);
        }
        return null;
    }
}
