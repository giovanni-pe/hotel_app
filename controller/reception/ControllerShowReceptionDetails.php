<?php
require_once __DIR__ . '/../../vendor/autoload.php';
use Infrastructure\Repository\ReceptionRepository;
use Service\Reception\ReceptionService;

(new class {

    public function run(): void
    {
        try {
            $id = $_GET['id'] ?? null;
            if (!$id)throw new \Exception('ID is required.');
            if (!is_numeric($id))throw new \Exception('ID must be a number.');
            
            $this->authenticateUser();

            $repository = new ReceptionRepository();
            $receptionService = new ReceptionService($repository);
            
            $reception = $receptionService->showReceptionDetailById($id);
            
            header('Content-Type: application/json');
            echo json_encode([
                'status' => true,
                'auth' => true,
                'msg' => 'Success',
                'data' => $reception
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
       
        
        setcookie("activo", 1, time() + 3600);
    }
})->run();