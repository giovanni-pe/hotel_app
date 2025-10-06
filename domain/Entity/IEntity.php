<?php
namespace Domain\Entity;

use JsonSerializable;

interface IEntity extends JsonSerializable {
    public function get_id();
    public function set_id($id);

    public function get_created_at();
    public function set_created_at($created_at);

    public function get_updated_at();
    public function set_updated_at($updated_at);
}
