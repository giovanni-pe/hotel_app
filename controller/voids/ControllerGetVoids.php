<?php
declare(strict_types=1);
header('Content-Type: application/json; charset=utf-8');

use Infrastructure\Repository\VoidedDocumentRepository;
require_once __DIR__ . '/../../vendor/autoload.php';
session_start();

if (!isset($_SESSION['username'])) {
    echo json_encode(['status' => false, "auth" => false, 'msg' => 'unauthorized']);
    exit;
}

try {
    
    $params     = isset($_GET['params']) ? json_decode($_GET['params'], true, 512, JSON_THROW_ON_ERROR) : [];
    $date_init  = $params['date_init']  ?? null; 
    $date_end   = $params['date_end']   ?? null; 
    $search     = trim($params['search'] ?? '');

    $repo = new VoidedDocumentRepository();
    $rows = $repo->listVoids([
        'date_init' => $date_init,
        'date_end'  => $date_end,
        'search'    => $search,
    ]);

    echo json_encode(['status' => true, 'data' => $rows], JSON_UNESCAPED_UNICODE);
} catch (Throwable $e) {
    http_response_code(500);
    echo json_encode(['status' => false, 'msg' => $e->getMessage()]);
}
