<?php

namespace Domain\Entity\Web;
use Domain\Entity\BaseEntity;

class PaymentMethod extends BaseEntity
{

    private $method_name;
 
    public function get_method_name()
    {
        return $this->method_name;
    }

    public function set_method_name($method_name)
    {
        $this->method_name = $method_name;
    }
}
