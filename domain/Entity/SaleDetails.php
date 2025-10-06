<?php

namespace Domain\Entity;

use GuzzleHttp\RetryMiddleware;

class SaleDetails extends BaseEntity
{
    private $sale_id;
    private $item_type;
    private $product_code;
    private $id_product;
    private $id_services;
    private $id_reception;
    private $id_room;
    private $description;
    private $quantity;
    private $unit_value;
    private $unit_price;
    private $total_value;
    private $igv;
    private $total_amount;
    private $cod_producto;
    private $unidad;
    private $mto_valor_unitario;
    private $mto_base_igv;
    private $porcentaje_igv;
    private $tip_afe_igv;
    private $total_impuestos;
    private $mto_valor_venta;
    private $mto_precio_unitario;
    private $id_user;
    private $pendingP;
    private $isPaid;
    private $discount;
    protected array $requiredFields = [
        'cod_producto',
        'unidad',
        'quantity',
        'mto_valor_unitario',
        'description',
        'mto_base_igv',
        'porcentaje_igv',
        'igv',
        'tip_afe_igv',
        'total_impuestos',
        'mto_valor_venta',
        'mto_precio_unitario'
    ];
    public function get_discount()
    {
        return $this->discount;
    }
    public function set_discount($discount)
    {
        $this->discount = $discount;
    }
    public function  get_id_user()
    {
        return $this->id_user;
    }
    public function set_id_user($id_user)
    {
        $this->id_user = $id_user;
    }
    public function get_pendingP()
    {
        return $this->pendingP;
    }
    public function set_pendingP($pendingP)
    {
        $this->pendingP = $pendingP;
    }
    public function get_isPaid()
    {
        return $this->isPaid;
    }
    public function set_isPaid($isPaid)
    {
        $this->isPaid = $isPaid;
    }
    public function get_sale_id()
    {
        return $this->sale_id;
    }

    public function set_sale_id($sale_id)
    {
        $this->sale_id = $sale_id;
    }

    public function get_item_type()
    {
        return $this->item_type;
    }

    public function set_item_type($item_type)
    {
        $this->item_type = $item_type;
    }

    public function get_product_code()
    {
        return $this->product_code;
    }

    public function set_product_code($product_code)
    {
        $this->product_code = $product_code;
    }

    public function get_id_product()
    {
        return $this->id_product;
    }

    public function set_id_product($id_product)
    {
        $this->id_product = $id_product;
    }

    public function get_id_services()
    {
        return $this->id_services;
    }

    public function set_id_services($id_services)
    {
        $this->id_services = $id_services;
    }

    public function get_id_reception()
    {
        return $this->id_reception;
    }

    public function set_id_reception($id_reception)
    {
        $this->id_reception = $id_reception;
    }

    public function get_id_room()
    {
        return $this->id_room;
    }

    public function set_id_room($id_room)
    {
        $this->id_room = $id_room;
    }

    public function get_description()
    {
        return $this->description;
    }

    public function set_description($description)
    {
        $this->description = $description;
    }



    public function get_quantity()
    {
        return $this->quantity;
    }

    public function set_quantity($quantity)
    {
        $this->quantity = $quantity;
    }



    public function get_unit_value()
    {
        return $this->unit_value;
    }

    public function set_unit_value($unit_value)
    {
        $this->unit_value = $unit_value;
    }

    public function get_unit_price()
    {
        return $this->unit_price;
    }

    public function set_unit_price($unit_price)
    {
        $this->unit_price = $unit_price;
    }

    public function get_total_value()
    {
        return $this->total_value;
    }

    public function set_total_value($total_value)
    {
        $this->total_value = $total_value;
    }

    public function get_igv()
    {
        return $this->igv;
    }

    public function set_igv($igv)
    {
        $this->igv = $igv;
    }

    public function get_total_amount()
    {
        return $this->total_amount;
    }

    public function set_total_amount($total_amount)
    {
        $this->total_amount = $total_amount;
    }
    public function get_cod_producto()
    {
        return $this->cod_producto;
    }

    public function set_cod_producto($cod_producto)
    {
        $this->cod_producto = $cod_producto;
        return $this;
    }

    public function get_unidad()
    {
        return $this->unidad;
    }

    public function set_unidad($unidad)
    {
        $this->unidad = $unidad;
        return $this;
    }



    public function get_mto_valor_unitario()
    {
        return $this->mto_valor_unitario;
    }

    public function set_mto_valor_unitario($mto_valor_unitario)
    {
        $this->mto_valor_unitario = $mto_valor_unitario;
        return $this;
    }



    public function get_mto_base_igv()
    {
        return $this->mto_base_igv;
    }

    public function set_mto_base_igv($mto_base_igv)
    {
        $this->mto_base_igv = $mto_base_igv;
        return $this;
    }

    public function get_porcentaje_igv()
    {
        return $this->porcentaje_igv;
    }

    public function set_porcentaje_igv($porcentaje_igv)
    {
        $this->porcentaje_igv = $porcentaje_igv;
        return $this;
    }

    public function get_tip_afe_igv()
    {
        return $this->tip_afe_igv;
    }

    public function set_tip_afe_igv($tip_afe_igv)
    {
        $this->tip_afe_igv = $tip_afe_igv;
        return $this;
    }

    public function get_total_impuestos()
    {
        return $this->total_impuestos;
    }

    public function set_total_impuestos($total_impuestos)
    {
        $this->total_impuestos = $total_impuestos;
        return $this;
    }

    public function get_mto_valor_venta()
    {
        return $this->mto_valor_venta;
    }

    public function set_mto_valor_venta($mto_valor_venta)
    {
        $this->mto_valor_venta = $mto_valor_venta;
        return $this;
    }

    public function get_mto_precio_unitario()
    {
        return $this->mto_precio_unitario;
    }

    public function set_mto_precio_unitario($mto_precio_unitario)
    {
        $this->mto_precio_unitario = $mto_precio_unitario;
        return $this;
    }
}
