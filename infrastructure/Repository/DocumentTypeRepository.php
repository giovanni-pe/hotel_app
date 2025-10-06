<?php 
namespace Infrastructure\Repository;

use Domain\Entity\DocumentType;
use Infrastructure\Repository\Base\BaseRepository;

class DocumentTypeRepository extends BaseRepository
{

    public function __construct() {
        parent::__construct('document_type', DocumentType::class);
    }

    public function findDocumentTypeByCode(string $code): ?DocumentType {
        $sql = "SELECT * FROM {$this->tableName} WHERE code = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param('s', $code);
        $stmt->execute();
        $result = $stmt->get_result();
        if ($row = $result->fetch_assoc()) {
            return $this->mapToEntity($row);
        }
        return null;
    }
}