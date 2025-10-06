<?php

namespace Domain\Constant;

/**
 * Clase de constantes para evitar literales "hardcoded" en el código.
 */
class SaleConstants
{

    public const TIPO_AFEC_IGV_GRAVADA    = 10;
    public const TIPO_AFEC_IGV_EXONERADA  = 20;

  
    public const TIPO_COMPROBANTE_FACTURA = 1; 
    public const TIPO_COMPROBANTE_BOLETO = 3; 
   
    public const ITEM_TYPE_PRODUCT = 'PRODUCT';
    public const ITEM_TYPE_SERVICE = 'SERVICE';
    public const ITEM_TYPE_ROOM='ROOM';

    public const UNIT_NIU = 'NIU';
    public const UNIT_GENERIC_SERVICE='ZZ';


    public const CASHBOX_STATE_OPEN = 'open';

    public const DETAIL_STATUS_PENDING    = 1;
    public const DETAIL_STATUS_COMPLETED  = 0;
    

    public const CURRENT_IGV_PERCENT=18;

    public const TYPE_OPERATION_VENTA_INTERNA='0101';
    public const PAY_METHOD_CONTADO=1;
}

