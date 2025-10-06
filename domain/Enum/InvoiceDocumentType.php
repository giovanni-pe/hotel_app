<?php 
namespace Domain\Enum;
enum InvoiceDocumentType: int
{
    case FACTURA = 1;
    case BOLETA = 3;

    public function label(): string
    {
        return match($this) {
            self::FACTURA => 'FACTURA ELECTRÓNICA',
            self::BOLETA  => 'BOLETA ELECTRÓNICA',
        };
    }
}