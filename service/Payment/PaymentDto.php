<?php

namespace Service\Payment;

class PaymentDto
{
    private $id;
    private $sales_id;
    private $total;
    private $status;
    private $payment_details = [];
    private $reservation_id;

    public function __construct(
        ?int $id = null,
        $sales_id = null,
        float $total = 0,
        int $status = 1,
        array $payment_details = [],
    ) {
        $this->id = $id;
        $this->sales_id = $sales_id;
        $this->total = $total;
        $this->status = $status;
        $this->payment_details = $payment_details;
    }

    public function getReservationId()
    {
        return $this->reservation_id;
    }
    public function setReservationId(int $reservation_id)
    {
        $this->reservation_id = $reservation_id;
    }
    public function getId(): ?int
    {
        return $this->id;
    }

    public function getSalesId(): ?int
    {
        return $this->sales_id;
    }


    public function getTotal(): float
    {
        return $this->total;
    }


    public function getStatus(): int
    {
        return $this->status;
    }

    public function getPaymentDetails(): array
    {
        return $this->payment_details;
    }


    public function setId(?int $id): self
    {
        $this->id = $id;
        return $this;
    }

    public function setSalesId(?int $sales_id): self
    {
        $this->sales_id = $sales_id;
        return $this;
    }



    public function setTotal(float $total): self
    {
        $this->total = $total;
        return $this;
    }


    public function setStatus(int $status): self
    {
        $this->status = $status;
        return $this;
    }

    public function setPaymentDetails(array $payment_details): self
    {
        $this->payment_details = $payment_details;
        return $this;
    }

    public function addPaymentDetail(PaymentDetailDto $detail): self
    {
        $this->payment_details[] = $detail;
        return $this;
    }

    public function toEntity(): \Domain\Entity\Payment
    {
        $entity = new \Domain\Entity\Payment();

        if ($this->id !== null) {
            $entity->set_id($this->id);
        }

        if ($this->sales_id !== null) {
            $entity->set_sales_id($this->sales_id);
        }

        $entity->set_total($this->total);


        $entity->set_status($this->status);

        return $entity;
    }
}
