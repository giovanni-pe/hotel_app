<?php
namespace Service\Accountant;

class ReportParams {
    private $start_date;
    private $end_date;
    private $report_type;
    private $payment_type;
    public function getStartDate() {
        return $this->start_date;
    }

    public function getEndDate() {
        return $this->end_date;
    }

    public function getReportType() {
        return $this->report_type;
    }

    public function getPaymentType() {
        return $this->payment_type;
    }
    public function setStartDate($start_date) {
        $this->start_date = $start_date;
    }

    public function setEndDate($end_date) {
        $this->end_date = $end_date;
    }

    public function setReportType($report_type) {
        $this->report_type = $report_type;
    }

    public function setPaymentType($payment_type) {
        $this->payment_type = $payment_type;
    }
    public function toArray(): array {
        return get_object_vars($this);
    }
    public static function fromArray(array $data): self {
        $instance = new self();
        
        foreach ($data as $key => $value) {
            if (property_exists($instance, $key)) {
                $instance->$key = $value;
            }
        }
        
        return $instance;
    }
}

