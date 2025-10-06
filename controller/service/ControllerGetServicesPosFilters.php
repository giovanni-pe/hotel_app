<?php
require_once __DIR__."/../../vendor/autoload.php";

use UseCase\Service\SearchServiceCase;
session_start();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (true) {
        try {
            setcookie("activo", 1, time() + 3600);
            $searchTerm = isset($_POST['searchTerm']) ? htmlspecialchars($_POST['searchTerm'], ENT_QUOTES, 'UTF-8') : null;
            $minPrice = isset($_POST['minPrice']) ? ((float)$_POST['minPrice'] === 0.0 ? 0.11 : (float)$_POST['minPrice']) : null;
            $maxPrice = isset($_POST['maxPrice']) ? (float)$_POST['maxPrice'] : null;
            $page = isset($_POST['page']) ? (int)$_POST['page'] : 1;
            $perPage = isset($_POST['perPage']) ? (int)$_POST['perPage'] : 10;
            $categoryId = isset($_POST['category_id']) ? (int)$_POST['category_id'] : null;

            if ($perPage <= 0) {
                throw new Exception("El parámetro 'perPage' debe ser mayor a 0.");
            }
            $searchServicesUseCase = new SearchServiceCase();
            $params = [
                'searchTerm' => $searchTerm,
                'minPrice' => $minPrice,
                'maxPrice' => $maxPrice,
                'page' => $page,
                'perPage' => $perPage,
                'category_id' => $categoryId
            ];
            $Services = $searchServicesUseCase->execute($params);
            echo json_encode([
                'status' => 'success',
                'data' => $Services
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
