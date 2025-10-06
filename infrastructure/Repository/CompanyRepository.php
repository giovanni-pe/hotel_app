<?php

namespace Infrastructure\Repository;

use Infrastructure\Repository\Base\BaseRepository;
use Domain\Entity\Company;

class CompanyRepository extends BaseRepository
{
    public function __construct()
    {
        parent::__construct('company', Company::class);
    }

    public function findCompanyByRuc(string $ruc): ?Company
    {
        $sql = "SELECT * FROM {$this->tableName} WHERE ruc = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param('s', $ruc);
        $stmt->execute();
        $result = $stmt->get_result();
        if ($row = $result->fetch_assoc()) {
            return $this->mapToEntity($row);
        }
        return null;
    }
}
