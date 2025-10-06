<?php 

namespace Service\Invoice;

class InvoiceItem
{
    private $codItem;
    private $codUnidadItem;
    private $ctdUnidadItem;
    private $mtoValorUnitarioItem;
    private $desItem;
    private $tipAfeIGVItem;
    public function __construct($codItem, $codUnidadItem, $ctdUnidadItem, $mtoValorUnitarioItem, $desItem, $tipAfeIGVItem)
    {
        $this->codItem = $codItem;
        $this->codUnidadItem = $codUnidadItem;
        $this->ctdUnidadItem = $ctdUnidadItem;
        $this->mtoValorUnitarioItem = $mtoValorUnitarioItem;
        $this->desItem = $desItem;
        $this->tipAfeIGVItem = $tipAfeIGVItem;
    }

    public function getCodItem() {
        return $this->codItem;
    }

    public function setCodItem($codItem) {
        $this->codItem = $codItem;
    }

    public function getCodUnidadItem() {
        return $this->codUnidadItem;
    }

    public function setCodUnidadItem($codUnidadItem) {
        $this->codUnidadItem = $codUnidadItem;
    }

    public function getCtdUnidadItem() {
        return $this->ctdUnidadItem;
    }

    public function setCtdUnidadItem($ctdUnidadItem) {
        $this->ctdUnidadItem = $ctdUnidadItem;
    }

    public function getMtoValorUnitarioItem() {
        return $this->mtoValorUnitarioItem;
    }

    public function setMtoValorUnitarioItem($mtoValorUnitarioItem) {
        $this->mtoValorUnitarioItem = $mtoValorUnitarioItem;
    }

    public function getDesItem() {
        return $this->desItem;
    }

    public function setDesItem($desItem) {
        $this->desItem = $desItem;
    }

    public function getTipAfeIGVItem() {
        return $this->tipAfeIGVItem;
    }

    public function setTipAfeIGVItem($tipAfeIGVItem) {
        $this->tipAfeIGVItem = $tipAfeIGVItem;
    }
}
