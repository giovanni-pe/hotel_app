<?php

require_once __DIR__ . '/../../vendor/autoload.php';

use Infrastructure\Repository\ReceptionRepository;

(new class {

    public function run(): void
    {
        try {
            $this->authenticateUser();

            $draw = isset($_POST['draw']) ? (int)$_POST['draw'] : 0;
            $start = isset($_POST['start']) ? (int)$_POST['start'] : 0;
            $length = isset($_POST['length']) ? (int)$_POST['length'] : 10;
            $startDate = $_POST['min_date'] ?? null;
            $endDate = $_POST['max_date'] ?? null;
            $repo = new ReceptionRepository();

            $allData = $repo->getMinceturReport($startDate, $endDate);

            $recordsTotal = count($allData);
            $recordsFiltered = $recordsTotal;

            $pagedData = array_slice($allData, $start, $length);
            
            header('Content-Type: application/json');
            echo json_encode([
                'status' => true,
                'auth' => true,
                'msg' => 'Success',
                'draw' => $draw,
                'recordsTotal' => $recordsTotal,
                'recordsFiltered' => $recordsFiltered,
                'data' => $pagedData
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
