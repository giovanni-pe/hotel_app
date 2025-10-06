<?php
require_once __DIR__ . '/../../vendor/autoload.php';
use Infrastructure\Repository\Web\PaymentMethodRepository;
use Service\Payment\Web\PaymentMethodService;

(new class {

    public function run(): void
    {
        try {
            $this->authenticateUser();

            $repository = new PaymentMethodRepository();
            $service = new PaymentMethodService($repository);
            
            $activeMethods = $service->getActivePaymentMethods();
            
            header('Content-Type: application/json');
            echo json_encode([
                'status' => true,
                'auth' => true,
                'msg' => 'Success',
                'data' => array_map(function($method) {
                    return [
                        'id' => $method->get_id(),
                        'method_name' => $method->get_method_name(),
                        'status' => $method->get_status()
                    ];
                }, $activeMethods)
            ]);

        } catch (\Exception $e) {
            echo json_encode([
                'status' => false,
                'auth' => false,
                'msg' => $e->getMessage(),
                'data' => []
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
})->run();