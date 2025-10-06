<?php

namespace Domain\Entity\Web;
use Domain\Entity\BaseEntity;

class PaymentHistory extends BaseEntity
{
 
    private $payment_id;
    private $attempt_status;  
    private $attempt_date;
    private $error_details;
   

    public function get_payment_id()
    {
        return $this->payment_id;
    }

    public function set_payment_id($payment_id)
    {
        $this->payment_id = $payment_id;
    }

    public function get_attempt_status()
    {
        return $this->attempt_status;
    }

    public function set_attempt_status($attempt_status)
    {
        $this->attempt_status = $attempt_status;
    }

    public function get_attempt_date()
    {
        return $this->attempt_date;
    }

    public function set_attempt_date($attempt_date)
    {
        $this->attempt_date = $attempt_date;
    }

    public function get_error_details()
    {
        return $this->error_details;
    }

    public function set_error_details($error_details)
    {
        $this->error_details = $error_details;
    }

}
