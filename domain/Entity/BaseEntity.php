<?php
namespace Domain\Entity;

use JsonSerializable;

abstract class BaseEntity implements IEntity, JsonSerializable {
    protected $id;
    protected $status;
    protected $created_at;
    protected $updated_at;
    protected array $requiredFields = [];
    public function get_id() {
        return $this->id;
    }

    public function set_id($id) {
        $this->id = $id;
    }

    public function get_status() {
        return $this->status;
    }

    public function set_status($status) {
        $this->status = $status;
    }

    public function get_created_at() {
        return $this->created_at;
    }

    public function set_created_at($created_at) {
        $this->created_at = $created_at;
    }

    public function get_updated_at() {
        return $this->updated_at;
    }

    public function set_updated_at($updated_at) {
        $this->updated_at = $updated_at;
    }

    // Implementación corregida de jsonSerialize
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
    

    public function validate(): array {
        $errors = [];

        foreach ($this->requiredFields as $field) {
            // Convertir el campo en un método getter
            $getter = 'get_' . $field;

            if (!method_exists($this, $getter)) {
                $errors[] = "El método {$getter} no existe para validar el campo {$field}.";
                continue;
            }

            $value = $this->$getter();

            if ($value === null || (is_string($value) && trim($value) === '')) {
                $errors[] = "El campo {$field} es requerido y no puede estar vacío.";
            }

            if (is_numeric($value) && $value < 0) {
                $errors[] = "El campo {$field} no puede tener un valor negativo.";
            }
        }

        return $errors;
    }
}
?>
