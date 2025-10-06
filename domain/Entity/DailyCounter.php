<?php

namespace Domain\Entity;

class DailyCounter extends BaseEntity
{
    private string $date;      
    private string $type;        
    private int    $correlative; 

  
    public function get_date(): string         { return $this->date; }
    public function set_date(string $v): void  { $this->date = $v; }

    public function get_type(): string         { return $this->type; }
    public function set_type(string $v): void  { $this->type = strtoupper($v); }

    public function get_correlative(): int     { return $this->correlative; }
    public function set_correlative(int $v): void { $this->correlative = $v; }
}
