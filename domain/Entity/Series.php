<?php

namespace Domain\Entity;
class Series extends BaseEntity
{
    private $document_typeId;
    private $series;
    private $correlative;
    private $id_company;
    private $id_branch;
    private $description;

    public function get_id()
    {
        return $this->id;
    }

    public function get_document_typeId()
    {
        return $this->document_typeId;
    }

    public function get_series()
    {
        return $this->series;
    }

    public function get_correlative()
    {
        return $this->correlative;
    }

    public function get_id_company()
    {
        return $this->id_company;
    }

    public function get_id_branch()
    {
        return $this->id_branch;
    }

    public function get_description()
    {
        return $this->description;
    }

    public function get_status()
    {
        return $this->status;
    }

    public function get_created_at()
    {
        return $this->created_at;
    }

    public function get_updated_at()
    {
        return $this->updated_at;
    }

    // Setters
    public function set_id($id)
    {
        $this->id = $id;
    }

    public function set_document_typeId($document_typeId)
    {
        $this->document_typeId = $document_typeId;
    }

    public function set_series($series)
    {
        $this->series = $series;
    }

    public function set_correlative($correlative)
    {
        $this->correlative = $correlative;
    }

    public function set_id_company($id_company)
    {
        $this->id_company = $id_company;
    }

    public function set_id_branch($id_branch)
    {
        $this->id_branch = $id_branch;
    }

    public function set_description($description)
    {
        $this->description = $description;
    }

    public function set_status($status)
    {
        $this->status = $status;
    }

    public function set_created_at($created_at)
    {
        $this->created_at = $created_at;
    }

    public function set_updated_at($updated_at)
    {
        $this->updated_at = $updated_at;
    }
}

?>
