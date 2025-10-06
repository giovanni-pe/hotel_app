<?php

namespace Infrastructure\Repository;

use Infrastructure\Repository\Base\BaseRepository;
use Domain\Entity\Service;

class ServiceRepository extends BaseRepository
{
    public function __construct()
    {
        parent::__construct('services', Service::class);
    }
}
