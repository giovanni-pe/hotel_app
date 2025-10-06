<?php

namespace Domain\Entity;

class Reservation extends BaseEntity
{
    private $client_id;
    private $start_date;
    private $end_date;
    private $room_id;
    private $adult_quantity;
    private $children_quantity;
    private $advance_amount;
    private $allwas_amount;
    private $id_services;
    private $payment_method_id;
    private $type;
    private $pay_status; 
    private  $origin ;
    private  $discount;

    public  function get_discount()
    {
        return $this->discount;
    }
    public  function set_discount($discount)
    {
        $this->discount = $discount;
    }
    public function get_origin()
    {
        return $this->origin;
    }
    public function set_origin($origin)
    {
        $this->origin = $origin;
    }

    public function get_id()
    {
        return $this->id;
    }
    public function set_id($id)
    {
        $this->id = $id;
    }

    public function get_client_id()
    {
        return $this->client_id;
    }
    public function set_client_id($client_id)
    {
        $this->client_id = $client_id;
    }

    public function get_start_date()
    {
        return $this->start_date;
    }
    public function set_start_date($start_date)
    {
        $this->start_date = $start_date;
    }

    public function get_end_date()
    {
        return $this->end_date;
    }
    public function set_end_date($end_date)
    {
        $this->end_date = $end_date;
    }

    public function get_room_id()
    {
        return $this->room_id;
    }
    public function set_room_id($room_id)
    {
        $this->room_id = $room_id;
    }

    public function get_adult_quantity()
    {
        return $this->adult_quantity;
    }
    public function set_adult_quantity($adult_quantity)
    {
        $this->adult_quantity = $adult_quantity;
    }

    public function get_children_quantity()
    {
        return $this->children_quantity;
    }
    public function set_children_quantity($children_quantity)
    {
        $this->children_quantity = $children_quantity;
    }

    public function get_advance_amount()
    {
        return $this->advance_amount;
    }
    public function set_advance_amount($advance_amount)
    {
        $this->advance_amount = $advance_amount;
    }

    public function get_allwas_amount()
    {
        return $this->allwas_amount;
    }
    public function set_allwas_amount($allwas_amount)
    {
        $this->allwas_amount = $allwas_amount;
    }

    public function get_id_services()
    {
        return $this->id_services;
    }
    public function set_id_services($id_services)
    {
        $this->id_services = $id_services;
    }

    public function get_payment_method_id()
    {
        return $this->payment_method_id;
    }
    public function set_payment_method_id($payment_method_id)
    {
        $this->payment_method_id = $payment_method_id;
    }

    public function get_type()
    {
        return $this->type;
    }
    public function set_type($type)
    {
        $this->type = $type;
    }

    public function get_status()
    {
        return $this->status;
    }
    public function set_status($status)
    {
        $this->status = $status;
    }

    public function get_pay_status() // Método getter para pay_status
    {
        return $this->pay_status;
    }

    public function set_pay_status($pay_status) 
    {
        $this->pay_status = $pay_status;
    }
}
