<?php

namespace Domain\Entity;

class Sale extends BaseEntity
{
    private $idClient;
    private $idRoom;
    private $idUser;
    private $idProduct;
    private $idReception;
    private $idService;
    private $amount;
    private $quantity;
    private $description;
    private $pendingP;
    private $time;
    private $photo;
    private $isPaid;
    private $idSerie;
    private $idCurrency;
    private $idPaymentMethod;
    private $idOperationType;
    private $idTypeReceipt;
    private $series;
    private $correlative;
    private $seriesCorrelative;
    private $emissionDate;
    private $emissionTime;
    private $expirationDate;
    private $subtotal;
    private $totalIgv;
    private $totalTaxedOperations;
    private $totalExemptOperations;
    private $totalUnaffectedOperations;
    private $freeOperations;
    private $discountFactor;
    private $discount;
    private $exchangeRate;
    private $icbper;
    private $sunatStatus;
    private $sunatCode;
    private $sunatMessage;
    private $xmlName;
    private $xmlBase64;
    private $cdrBase64;
    private $voucherStatus;
    private $selvaGoods;
    private $selvaServices;
    private $isSubmit;
    private $cdrName;
    private $ticketPdfUrl;
    private $denomination;
    private $documentNumber;
    private $totalPaid;
    private $changeDue;
    private $clientDocumentTypeCode;
    private $clientAddress;
    private $clientPhoneNumber;
    private $cashboxId;

    private $id;
    private $createdAt;
    private $updatedAt;

    /* ===== Compatibilidad con antiguos get_xxx()/set_xxx() ===== */
    public function __call($name, $arguments)
    {
        if (preg_match('/^(get|set)_[a-z0-9_]+$/', $name)) {
            $parts = explode('_', $name, 2);
            $prefix = $parts[0]; // get|set
            $snake  = $parts[1];
            $camel  = str_replace(' ', '', ucwords(str_replace('_', ' ', $snake)));
            $method = $prefix . $camel;
            if (method_exists($this, $method)) {
                return $this->$method(...$arguments);
            }
        }
        throw new \BadMethodCallException("Método {$name} no existe");
    }

    /* ===== Getters/Setters en camelCase ===== */
    public function getCashboxId() { return $this->cashboxId; }
    public function setCashboxId($v) { $this->cashboxId = $v; }

    public function getClientAddress() { return $this->clientAddress; }
    public function setClientAddress($v) { $this->clientAddress = $v; }

    public function getClientPhoneNumber() { return $this->clientPhoneNumber; }
    public function setClientPhoneNumber($v) { $this->clientPhoneNumber = $v; }

    public function getClientDocumentTypeCode() { return $this->clientDocumentTypeCode; }
    public function setClientDocumentTypeCode($v) { $this->clientDocumentTypeCode = $v; }

    public function getTotalPaid() { return $this->totalPaid; }
    public function setTotalPaid($v) { $this->totalPaid = $v; }

    public function getChangeDue() { return $this->changeDue; }
    public function setChangeDue($v) { $this->changeDue = $v; }

    public function getDenomination() { return $this->denomination; }
    public function setDenomination($v) { $this->denomination = $v; }

    public function getDocumentNumber() { return $this->documentNumber; }
    public function setDocumentNumber($v) { $this->documentNumber = $v; }

    public function getTicketPdfUrl() { return $this->ticketPdfUrl; }
    public function setTicketPdfUrl($v) { $this->ticketPdfUrl = $v; }

    public function getId() { return $this->id; }
    public function setId($v) { $this->id = $v; }

    public function getIdClient() { return $this->idClient; }
    public function setIdClient($v) { $this->idClient = $v; }

    public function getIdRoom() { return $this->idRoom; }
    public function setIdRoom($v) { $this->idRoom = $v; }

    public function getIdUser() { return $this->idUser; }
    public function setIdUser($v) { $this->idUser = $v; }

    public function getIdProduct() { return $this->idProduct; }
    public function setIdProduct($v) { $this->idProduct = $v; }

    public function getIdReception() { return $this->idReception; }
    public function setIdReception($v) { $this->idReception = $v; }

    public function getIdService() { return $this->idService; }
    public function setIdService($v) { $this->idService = $v; }

    public function getAmount() { return $this->amount; }
    public function setAmount($v) { $this->amount = $v; }

    public function getQuantity() { return $this->quantity; }
    public function setQuantity($v) { $this->quantity = $v; }

    public function getDescription() { return $this->description; }
    public function setDescription($v) { $this->description = $v; }

    public function getPendingP() { return $this->pendingP; }
    public function setPendingP($v) { $this->pendingP = $v; }

    public function getTime() { return $this->time; }
    public function setTime($v) { $this->time = $v; }

    public function getPhoto() { return $this->photo; }
    public function setPhoto($v) { $this->photo = $v; }

    public function getIsPaid() { return $this->isPaid; }
    public function setIsPaid($v) { $this->isPaid = $v; }

    public function getCreatedAt() { return $this->createdAt; }
    public function setCreatedAt($v) { $this->createdAt = $v; }

    public function getUpdatedAt() { return $this->updatedAt; }
    public function setUpdatedAt($v) { $this->updatedAt = $v; }

    public function getIdSerie() { return $this->idSerie; }
    public function setIdSerie($v) { $this->idSerie = $v; }

    public function getIdCurrency() { return $this->idCurrency; }
    public function setIdCurrency($v) { $this->idCurrency = $v; }

    public function getIdPaymentMethod() { return $this->idPaymentMethod; }
    public function setIdPaymentMethod($v) { $this->idPaymentMethod = $v; }

    public function getIdOperationType() { return $this->idOperationType; }
    public function setIdOperationType($v) { $this->idOperationType = $v; }

    public function getIdTypeReceipt() { return $this->idTypeReceipt; }
    public function setIdTypeReceipt($v) { $this->idTypeReceipt = $v; }

    public function getSeries() { return $this->series; }
    public function setSeries($v) { $this->series = $v; }

    public function getCorrelative() { return $this->correlative; }
    public function setCorrelative($v) { $this->correlative = $v; }

    public function getSeriesCorrelative() { return $this->seriesCorrelative; }
    public function setSeriesCorrelative($v) { $this->seriesCorrelative = $v; }

    public function getEmissionDate() { return $this->emissionDate; }
    public function setEmissionDate($v) { $this->emissionDate = $v; }

    public function getEmissionTime() { return $this->emissionTime; }
    public function setEmissionTime($v) { $this->emissionTime = $v; }

    public function getExpirationDate() { return $this->expirationDate; }
    public function setExpirationDate($v) { $this->expirationDate = $v; }

    public function getSubtotal() { return $this->subtotal; }
    public function setSubtotal($v) { $this->subtotal = $v; }

    public function getTotalIgv() { return $this->totalIgv; }
    public function setTotalIgv($v) { $this->totalIgv = $v; }

    public function getTotalTaxedOperations() { return $this->totalTaxedOperations; }
    public function setTotalTaxedOperations($v) { $this->totalTaxedOperations = $v; }

    public function getTotalExemptOperations() { return $this->totalExemptOperations; }
    public function setTotalExemptOperations($v) { $this->totalExemptOperations = $v; }

    public function getTotalUnaffectedOperations() { return $this->totalUnaffectedOperations; }
    public function setTotalUnaffectedOperations($v) { $this->totalUnaffectedOperations = $v; }

    public function getFreeOperations() { return $this->freeOperations; }
    public function setFreeOperations($v) { $this->freeOperations = $v; }

    public function getDiscountFactor() { return $this->discountFactor; }
    public function setDiscountFactor($v) { $this->discountFactor = $v; }

    public function getDiscount() { return $this->discount; }
    public function setDiscount($v) { $this->discount = $v; }

    public function getExchangeRate() { return $this->exchangeRate; }
    public function setExchangeRate($v) { $this->exchangeRate = $v; }

    public function getIcbper() { return $this->icbper; }
    public function setIcbper($v) { $this->icbper = $v; }

    public function getSunatStatus() { return $this->sunatStatus; }
    public function setSunatStatus($v) { $this->sunatStatus = $v; }

    public function getSunatCode() { return $this->sunatCode; }
    public function setSunatCode($v) { $this->sunatCode = $v; }

    public function getSunatMessage() { return $this->sunatMessage; }
    public function setSunatMessage($v) { $this->sunatMessage = $v; }

    public function getXmlName() { return $this->xmlName; }
    public function setXmlName($v) { $this->xmlName = $v; }

    public function getXmlBase64() { return $this->xmlBase64; }
    public function setXmlBase64($v) { $this->xmlBase64 = $v; }

    public function getCdrBase64() { return $this->cdrBase64; }
    public function setCdrBase64($v) { $this->cdrBase64 = $v; }

    public function getVoucherStatus() { return $this->voucherStatus; }
    public function setVoucherStatus($v) { $this->voucherStatus = $v; }

    public function getSelvaGoods() { return $this->selvaGoods; }
    public function setSelvaGoods($v) { $this->selvaGoods = $v; }

    public function getSelvaServices() { return $this->selvaServices; }
    public function setSelvaServices($v) { $this->selvaServices = $v; }

    public function getIsSubmit() { return $this->isSubmit; }
    public function setIsSubmit($v) { $this->isSubmit = $v; }

    public function getCdrName() { return $this->cdrName; }
    public function setCdrName($v) { $this->cdrName = $v; }
}
