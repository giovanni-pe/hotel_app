<?php

namespace Domain\Entity;

class Service extends BaseEntity
{
    private $name;
    private $description;
    private $price;
    private $type_affection_id;
    private $photo;
    public function get_photo(){
        return $this->photo;
    }
    public function set_photo($photo){
        $this->photo=$photo;
    }
    public function get_name()
    {
        return $this->name;
    }
    public function set_name($name)
    {
        $this->name = $name;
    }

    public function get_description()
    {
        return $this->description;
    }
    public function set_description($description)
    {
        $this->description = $description;
    }
    public function get_price()
    {
        return $this->price;
    }
    public function set_price($price)
    {
        $this->price = $price;
    }
    public function get_type_affection_id(){
        return $this->type_affection_id;
    }
    public function set_type_affection_id($type_affection_id){
        $this->type_affection_id=$type_affection_id;
    }
}
