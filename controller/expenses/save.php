<?php
declare(strict_types=1);

session_start();
header('Content-Type: application/json');
date_default_timezone_set('America/Lima');

require_once __DIR__ . '/../../../models/model_expenses.php';
function ok(array $payload): void {
    echo json_encode($payload, JSON_UNESCAPED_UNICODE);
}
function fail(string $msg, int $code = 400): void {
    http_response_code($code);
    echo json_encode(['status' => false, 'msg' => $msg], JSON_UNESCAPED_UNICODE);
}
function readJson(): array {
    $raw = file_get_contents('php://input') ?: '';
    $data = json_decode($raw, true);
    if (json_last_error() !== JSON_ERROR_NONE || !is_array($data)) {
        throw new RuntimeException('JSON inválido.');
    }
    return $data;
}
function requireFields(array $d, array $fields): void {
    foreach ($fields as $k => $label) {
        $key = is_string($k) ? $k : $label;
        $name = is_string($k) ? $label : $label;
        if (!isset($d[$key]) || $d[$key] === '' || $d[$key] === null) {
            throw new InvalidArgumentException("{$name} es obligatorio.");
        }
    }
}
function normalize(array $d): array {
    return [
        'id'                => isset($d['id']) ? (int)$d['id'] : null,
        'issue_date'        => (string)($d['issue_date'] ?? ''),
        'expenses_description' => (string)($d['expenses_description'] ?? ''),
        'expense_amount'    => (float)($d['expense_amout'] ?? 0),
        'type_expense'      => (int)($d['type_expense'] ?? 0),
        'expenses_chasbox'  => (int)($d['expenses_chasbox'] ?? 0),
        'type_document_id'  => isset($d['type_document_id']) ? (int)$d['type_document_id'] : null,
        'serie'             => isset($d['serie']) ? (string)$d['serie'] : null,
        'receipt_number'    => isset($d['receipt_number']) ? (string)$d['receipt_number'] : null,
        'provider_id'       => isset($d['provider_id']) ? (int)$d['provider_id'] : null,
    ];
}
function persistExpense(Expense $exp, bool $create, array $in, string $time, int $userId, int $status = 1): array {
    if ($create) {
        return $exp->Register_expense(
            $in['issue_date'],
            $in['expenses_description'],
            $in['expense_amount'],         // mapeo del typo
            $in['type_expense'],
            $in['expenses_chasbox'],
            $time,
            $userId,
            $status,
            $in['type_document_id'],
            $in['serie'],
            $in['receipt_number'],
            $in['provider_id']
        );
    }
    return $exp->Update_expense(
        (int)$in['id'],
        $in['issue_date'],
        $in['expenses_description'],
        $in['expense_amount'],           // mapeo del typo
        $in['type_expense'],
        $in['expenses_chasbox'],
        $time,
        $userId,
        $status,
        $in['type_document_id'],
        $in['serie'],
        $in['receipt_number'],
        $in['provider_id']
    );
}

/* ==== Controller ==== */
try {
    $data = readJson();

    requireFields($data, [
        'issue_date'           => 'La fecha de emisión',
        'expense_amout'        => 'El monto',                 
        'expenses_chasbox'     => 'La cuenta',
        'expenses_description' => 'La descripción',
        'type_expense'         => 'El tipo de gasto',
    ]);

    if (!isset($_SESSION['iduser'])) {
        throw new RuntimeException('Sesión inválida: id de usuario no encontrado.');
    }

    $in        = normalize($data);
    $isCreate  = empty($in['id']);
    $userId    = (int)$_SESSION['iduser'];
    $timeNow   = date('H:i:s');
    $status    = 1;

    $expense   = new Expense();
    $result    = persistExpense($expense, $isCreate, $in, $timeNow, $userId, $status);

    ok($result);
} catch (Throwable $e) {
    fail($e->getMessage(), $e->getCode() ?: 500);
}
