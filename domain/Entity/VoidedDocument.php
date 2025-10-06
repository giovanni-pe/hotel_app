<?php

namespace Domain\Entity;

class VoidedDocument extends BaseEntity
{
    private $sale_id;
    private $user_id;

    private $tipo_baja;              // RA, RC, NC
    private $serie_baja;
    private $correlativo_baja;

    private $tip_doc_afectado;
    private $num_doc_afectado;
    private $motivo_baja_codigo;
    private $motivo_baja_descripcion;

    private $fecha_emision;
    private $fecha_comunicacion;

    private $ticket;
    private $sunat_status;
    private $sunat_message;

    private $hash_xml;
    private $hash_cdr;
    private $cdr_code;
    private $cdr_description;

    private $xml_path;
    private $cdr_zip_path;



    public function get_sale_id() { return $this->sale_id; }
    public function set_sale_id($v) { $this->sale_id = $v; }

    public function get_user_id() { return $this->user_id; }
    public function set_user_id($v) { $this->user_id = $v; }

    public function get_tipo_baja() { return $this->tipo_baja; }
    public function set_tipo_baja($v) { $this->tipo_baja = $v; }

    public function get_serie_baja() { return $this->serie_baja; }
    public function set_serie_baja($v) { $this->serie_baja = $v; }

    public function get_correlativo_baja() { return $this->correlativo_baja; }
    public function set_correlativo_baja($v) { $this->correlativo_baja = $v; }

    public function get_tip_doc_afectado() { return $this->tip_doc_afectado; }
    public function set_tip_doc_afectado($v) { $this->tip_doc_afectado = $v; }

    public function get_num_doc_afectado() { return $this->num_doc_afectado; }
    public function set_num_doc_afectado($v) { $this->num_doc_afectado = $v; }

    public function get_motivo_baja_codigo() { return $this->motivo_baja_codigo; }
    public function set_motivo_baja_codigo($v) { $this->motivo_baja_codigo = $v; }

    public function get_motivo_baja_descripcion() { return $this->motivo_baja_descripcion; }
    public function set_motivo_baja_descripcion($v) { $this->motivo_baja_descripcion = $v; }

    public function get_fecha_emision() { return $this->fecha_emision; }
    public function set_fecha_emision($v) { $this->fecha_emision = $v; }

    public function get_fecha_comunicacion() { return $this->fecha_comunicacion; }
    public function set_fecha_comunicacion($v) { $this->fecha_comunicacion = $v; }

    public function get_ticket() { return $this->ticket; }
    public function set_ticket($v) { $this->ticket = $v; }

    public function get_sunat_status() { return $this->sunat_status; }
    public function set_sunat_status($v) { $this->sunat_status = $v; }

    public function get_sunat_message() { return $this->sunat_message; }
    public function set_sunat_message($v) { $this->sunat_message = $v; }

    public function get_hash_xml() { return $this->hash_xml; }
    public function set_hash_xml($v) { $this->hash_xml = $v; }

    public function get_hash_cdr() { return $this->hash_cdr; }
    public function set_hash_cdr($v) { $this->hash_cdr = $v; }

    public function get_cdr_code() { return $this->cdr_code; }
    public function set_cdr_code($v) { $this->cdr_code = $v; }

    public function get_cdr_description() { return $this->cdr_description; }
    public function set_cdr_description($v) { $this->cdr_description = $v; }

    public function get_xml_path() { return $this->xml_path; }
    public function set_xml_path($v) { $this->xml_path = $v; }

    public function get_cdr_zip_path() { return $this->cdr_zip_path; }
    public function set_cdr_zip_path($v) { $this->cdr_zip_path = $v; }
}
