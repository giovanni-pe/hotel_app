<?php
namespace Infrastructure\Api\Entity;

use JsonSerializable;

class Venta implements JsonSerializable {
    public $id_ven;
    public $id_ped;
    public $id_tped;
    public $id_tpag;
    public $desc_tp;
    public $pago_efe;
    public $pago_tar;
    public $desc_monto;
    public $comis_tar;
    public $comis_del;
    public $stotal;
    public $fec_ven;
    public $desc_td;
    public $ser_doc;
    public $nro_doc;
    public $estado;
    public $enviado_sunat;
    public $total;
    public $id_cli;
    public $igv;
    public $id_usu;
    public $desc_tipo;
    public $desc_personal;
    public $desc_caja;
    public $created_at;
    public $Pedido;
    public $Detalle = [];
    public $Cliente;

    public function __construct($data) {
        foreach ($data as $key => $value) {
            if (property_exists($this, $key)) {
                if ($key === 'Detalle') {
                    foreach ($value as $detalleItem) {
                        $this->Detalle[] = new DetalleVenta($detalleItem);
                    }
                } elseif ($key === 'Cliente') {
                    $this->Cliente = new Cliente($value);
                } else {
                    $this->$key = $value;
                }
            }
        }
    }

    public function jsonSerialize(): mixed {
        $reflection = new \ReflectionClass($this);
        $properties = $reflection->getProperties();
        $data = [];

        foreach ($properties as $property) {
            $property->setAccessible(true);
            $value = $property->getValue($this);
            if ($property->getName() === 'Detalle') {
                $data[$property->getName()] = array_map(function($detalle) {
                    return $detalle instanceof JsonSerializable ? 
                           $detalle->jsonSerialize() : 
                           (array)$detalle;
                }, $value);
            } elseif ($property->getName() === 'Cliente') {
                $data[$property->getName()] = $value instanceof JsonSerializable ? 
                                              $value->jsonSerialize() : 
                                              (array)$value;
            } else {
                $data[$property->getName()] = $value;
            }
        }
        return $data;
    }
}
?>
