<?php

namespace Domain\Entity;



class Sale extends BaseEntity
{

    private $id_client;
    private $id_room;
    private $id_user;
    private $id_product;
    private $id_reception;
    private $id_service;
    private $amount;
    private $quantity;
    private $description;
    private $pendingP;
    private $time;
    private $photo;
    private $isPaid;
    private $id_serie;
    private $id_currency;
    private $id_payment_method;
    private $id_operation_type;
    private $id_typeReceipt;
    private $series;
    private $correlative;
    private $series_correlative;
    private $emission_date;
    private $emission_time;
    private $expiration_date;
    private $subtotal;
    private $total_igv;
    private $totalTaxedOperations;
    private $totalExemptOperations;
    private $totalUnaffectedOperations;
    private $free_operations;
    private $discount_factor;
    private $discount;
    private $exchange_rate;
    private $icbper;
    private $sunatStatus;
    private $sunatCode;
    private $sunatMessage;
    private $xml_name;
    private $xml_base64;
    private $cdr_base64;
    private $voucher_status;
    private $selva_goods;
    private $selva_services;
    private $isSubmit;
    private $cdr_name;
    private $ticket_pdf_url;
    private $denomination;
    private $document_number;
    private $total_paid;
    private $change_due;
    private $client_document_type_code;
    private $client_address;
    private $client_phone_number;
    private $cashbox_id;


    public function getCashboxId()
    {
        return $this->cashbox_id;
    }

    public function setCashboxId($cashbox_id)
    {
        $this->cashbox_id = $cashbox_id;
    }


    public function get_client_address()
    {
        return $this->client_address;
    }
    public function set_client_address($client_address)
    {
        $this->client_address = $client_address;
    }
    public function get_client_phone_number()
    {
        return $this->client_phone_number;
    }
    public function set_client_phone_number($client_phone_number)
    {
        $this->client_phone_number = $client_phone_number;
    }

    public function get_client_document_type_code()
    {
        return $this->client_document_type_code;
    }
    public function set_client_document_type_code($client_document_type_code)
    {
        $this->client_document_type_code = $client_document_type_code;
    }
    public function get_total_paid()
    {
        return $this->total_paid;
    }
    public function set_total_paid($total_paid)
    {
        $this->total_paid = $total_paid;
    }
    public function get_change_due()
    {
        return $this->change_due;
    }
    public function set_change_due($change_due)
    {
        $this->change_due = $change_due;
    }

    public function get_denomination()
    {
        return $this->denomination;
    }
    public function set_denomination($denomination)
    {
        $this->denomination = $denomination;
    }
    public function get_document_number()
    {
        return $this->document_number;
    }
    public function set_document_number($document_number)
    {
        $this->document_number = $document_number;
    }
    public function get_ticket_pdf_url()
    {
        return $this->ticket_pdf_url;
    }
    public function set_ticket_pdf_url($ticket_pdf_url)
    {
        $this->ticket_pdf_url = $ticket_pdf_url;
    }
    public function get_id()
    {
        return $this->id;
    }

    public function set_id($id)
    {
        $this->id = $id;
    }

    public function get_id_client()
    {
        return $this->id_client;
    }

    public function set_id_client($id_client)
    {
        $this->id_client = $id_client;
    }

    public function get_id_room()
    {
        return $this->id_room;
    }

    public function set_id_room($id_room)
    {
        $this->id_room = $id_room;
    }

    public function get_id_user()
    {
        return $this->id_user;
    }

    public function set_id_user($id_user)
    {
        $this->id_user = $id_user;
    }

    public function get_id_product()
    {
        return $this->id_product;
    }

    public function set_id_product($id_product)
    {
        $this->id_product = $id_product;
    }

    public function get_id_reception()
    {
        return $this->id_reception;
    }

    public function set_id_reception($id_reception)
    {
        $this->id_reception = $id_reception;
    }

    public function get_id_service()
    {
        return $this->id_service;
    }

    public function set_id_service($id_service)
    {
        $this->id_service = $id_service;
    }

    public function get_amount()
    {
        return $this->amount;
    }

    public function set_amount($amount)
    {
        $this->amount = $amount;
    }

    public function get_quantity()
    {
        return $this->quantity;
    }

    public function set_quantity($quantity)
    {
        $this->quantity = $quantity;
    }

    public function get_description()
    {
        return $this->description;
    }

    public function set_description($description)
    {
        $this->description = $description;
    }

    public function get_pendingP()
    {
        return $this->pendingP;
    }

    public function set_pendingP($pendingP)
    {
        $this->pendingP = $pendingP;
    }

    public function get_time()
    {
        return $this->time;
    }

    public function set_time($time)
    {
        $this->time = $time;
    }

    public function get_photo()
    {
        return $this->photo;
    }

    public function set_photo($photo)
    {
        $this->photo = $photo;
    }

    public function get_isPaid()
    {
        return $this->isPaid;
    }

    public function set_isPaid($isPaid)
    {
        $this->isPaid = $isPaid;
    }

    public function get_created_at()
    {
        return $this->created_at;
    }

    public function set_created_at($created_at)
    {
        $this->created_at = $created_at;
    }

    public function get_updated_at()
    {
        return $this->updated_at;
    }

    public function set_updated_at($updated_at)
    {
        $this->updated_at = $updated_at;
    }

    public function get_id_serie()
    {
        return $this->id_serie;
    }

    public function set_id_serie($id_serie)
    {
        $this->id_serie = $id_serie;
    }

    public function get_id_currency()
    {
        return $this->id_currency;
    }

    public function set_id_currency($id_currency)
    {
        $this->id_currency = $id_currency;
    }

    public function get_id_payment_method()
    {
        return $this->id_payment_method;
    }

    public function set_id_payment_method($id_payment_method)
    {
        $this->id_payment_method = $id_payment_method;
    }

    public function get_id_operation_type()
    {
        return $this->id_operation_type;
    }

    public function set_id_operation_type($id_operation_type)
    {
        $this->id_operation_type = $id_operation_type;
    }

    public function get_id_typeReceipt()
    {
        return $this->id_typeReceipt;
    }

    public function set_id_typeReceipt($id_typeReceipt)
    {
        $this->id_typeReceipt = $id_typeReceipt;
    }

    public function get_series()
    {
        return $this->series;
    }

    public function set_series($series)
    {
        $this->series = $series;
    }

    public function get_correlative()
    {
        return $this->correlative;
    }

    public function set_correlative($correlative)
    {
        $this->correlative = $correlative;
    }

    public function get_series_correlative()
    {
        return $this->series_correlative;
    }

    public function set_series_correlative($series_correlative)
    {
        $this->series_correlative = $series_correlative;
    }

    public function get_emission_date()
    {
        return $this->emission_date;
    }

    public function set_emission_date($emission_date)
    {
        $this->emission_date = $emission_date;
    }

    public function get_emission_time()
    {
        return $this->emission_time;
    }

    public function set_emission_time($emission_time)
    {
        $this->emission_time = $emission_time;
    }

    public function get_expiration_date()
    {
        return $this->expiration_date;
    }

    public function set_expiration_date($expiration_date)
    {
        $this->expiration_date = $expiration_date;
    }

    public function get_subtotal()
    {
        return $this->subtotal;
    }

    public function set_subtotal($subtotal)
    {
        $this->subtotal = $subtotal;
    }

    public function get_total_igv()
    {
        return $this->total_igv;
    }

    public function set_total_igv($total_igv)
    {
        $this->total_igv = $total_igv;
    }

    public function get_totalTaxedOperations()
    {
        return $this->totalTaxedOperations;
    }

    public function set_totalTaxedOperations($totalTaxedOperations)
    {
        $this->totalTaxedOperations = $totalTaxedOperations;
    }

    public function get_totalExemptOperations()
    {
        return $this->totalExemptOperations;
    }

    public function set_totalExemptOperations($totalExemptOperations)
    {
        $this->totalExemptOperations = $totalExemptOperations;
    }

    public function get_totalUnaffectedOperations()
    {
        return $this->totalUnaffectedOperations;
    }

    public function set_totalUnaffectedOperations($totalUnaffectedOperations)
    {
        $this->totalUnaffectedOperations = $totalUnaffectedOperations;
    }

    public function get_free_operations()
    {
        return $this->free_operations;
    }

    public function set_free_operations($free_operations)
    {
        $this->free_operations = $free_operations;
    }

    public function get_discount_factor()
    {
        return $this->discount_factor;
    }

    public function set_discount_factor($discount_factor)
    {
        $this->discount_factor = $discount_factor;
    }

    public function get_discount()
    {
        return $this->discount;
    }

    public function set_discount($discount)
    {
        $this->discount = $discount;
    }

    public function get_exchange_rate()
    {
        return $this->exchange_rate;
    }

    public function set_exchange_rate($exchange_rate)
    {
        $this->exchange_rate = $exchange_rate;
    }

    public function get_icbper()
    {
        return $this->icbper;
    }

    public function set_icbper($icbper)
    {
        $this->icbper = $icbper;
    }

    public function get_sunatStatus()
    {
        return $this->sunatStatus;
    }

    public function set_sunatStatus($sunatStatus)
    {
        $this->sunatStatus = $sunatStatus;
    }

    public function get_sunatCode()
    {
        return $this->sunatCode;
    }

    public function set_sunatCode($sunatCode)
    {
        $this->sunatCode = $sunatCode;
    }

    public function get_sunatMessage()
    {
        return $this->sunatMessage;
    }

    public function set_sunatMessage($sunatMessage)
    {
        $this->sunatMessage = $sunatMessage;
    }

    public function get_xml_name()
    {
        return $this->xml_name;
    }

    public function set_xml_name($xml_name)
    {
        $this->xml_name = $xml_name;
    }

    public function get_xml_base64()
    {
        return $this->xml_base64;
    }

    public function set_xml_base64($xml_base64)
    {
        $this->xml_base64 = $xml_base64;
    }

    public function get_cdr_base64()
    {
        return $this->cdr_base64;
    }

    public function set_cdr_base64($cdr_base64)
    {
        $this->cdr_base64 = $cdr_base64;
    }

    public function get_voucher_status()
    {
        return $this->voucher_status;
    }

    public function set_voucher_status($voucher_status)
    {
        $this->voucher_status = $voucher_status;
    }

    public function get_selva_goods()
    {
        return $this->selva_goods;
    }

    public function set_selva_goods($selva_goods)
    {
        $this->selva_goods = $selva_goods;
    }

    public function get_selva_services()
    {
        return $this->selva_services;
    }

    public function set_selva_services($selva_services)
    {
        $this->selva_services = $selva_services;
    }

    public function get_isSubmit()
    {
        return $this->isSubmit;
    }

    public function set_isSubmit($isSubmit)
    {
        $this->isSubmit = $isSubmit;
    }

    public function get_cdr_name()
    {
        return $this->cdr_name;
    }

    public function set_cdr_name($cdr_name)
    {
        $this->cdr_name = $cdr_name;
    }
}
