<?php

namespace Infrastructure\Repository\Base;

use Domain\Entity\IEntity;

interface IRepository {
    public function findAll(): array;
    public function findById($id): ?IEntity;
    public function save(IEntity $entity): array;
    public function delete($id): array;
    public function saveTransactional(IEntity $entity, $connection): array; 
}
?>
