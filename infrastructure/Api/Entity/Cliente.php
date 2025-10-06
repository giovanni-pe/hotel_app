<?php 
namespace Infrastructure\Api\Entity;

use JsonSerializable;

class Cliente implements JsonSerializable {
    public $id_cliente;
    public $tipo_cliente;
    public $dni;
    public $ruc;
    public $nombre;
    public $telefono;
    public $fecha_nac;
    public $direccion;
    public $referencia;
    public $estado;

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
