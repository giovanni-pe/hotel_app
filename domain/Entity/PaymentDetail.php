<?php

namespace Domain\Entity;

use Domain\Entity\BaseEntity;


class PaymentDetail extends BaseEntity
{
    private $payment_id;
    private $description;
    private $amount;
    private $pay_mode_id;
    private $cash_id;
    private $point; 
    private $user_id;

    public function get_user_id()
    {
        return $this->user_id;
    }
    public function set_user_id($user_id)
    {
        $this->user_id = $user_id;
    }
    
    public function get_point()
    {
        return $this->point;
    }
    public function set_point($point)
    {
        $this->point = $point;
    }
    public function get_payment_id()
    {
        return $this->payment_id;
    }
    public function set_payment_id($payment_id)
    {
        $this->payment_id = $payment_id;
    }
    public function get_description()
    {
        return $this->description;
    }
    public function set_description($description)
    {
        $this->description = $description;
    }
    public function get_amount()
    {
        return $this->amount;
    }
    public function set_amount($amount)
    {
        $this->amount = $amount;
    }
    public function get_pay_mode_id()
    {
        return $this->pay_mode_id;
    }
    public function set_pay_mode_id($pay_mode_id)
    {
        $this->pay_mode_id = $pay_mode_id;
    }
    public function get_cash_id()
    {
        return $this->cash_id;
    }
    public function set_cash_id($cash_id)
    {
        $this->cash_id = $cash_id;
    }
}
