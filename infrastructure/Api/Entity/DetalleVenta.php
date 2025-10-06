<?php 
namespace Infrastructure\Api\Entity;

use JsonSerializable;

class DetalleVenta implements JsonSerializable {
    public $codigo_producto;
    public $nombre_producto;
    public $codigo_afectacion;
    public $cantidad;
    public $valor_unitario;
    public $precio_unitario;
    public $valor_venta;
    public $total_igv;

    public function __construct($data) {
        foreach ($data as $key => $value) {
            if (property_exists($this, $key)) {
                $this->$key = $value;
            }
        }
    }

    public function jsonSerialize(): mixed {
        $reflection = new \ReflectionClass($this);
        $properties = $reflection->getProperties();

        $data = [];
        foreach ($properties as $property) {
            $property->setAccessible(true);
            $data[$property->getName()] = $property->getValue($this);
        }
        return $data;
    }
}
?>
