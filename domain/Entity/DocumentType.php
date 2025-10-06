<?php  
namespace Domain\Entity;

class DocumentType extends BaseEntity
{
    private $code;
    private $name;
    private $user_creation;
    private $user_update;
    public function set_code($code) {
        $this->code = $code;
    }
    public function get_code() {
        return $this->code;
    }
    public function set_name($name) {
        $this->name = $name;
    }
    public function get_name() {
        return $this->name;
    }       
    public function set_user_creation($user_creation) {
        $this->user_creation = $user_creation;
    }
    public function get_user_creation() {
        return $this->user_creation;
    }
    public function set_user_update($user_update) {
        $this->user_update = $user_update;
    }
    public function get_user_update() {
        return $this->user_update;
    }
}



 


