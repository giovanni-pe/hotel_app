<?php
namespace Domain\Entity;
class CourtesyRoom {
    public $id;
    public $client_id = null;
    public $room_id;
    public $product_id;
    public $quantity = 1;
    public $reception_id;
    public $status = 1;
    public $delivery_date;
    public $notes = null;
    public $created_at;
    public $updated_at;
      public function getId() {
        return $this->id;
    }

    // Setter para ID
    public function setId($id): void {
        $this->id = $id;
    }
    public function toArray(): array {
        return get_object_vars($this);
    }
    public static function fromArray(array $data): self {
        $instance = new self();
        foreach ($data as $key => $value) {
            if (property_exists($instance, $key)) {
                $instance->$key = $value;
            }
        }
        return $instance;
    }
}
