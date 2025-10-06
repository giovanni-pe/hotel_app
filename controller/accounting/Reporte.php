<?php
class Reporte {
    private $start_date;
    private $end_date;
    private $report_type;
    private $payment_type;


    public static function fromArray(array $data) {
        // Validar que las fechas no estén vacías
        if (empty($data['start_date'])) {
            throw new Exception("La fecha de inicio es requerida.");
        }
        if (empty($data['end_date'])) {
            throw new Exception("La fecha de fin es requerida.");
        }

        // Validar formato de las fechas (YYYY-MM-DD)
        if (!self::isValidDate($data['start_date'])) {
            throw new Exception("La fecha de inicio no tiene un formato válido (YYYY-MM-DD).");
        }
        if (!self::isValidDate($data['end_date'])) {
            throw new Exception("La fecha de fin no tiene un formato válido (YYYY-MM-DD).");
        }

        $reporte = new self();
        $reporte->setStartDate($data['start_date']);
        $reporte->setEndDate($data['end_date']);

        // Puedes asignar report_type y payment_type si quieres, sin validar
        if (isset($data['report_type'])) {
            $reporte->setReportType($data['report_type']);
        }
        if (isset($data['payment_type'])) {
            $reporte->setPaymentType($data['payment_type']);
        }

        return $reporte;
    }

    private static function isValidDate($date) {
        $d = DateTime::createFromFormat('Y-m-d', $date);
        return $d && $d->format('Y-m-d') === $date;
    }

    // Getters y Setters
    public function getStartDate() { return $this->start_date; }
    public function getEndDate() { return $this->end_date; }
    public function getReportType() { return $this->report_type; }
    public function getPaymentType() { return $this->payment_type; }

    public function setStartDate($start_date) { $this->start_date = $start_date; }
    public function setEndDate($end_date) { $this->end_date = $end_date; }
    public function setReportType($report_type) { $this->report_type = $report_type; }
    public function setPaymentType($payment_type) { $this->payment_type = $payment_type; }
}
