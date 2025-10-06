<?php 
namespace Domain\Enum;

/**
 * isPaid status.
 */
enum PayStatus:int
{
 case PAID = 0; 
 case PENDING= 1;
 case IN_PROGRESS=2;
}