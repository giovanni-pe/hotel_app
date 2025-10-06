<?php

namespace Service\Payment;

class PaymentDetailDto
{
    private $user_id;
    private $payment_id;
    private $description;
    private $amount;
    private $pay_mode_id;
    private $cash_id;
    private $point;
    private $status;

    public function __construct(
        int $user_id,
        $payment_id = null,
        string $description = '',
        float $amount = 0,
        int $pay_mode_id = 0,
        ?int $cash_id = null,
        string $point = 'recepcion',
        int $status = 1
    ) {
        $this->user_id = $user_id;
        $this->payment_id = $payment_id;
        $this->description = $description;
        $this->amount = $amount;
        $this->pay_mode_id = $pay_mode_id;
        $this->cash_id = $cash_id;
        $this->point = $point;
        $this->status = $status;
    }


    public function getUserId(): ?int
    {
        return $this->user_id;
    }

    public function getPaymentId(): ?int
    {
        return $this->payment_id;
    }

    public function getDescription(): string
    {
        return $this->description;
    }

    public function getAmount(): float
    {
        return $this->amount;
    }

    public function getPayModeId(): int
    {
        return $this->pay_mode_id;
    }

    public function getCashId(): ?int
    {
        return $this->cash_id;
    }

    public function getPoint(): string
    {
        return $this->point;
    }

    public function getStatus(): int
    {
        return $this->status;
    }

  

    public function setUserId(?int $id): self
    {
        $this->user_id = $id;
        return $this;
    }

    public function setPaymentId(?int $payment_id): self
    {
        $this->payment_id = $payment_id;
        return $this;
    }

    public function setDescription(string $description): self
    {
        $this->description = $description;
        return $this;
    }

    public function setAmount(float $amount): self
    {
        $this->amount = $amount;
        return $this;
    }

    public function setPayModeId(int $pay_mode_id): self
    {
        $this->pay_mode_id = $pay_mode_id;
        return $this;
    }

    public function setCashId(?int $cash_id): self
    {
        $this->cash_id = $cash_id;
        return $this;
    }

    public function setPoint(string $point): self
    {
        $this->point = $point;
        return $this;
    }

    public function setStatus(int $status): self
    {
        $this->status = $status;
        return $this;
    }

    public function toEntity(): \Domain\Entity\PaymentDetail
    {
        $entity = new \Domain\Entity\PaymentDetail();


        $entity->set_user_id($this->user_id);


        if ($this->payment_id !== null) {
            $entity->set_payment_id($this->payment_id);
        }

        $entity->set_description($this->description);
        $entity->set_amount($this->amount);
        $entity->set_pay_mode_id($this->pay_mode_id);

        if ($this->cash_id !== null) {
            $entity->set_cash_id($this->cash_id);
        }

        $entity->set_point($this->point);
        $entity->set_status($this->status);

        return $entity;
    }
}
