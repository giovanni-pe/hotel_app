<?php

namespace Domain\Entity;

class Reception extends BaseEntity
{
    private $id_client;
    private $id_user;
    private $id_room;
    private $id_service;
    private $id_company;
    private $start_date;
    private $end_date;
    private $time;
    private $amount;
    private $discount;
    private $description;
    private $amountRoom;
    private $id_reservation;
    private $client_reference;
    private $advance;
    public function set_id_client($id_client)
    {
        $this->id_client = $id_client;
    }
    public function get_id_client()
    {
        return $this->id_client;
    }
    public function set_id_user($id_user)
    {
        $this->id_user = $id_user;
    }
    public function get_id_user()
    {
        return $this->id_user;
    }
    public function set_id_room($id_room)
    {
        $this->id_room = $id_room;
    }
    public function get_id_room()
    {
        return $this->id_room;
    }
    public function set_id_service($id_service)
    {
        $this->id_service = $id_service;
    }
    public function get_id_service()
    {
        return $this->id_service;
    }
    public function set_id_company($id_company)
    {
        $this->id_company = $id_company;
    }
    public function get_id_company()
    {
        return $this->id_company;
    }

    public function set_start_date($start_date)
    {
        $this->start_date = $start_date;
    }
    public function get_start_date()
    {
        return $this->start_date;
    }
    public function set_end_date($end_date)
    {
        $this->end_date = $end_date;
    }
    public function get_end_date()
    {
        return $this->end_date;
    }
    public function set_time($time)
    {
        $this->time = $time;
    }
    public function get_time()
    {
        return $this->time;
    }
    public function set_amount($amount)
    {
        $this->amount = $amount;
    }
    public function get_amount()
    {
        return $this->amount;
    }
    public function set_discount($discount)
    {
        $this->discount = $discount;
    }
    public function get_discount()
    {
        return $this->discount;
    }
    public function set_description($description)
    {
        $this->description = $description;
    }
    public function get_description()
    {
        return $this->description;
    }
    public function set_amountRoom($amountRoom)
    {
        $this->amountRoom = $amountRoom;
    }
    public function get_amountRoom()
    {
        return $this->amountRoom;
    }
    public function set_id_reservation($id_reservation)
    {
        $this->id_reservation = $id_reservation;
    }
    public function get_id_reservation()
    {
        return $this->id_reservation;
    }
    public function set_client_reference($client_reference)
    {
        $this->client_reference = $client_reference;
    }
    public function get_client_reference()
    {
        return $this->client_reference;
    }
    public function set_advance($advance)
    {
        $this->advance = $advance;
    }
    public function get_advance()
    {
        return $this->advance;
    }
}
