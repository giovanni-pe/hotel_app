<?php

namespace Domain\Enum;

enum ReservationOrigin: int
{
    case WEB = 1;
    case INTRANET = 2;
    case OTRO = 3;

    public static function match(int $originId): ?self
    {
        return match ($originId) {
            1 => self::WEB,
            2 => self::INTRANET,
            3 => self::OTRO,
            default => null,
        };
    }
}
