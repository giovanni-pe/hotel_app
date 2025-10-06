<?php

namespace Infrastructure\Repository;

use Domain\Entity\ReceptionExtension;
use Infrastructure\Repository\Base\BaseRepository;

class ReceptionExtensionRepository extends BaseRepository
{
    public function __construct()
    {
        parent::__construct('reception_extensions', ReceptionExtension::class);
    }
}
