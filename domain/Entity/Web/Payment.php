<?php

namespace Domain\Entity\Web;
use Domain\Entity\BaseEntity;
class Payment extends BaseEntity
{
    private $reservation_id;
    private $payment_method_id;
    private $amount;
    private $payment_date;
    private $payment_status;  // 0: Pending, 1: Completed, 2: Failed
    private $culqi_payment_token;
    
    public function get_id()
    {
        return $this->id;
    }

    public function set_id($id)
    {
        $this->id = $id;
    }

    public function get_reservation_id()
    {
        return $this->reservation_id;
    }

    public function set_reservation_id($reservation_id)
    {
        $this->reservation_id = $reservation_id;
    }

    public function get_payment_method_id()
    {
        return $this->payment_method_id;
    }

    public function set_payment_method_id($payment_method_id)
    {
        $this->payment_method_id = $payment_method_id;
    }

    public function get_amount()
    {
        return $this->amount;
    }

    public function set_amount($amount)
    {
        $this->amount = $amount;
    }

    public function get_payment_date()
    {
        return $this->payment_date;
    }

    public function set_payment_date($payment_date)
    {
        $this->payment_date = $payment_date;
    }
    public function get_payment_status()
    {
        return $this->payment_status;
    }

    public function set_payment_status($payment_status)
    {
        $this->payment_status = $payment_status;
    }
    public function get_culqi_payment_token()
    {
        return $this->culqi_payment_token;
    }

    public function set_culqi_payment_token($culqi_payment_token)
    {
        $this->culqi_payment_token = $culqi_payment_token;
    }

}
