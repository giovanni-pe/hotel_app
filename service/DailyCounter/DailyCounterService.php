<?php

namespace Service\DailyCounter;

use Infrastructure\Repository\DailyCounterRepository;
use DateTime;

class DailyCounterService
{
    private DailyCounterRepository $repo;

    public function __construct(DailyCounterRepository $repo )
    {
        $this->repo = $repo;
    }
    public function nextCorrelative(string $type): string
    {
        $date = (new DateTime())->format('Ymd');
        $num  = $this->repo->increment($date, $type);
        return str_pad((string)$num, 3, '0', STR_PAD_LEFT);
    }
}
