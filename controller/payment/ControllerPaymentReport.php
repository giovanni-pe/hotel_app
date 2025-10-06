<?php

require_once __DIR__ . '/../../vendor/autoload.php';
use Service\Payment\Web\PaymentService;
use Infrastructure\Repository\Web\PaymentRepository;

(new class {

    public function run(): void
    {
        try {
            $this->authenticateUser();

            $paymentRepository = new PaymentRepository();
            $paymentService = new PaymentService($paymentRepository);

            // Obtener los parámetros de la solicitud GET
            $start = $this->getPaginationParameter('start', 0);
            $length = $this->getPaginationParameter('length', 10);
            $search = $_GET['search']['value'] ?? null;
            $draw = $_GET['draw'] ?? 1;

            // Obtener filtros adicionales, manejando correctamente los valores numéricos
            $paymentStatus = isset($_GET['payment_status']) && $_GET['payment_status'] !== '' ? (int)$_GET['payment_status'] : null;
            $paymentMethod = $_GET['payment_method'] ?? null;
            $clientName = $_GET['client_name'] ?? null;
            
            // Convertir amountMin y amountMax a float si están presentes, de lo contrario, asignar null
            $amountMin = isset($_GET['amount_min']) && $_GET['amount_min'] !== '' ? (float)$_GET['amount_min'] : null;
            $amountMax = isset($_GET['amount_max']) && $_GET['amount_max'] !== '' ? (float)$_GET['amount_max'] : null;

            // Obtener fechas
            $startDate = $_GET['start_date'] ?? null;
            $endDate = $_GET['end_date'] ?? null;

            $createdAtStart =  $_GET['creation_start_date'] ?? null;
            $createdAtEnd =  $_GET['creation_end_date'] ?? null;

            // Llamar al servicio con todos los filtros
            $report = $paymentService->getPaymentReport(
                $start, $length, $search, $paymentStatus, $paymentMethod, 
                $clientName, $amountMin, $amountMax, $startDate, $endDate,$createdAtStart,$createdAtEnd
            );

            // Devolver la respuesta como JSON
            header('Content-Type: application/json');
            echo json_encode([
                'status' => true,
                'auth' => true,
                'msg' => 'Success',
                'draw' => $draw,
                'recordsTotal' => $report['recordsTotal'],
                'recordsFiltered' => $report['recordsFiltered'],
                'data' => $report['data']
            ]);
            

            

        } catch (\Exception $e) {
            echo json_encode([
                'status' => false,
                'auth' => false,
                'msg' => $e->getMessage(),
                'data' => ''
            ]);
        }
    }

    private function authenticateUser(): void
    {
        session_start();
        if (!isset($_SESSION['username'])) {
            throw new \Exception('Unauthorized access. Please log in.');
        }
        setcookie("activo", 1, time() + 3600);
    }

    private function getPaginationParameter(string $param, int $default): int
    {
        return isset($_GET[$param]) ? (int)$_GET[$param] : $default;
    }
})->run();
