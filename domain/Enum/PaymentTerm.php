<?php 
namespace Domain\Enum;

enum PaymentTerm: int
{
    case PAY_IN_ADVANCE = 0;   // Pagar por adelantado
    CASE PAY_AT_CHECKOUT=1;// Pagar al salir del hotel
    case POSTPAID = 2;          // Pago después del servicio (fiado)
    case CREDIT_AGREEMENT = 3;  // Acuerdo de crédito
}