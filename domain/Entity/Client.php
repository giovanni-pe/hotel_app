<?php

namespace Domain\Entity;


class Client extends BaseEntity
{
    private $name;
    private $last_name;
    private $dni;
    private $code;
    private $phone;
    private $origin;
    private $reason;
    private $description;
    private $email;
    private $photo;
    private $address;

    public function get_name()
    {
        return $this->name;
    }
    public function set_name($name)
    {
        $this->name = $name;
    }

    public function get_last_name()
    {
        return $this->last_name;
    }
    public function set_last_name($last_name)
    {
        $this->last_name = $last_name;
    }

    public function get_dni()
    {
        return $this->dni;
    }
    public function set_dni($dni)
    {
        $this->dni = $dni;
    }

    public function get_code()
    {
        return $this->code;
    }
    public function set_code($code)
    {
        $this->code = $code;
    }

    public function get_phone()
    {
        return $this->phone;
    }
    public function set_phone($phone)
    {
        $this->phone = $phone;
    }

    public function get_origin()
    {
        return $this->origin;
    }
    public function set_origin($origin)
    {
        $this->origin = $origin;
    }

    public function get_reason()
    {
        return $this->reason;
    }
    public function set_reason($reason)
    {
        $this->reason = $reason;
    }

    public function get_description()
    {
        return $this->description;
    }
    public function set_description($description)
    {
        $this->description = $description;
    }

    public function get_email()
    {
        return $this->email;
    }
    public function set_email($email)
    {
        $this->email = $email;
    }

    public function set_status($status)
    {
        $this->status = $status;
    }

    public function get_photo()
    {
        return $this->photo;
    }
    public function set_photo($photo)
    {
        $this->photo = $photo;
    }

    public function get_address()
    {
        return $this->address;
    }
    public function set_address($address)
    {
        $this->address = $address;
    }
}
