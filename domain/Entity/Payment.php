<?php

namespace Domain\Entity;

class Payment extends BaseEntity
{

    private $sales_id;
    private $total;
    private $reservation_id;

    public function get_reservation_id()
    {
        return $this->reservation_id;
    }
    public function set_reservation_id($reservation_id)
    {
        $this->reservation_id = $reservation_id;
    }
    public function get_id()
    {
        return $this->id;
    }

    public function set_id($id)
    {
        $this->id = $id;
    }

    public function get_sales_id()
    {
        return $this->sales_id;
    }

    public function set_sales_id($sales_id)
    {
        $this->sales_id = $sales_id;
    }

    public function get_total()
    {
        return $this->total;
    }

    public function set_total($total)
    {
        $this->total = $total;
    }
}
