<?php 
namespace Domain\Entity;

class Room extends BaseEntity
{
    private $name;
    private $number;
    private $price;
    private $detail;
    private $state;
    private $photo;
    private $floor;
    private $id_level;
    private $id_category;
    // Getters y setters

    public function get_id()
    {
        return $this->id;
    }

    public function set_id($id)
    {
        $this->id = $id;
    }

    public function get_name()
    {
        return $this->name;
    }

    public function set_name($name)
    {
        $this->name = $name;
    }

    public function get_number()
    {
        return $this->number;
    }

    public function set_number($number)
    {
        $this->number = $number;
    }

    public function get_price()
    {
        return $this->price;
    }

    public function set_price($price)
    {
        $this->price = $price;
    }

    public function get_detail()
    {
        return $this->detail;
    }

    public function set_detail($detail)
    {
        $this->detail = $detail;
    }

    public function get_state()
    {
        return $this->state;
    }

    public function set_state($state)
    {
        $this->state = $state;
    }

    public function get_photo()
    {
        return $this->photo;
    }

    public function set_photo($photo)
    {
        $this->photo = $photo;
    }

    public function get_floor()
    {
        return $this->floor;
    }

    public function set_floor($floor)
    {
        $this->floor = $floor;
    }

    public function get_status()
    {
        return $this->status;
    }

    public function set_status($status)
    {
        $this->status = $status;
    }

    public function get_id_level()
    {
        return $this->id_level;
    }

    public function set_id_level($id_level)
    {
        $this->id_level = $id_level;
    }

    public function get_id_category()
    {
        return $this->id_category;
    }

    public function set_id_category($id_category)
    {
        $this->id_category = $id_category;
    }

}
