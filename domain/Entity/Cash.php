<?php 
namespace Domain\Entity;

class Cash extends BaseEntity
{
    private $name;
    private $opening_amount;
    private $lodging_amount;
    private $sales_amount;
    private $closing_amount;
    private $opening_date;
    private $opening_time;
    private $closing_date;
    private $closing_time;
    private $typeMoney;
    private $cash_user;
    private $state;

    public function get_name()
    {
        return $this->name;
    }

    public function set_name($name)
    {
        $this->name = $name;
    }

    public function get_opening_amount()
    {
        return $this->opening_amount;
    }

    public function set_opening_amount($opening_amount)
    {
        $this->opening_amount = $opening_amount;
    }

    public function get_lodging_amount()
    {
        return $this->lodging_amount;
    }

    public function set_lodging_amount($lodging_amount)
    {
        $this->lodging_amount = $lodging_amount;
    }

    public function get_sales_amount()
    {
        return $this->sales_amount;
    }

    public function set_sales_amount($sales_amount)
    {
        $this->sales_amount = $sales_amount;
    }

    public function get_closing_amount()
    {
        return $this->closing_amount;
    }

    public function set_closing_amount($closing_amount)
    {
        $this->closing_amount = $closing_amount;
    }

    public function get_opening_date()
    {
        return $this->opening_date;
    }

    public function set_opening_date($opening_date)
    {
        $this->opening_date = $opening_date;
    }

    public function get_opening_time()
    {
        return $this->opening_time;
    }

    public function set_opening_time($opening_time)
    {
        $this->opening_time = $opening_time;
    }

    public function get_closing_date()
    {
        return $this->closing_date;
    }

    public function set_closing_date($closing_date)
    {
        $this->closing_date = $closing_date;
    }

    public function get_closing_time()
    {
        return $this->closing_time;
    }

    public function set_closing_time($closing_time)
    {
        $this->closing_time = $closing_time;
    }

    public function get_typeMoney()
    {
        return $this->typeMoney;
    }

    public function set_typeMoney($typeMoney)
    {
        $this->typeMoney = $typeMoney;
    }

    public function get_cash_user()
    {
        return $this->cash_user;
    }

    public function set_cash_user($cash_user)
    {
        $this->cash_user = $cash_user;
    }

    public function get_state()
    {
        return $this->state;
    }

    public function set_state($state)
    {
        $this->state = $state;
    }

    public function get_status()
    {
        return $this->status;
    }

    public function set_status($status)
    {
        $this->status = $status;
    }
}