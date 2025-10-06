<?php

namespace Service\Sale;

use InvalidArgumentException;


class RoomSaleItemDTO
{
    public $idProduct;
    public $idService;
    public $quantity;
    public $unitPrice;
    public $name;
    public $pendingP;
    public $isPaid;
    public $idRoom;
    public $discount;
    public $advance;

    public function __construct($idProduct, $idService, $quantity, $unitPrice, $name, $pendingP, $isPaid, $idRoom, $discount,$advance)
    {
        $this->idProduct = $idProduct;
        $this->idService = $idService;
        $this->quantity = (int)$quantity;
        $this->unitPrice = floatval($unitPrice);
        $this->discount = floatval($discount);
        $this->name = $name;
        $this->pendingP = $pendingP;
        $this->isPaid = $isPaid;
        $this->idRoom = $idRoom;
        $this->advance=$advance;
        $this->validate();
    }

    private function validate()
    {
          $var= $this->unitPrice * $this->quantity;
        if ($this->unitPrice <= 0) {
            throw new InvalidArgumentException("El precio unitario debe ser mayor que 0.");
        }
        if ($this->quantity <= 0 || !is_int($this->quantity) || $this->quantity >= 1000) {
            throw new InvalidArgumentException("La cantidad debe ser un número entero mayor que 0 y menor que 1000.");
        }

        if ($this->discount < 0) {
            throw new InvalidArgumentException("El descuento no puede ser negativo.");
        }
    
        $var= $this->unitPrice * $this->quantity;
    }

    public function calculateAmount(): float
    {
        return round($this->unitPrice * $this->quantity, 2);
    }
    public function getAdvance(){
        return $this->advance;
    }
}
