<?php

namespace Domain\Enum;

/**
 * Currency enum class.
 */
enum Currency: int 
{   case PEN = 1;
    case USD = 2;
    case EUR = 3;
    case GBP = 4;
    case JPY = 5;
    case CAD = 6;
    case AUD = 7;
}
