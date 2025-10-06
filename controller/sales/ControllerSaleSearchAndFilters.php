<?php
require_once __DIR__ . "/../../vendor/autoload.php";

use Infrastructure\Repository\SaleRepository;

session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_SESSION['username'])) { 
        try {
            setcookie("activo", 1, time() + 3600);

            // Obtener los parámetros de la solicitud POST y sanitizarlos
            $startDate = isset($_POST['startDate']) ? htmlspecialchars($_POST['startDate'], ENT_QUOTES, 'UTF-8') : null;
            $endDate = isset($_POST['endDate']) ? htmlspecialchars($_POST['endDate'], ENT_QUOTES, 'UTF-8') : null;
            $search = isset($_POST['search']) ? htmlspecialchars($_POST['search'], ENT_QUOTES, 'UTF-8') : null;
            $typeDocument = isset($_POST['typeDocument']) ? htmlspecialchars($_POST['typeDocument'], ENT_QUOTES, 'UTF-8') : null;

            // Validación de parámetros opcionales
            if ($startDate && !strtotime($startDate)) {
                throw new Exception("Formato de fecha de inicio inválido.");
            }
            if ($endDate && !strtotime($endDate)) {
                throw new Exception("Formato de fecha de fin inválido.");
            }

            // Instancia del repositorio
            $saleRepository = new SaleRepository();
            $sales = $saleRepository->findSalesByFilters($startDate, $endDate, $search, $typeDocument);

            echo json_encode([
                'status' => 'success',
                'data' => $sales
            ]);
        } catch (Exception $e) {
            echo json_encode([
                'status' => 'error',
                'message' => $e->getMessage()
            ]);
        }
    } else {
        echo json_encode([
            'status' => 'error',
            'auth' => false,
            'message' => 'No autorizado. Inicie sesión para continuar.'
        ]);
    }
} else {
    echo json_encode([
        'status' => 'error',
        'auth' => false,
        'message' => 'Método no permitido. Solo se acepta POST.'
    ]);
}
