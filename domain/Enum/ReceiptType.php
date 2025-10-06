<?php 
namespace Domain\Enum;
enum ReceiptType: string {
    case FACTURA = '01';
    case BOLETO = '03';
    
    public static function match(int $typeId): ?self {
        return match ($typeId) {
            1 => self::FACTURA,
            3 => self::BOLETO,
            default => null,
        };
    }
}