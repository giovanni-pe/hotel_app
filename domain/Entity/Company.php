<?php

namespace Domain\Entity;

class Company extends BaseEntity
{
    private $name;
    private $description;
    private $address;
    private $phone;
    private $currencyId;
    private $email;
    private $logo;
    private $banner;
    private $front;
    private $document_typeId;
    private $ruc;
    private $legal_name;
    private $currencySymbol;
    private $businessName;
    private $province;
    private $country;
    private $state;
    private $district;
    private $ubigeocode;
    private $printer;
    private $digital_Certificate;
    private $certificate_key;
    private $sol_user;
    private $sol_password;
    private $schema_name;
    private $domain;
    private $password;
    private $port;
    private $security;
    private $user_schema;
    private $tenant;
    private $isSelva;
    private $isServices;
    private $isProd;
    private $igvFactor;
    private $igvRate;
 

    public function get_id() { return $this->id; }
    public function set_id($id) { $this->id = $id; }

    public function get_name() { return $this->name; }
    public function set_name($name) { $this->name = $name; }

    public function get_description() { return $this->description; }
    public function set_description($description) { $this->description = $description; }

    public function get_address() { return $this->address; }
    public function set_address($address) { $this->address = $address; }

    public function get_phone() { return $this->phone; }
    public function set_phone($phone) { $this->phone = $phone; }

    public function get_currencyId() { return $this->currencyId; }
    public function set_currencyId($currencyId) { $this->currencyId = $currencyId; }

    public function get_email() { return $this->email; }
    public function set_email($email) { $this->email = $email; }

    public function get_logo() { return $this->logo; }
    public function set_logo($logo) { $this->logo = $logo; }

    public function get_banner() { return $this->banner; }
    public function set_banner($banner) { $this->banner = $banner; }

    public function get_front() { return $this->front; }
    public function set_front($front) { $this->front = $front; }

    public function get_document_typeId() { return $this->document_typeId; }
    public function set_document_typeId($document_typeId) { $this->document_typeId = $document_typeId; }

    public function get_ruc() { return $this->ruc; }
    public function set_ruc($ruc) { $this->ruc = $ruc; }

    public function get_legal_name() { return $this->legal_name; }
    public function set_legal_name($legal_name) { $this->legal_name = $legal_name; }

    public function get_currencySymbol() { return $this->currencySymbol; }
    public function set_currencySymbol($currencySymbol) { $this->currencySymbol = $currencySymbol; }

    public function get_businessName() { return $this->businessName; }
    public function set_businessName($businessName) { $this->businessName = $businessName; }

    public function get_province() { return $this->province; }
    public function set_province($province) { $this->province = $province; }

    public function get_country() { return $this->country; }
    public function set_country($country) { $this->country = $country; }

    public function get_state() { return $this->state; }
    public function set_state($state) { $this->state = $state; }

    public function get_district() { return $this->district; }
    public function set_district($district) { $this->district = $district; }

    public function get_ubigeocode() { return $this->ubigeocode; }
    public function set_ubigeocode($ubigeocode) { $this->ubigeocode = $ubigeocode; }

    public function get_printer() { return $this->printer; }
    public function set_printer($printer) { $this->printer = $printer; }

    public function get_digital_Certificate() { return $this->digital_Certificate; }
    public function set_digital_Certificate($digital_Certificate) { $this->digital_Certificate = $digital_Certificate; }

    public function get_certificate_key() { return $this->certificate_key; }
    public function set_certificate_key($certificate_key) { $this->certificate_key = $certificate_key; }

    public function get_schema_name() { return $this->schema_name; }
    public function set_schema_name($schema_name) { $this->schema_name = $schema_name; }

    public function get_domain() { return $this->domain; }
    public function set_domain($domain) { $this->domain = $domain; }

    public function get_password() { return $this->password; }
    public function set_password($password) { $this->password = $password; }

    public function get_port() { return $this->port; }
    public function set_port($port) { $this->port = $port; }

    public function get_security() { return $this->security; }
    public function set_security($security) { $this->security = $security; }

    public function get_user_schema() { return $this->user_schema; }
    public function set_user_schema($user_schema) { $this->user_schema = $user_schema; }

    public function get_tenant() { return $this->tenant; }
    public function set_tenant($tenant) { $this->tenant = $tenant; }

    public function get_isSelva() { return $this->isSelva; }
    public function set_isSelva($isSelva) { $this->isSelva = $isSelva; }

    public function get_isServices() { return $this->isServices; }
    public function set_isServices($isServices) { $this->isServices = $isServices; }

    public function get_isProd() { return $this->isProd; }
    public function set_isProd($isProd) { $this->isProd = $isProd; }

    public function get_created_at() { return $this->created_at; }
    public function set_created_at($created_at) { $this->created_at = $created_at; }

    public function get_updated_at() { return $this->updated_at; }
    public function set_updated_at($updated_at) { $this->updated_at = $updated_at; }

    public function get_status() { return $this->status; }
    public function set_status($status) { $this->status = $status; }
    public function get_igvFactor() { return $this->igvFactor; }
    public function set_igvFactor($igvFactor) { $this->igvFactor = $igvFactor; }

    public function get_igvRate() { return $this->igvRate; }
    public function set_igvRate($igvRate) { $this->igvRate = $igvRate; }

    public function get_sol_user() { return $this->sol_user; }
    public function set_sol_user($sol_user) { $this->sol_user = $sol_user; }

    public function get_sol_password() { return $this->sol_password; }
    public function set_sol_password($sol_password) { $this->sol_password = $sol_password; }
}