<?php

namespace Domain\Entity;

class ReceptionExtension extends BaseEntity
{
    private $id_reception;
    private $previous_end;
    private $new_end;
    private $user_id;
    private $amount_delta;
    private $comment;
    public function set_id_reception($id_reception)
    {
        $this->id_reception = $id_reception;
    }
    public function get_id_reception()
    {
        return $this->id_reception;
    }
    public function set_previous_end($previous_end)
    {
        $this->previous_end = $previous_end;
    }
    public function get_previous_end()
    {
        return $this->previous_end;
    }
    public function set_new_end($new_end)
    {
        $this->new_end = $new_end;
    }

    public function get_new_end()
    {
        return $this->new_end;
    }
    public function set_user_id($user_id)
    {
        $this->user_id = $user_id;
    }
    public function get_user_id()
    {
        return $this->user_id;
    }
    public function set_amount_delta($amount_delta)
    {
        $this->amount_delta = $amount_delta;
    }
    public function get_amount_delta()
    {
        return $this->amount_delta;
    }
    public function set_comment($comment)
    {
        $this->comment = $comment;
    }
    public function get_comment()
    {
        return $this->comment;
    }
}
