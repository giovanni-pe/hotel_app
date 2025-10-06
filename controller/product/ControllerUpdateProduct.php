<?php
declare(strict_types=1);

session_start();
header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['status' => false, 'auth' => false, 'msg' => 'SOLO SE PUEDE POST.', 'data' => '', 'tipo' => 'alert-danger']);
    exit;
}
if (empty($_SESSION['username'])) {
    echo json_encode(['status' => false, 'auth' => false, 'msg' => 'No Autorizado', 'data' => '']);
    exit;
}

/* ============ Helpers ============ */
function ok(array $p): void { echo json_encode($p, JSON_UNESCAPED_UNICODE); }
function fail(string $m, int $code = 400): void {
    http_response_code($code);
    echo json_encode(['status' => false, 'auth' => false, 'msg' => $m, 'data' => ''], JSON_UNESCAPED_UNICODE);
    exit;
}
function requireFields(array $d, array $fields): void {
    foreach ($fields as $k => $label) {
        $key = is_string($k) ? $k : $label;
        if (!isset($d[$key]) || $d[$key] === '') fail("Error: {$label} es requerido.");
    }
}
function normalize(array $p): array {
    return [
        'id'                => isset($p['id']) ? trim((string)$p['id']) : '',
        'name'              => trim((string)($p['name'] ?? '')),
        'code'              => trim((string)($p['code'] ?? '')),
        'barcode'           => trim((string)($p['barcode'] ?? '')),
        'price'             => (float)($p['price'] ?? 0),
        'description'       => trim((string)($p['description'] ?? '')),
        'stock'             => (int)($p['stock'] ?? 0),
        'status'            => trim((string)($p['status'] ?? '')),
        'id_product_type'   => trim((string)($p['id_product_type'] ?? '')),
        'id_product_class'  => trim((string)($p['id_product_class'] ?? '')),
        'categoryId'        => null, // reservado
        'unidad'            => trim((string)($p['unidad'] ?? '')),
        'warehouseId'       => trim((string)($p['warehouseId'] ?? '')),
        'typeAffectationId' => trim((string)($p['typeAffectationId'] ?? '')),
        'isDeletePhoto'     => filter_var(($p['isDeletePhoto'] ?? false), FILTER_VALIDATE_BOOLEAN),
    ];
}
function ensureUploadDir(string $path): void {
    if (!is_dir($path) && !mkdir($path, 0775, true) && !is_dir($path)) {
        fail('No se pudo crear el directorio de imágenes.');
    }
}
function extFromMime(string $mime): ?string {
    return ['image/jpeg'=>'jpg','image/png'=>'png','image/gif'=>'gif'][$mime] ?? null;
}

/* ============ Cookie segura ============ */
setcookie('activo', '1', [
    'expires'  => time() + 3600,
    'path'     => '/',
    'secure'   => isset($_SERVER['HTTPS']),
    'httponly' => true,
    'samesite' => 'Lax',
]);

/* ============ Validación de entrada ============ */
$POST = $_POST; // no usamos htmlspecialchars: escapado es en salida, aquí validamos/casteamos
requireFields($POST, [
    'id_product_class'  => 'La clase del producto',
    'unidad'            => 'La unidad',
    'warehouseId'       => 'El ID del almacén',
    'typeAffectationId' => 'El ID de afectación',
    'name'              => 'Nombre del producto',
    'code'              => 'Código del producto',
    'barcode'           => 'Código de barras',
    'price'             => 'Precio',
    'stock'             => 'Stock',
]);

require_once __DIR__ . '/../../base/Controller_data.php';
if (trim((string)$POST['code']) !== clean_input_characters((string)$POST['code'])) {
    fail('Bad Request');
}

$in = normalize($POST);

require_once __DIR__ . '/../../../models/model_product.php';
$product = new Product();

/* ============ Foto actual / eliminación ============ */
$photoCurrent = $product->photoCurrentProduct($in['id']);
if ($in['isDeletePhoto'] === true) {
    if ($photoCurrent && file_exists($photoCurrent)) @unlink($photoCurrent);
    $photoCurrent = '';
}

/* ============ Manejo de upload (opcional) ============ */
$photoPath = '';
if (isset($_FILES['photo']) && $_FILES['photo']['error'] === UPLOAD_ERR_OK) {
    $mime = mime_content_type($_FILES['photo']['tmp_name']);
    $ext  = $mime ? extFromMime($mime) : null;
    if (!$ext) {
        // no cortamos el flujo: simplemente no guardamos foto
        $photoPath = '';
    } else {
        $uploadDirFs = __DIR__ . '/../../images/products/';
        $uploadDirRel = '../../images/products/'; // mantiene compatibilidad con tu app
        ensureUploadDir($uploadDirFs);
        $fileName = bin2hex(random_bytes(8)) . '.' . $ext;
        $dstFs    = $uploadDirFs . $fileName;
        $dstRel   = $uploadDirRel . $fileName;

        if (move_uploaded_file($_FILES['photo']['tmp_name'], $dstFs)) {
            $photoPath = $dstRel;
        }
    }
}

$photo = $photoPath !== '' ? $photoPath : ($photoCurrent ?: '');

/* ============ Persistencia ============ */
$response = $product->updateProduct(
    $in['id'],
    $in['name'],
    $in['code'],
    $in['barcode'],
    (string)$in['price'],
    $in['description'],
    (string)$in['stock'],
    $in['status'],
    $in['id_product_type'],
    $photo,
    $in['id_product_class'],
    $in['unidad'],
    $in['warehouseId'],
    $in['typeAffectationId']
);

ok($response);
