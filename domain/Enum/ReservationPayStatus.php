<?php 
namespace Domain\Enum;

enum ReservationPayStatus: int
{
    case PENDING = 0;
    case ADVANCED_AMOUNT = 1;
    case COMPLETE = 2;
}
