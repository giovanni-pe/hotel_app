<?php
require_once __DIR__ . '/../../vendor/autoload.php';
use Domain\Entity\Product;
use Infrastructure\Repository\ProductRepository;
use App\Traits\JsonResponseTrait;
use App\Traits\SaleDetailCalculatorTrait;
session_start();

(new class {
    use JsonResponseTrait, SaleDetailCalculatorTrait;

    public function processRequest()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $productId = $_POST['id'] ?? null;
            $name = $_POST['name'] ?? null;
            $quantity = (int)($_POST['cantidad'] ?? 0);
            $unitPrice = (float)($_POST['precio'] ?? 0);
            if (is_null($productId) || is_null($name) || $quantity <= 0 || $unitPrice < 0) {
                $this->responseError('Datos incompletos o inválidos');
                exit;
            }
            if (!isset($_SESSION['cart'])) {
                $_SESSION['cart'] = [
                    'products' => [],
                    'subtotal' => 0,
                    'igv' => 0,
                    'total' => 0
                ];
            }

            $cart = &$_SESSION['cart'];
            $productExists = false;
            foreach ($cart['products'] as &$product) {
                if ($product['id'] === $productId) {
                    $product['cantidad'] += $quantity;
                    $productExists = true;
                    break;
                }
            }
            if (!$productExists) {
                $product_repository = new ProductRepository();
                $productDb = $product_repository->findById($productId);

                if ($productDb instanceof Product) {
                    $cart['products'][] = [
                        'id' => $productId,
                        'name' => $name,
                        'unidad' => $productDb->get_unidad(),
                        'cantidad' => $quantity,
                        'precio_unitario' => $unitPrice,
                        "type_affectation" => $productDb->get_type_affecction_id()
                    ];
                } else {
                    $this->responseError('Producto no encontrado');
                    exit;
                }
            }
            $subtotal = 0;
            $igv = 0;
            foreach ($cart['products'] as &$product) {
                $product['total_producto'] = $this->calcularBaseIgv($product['cantidad'], $product['precio_unitario']);
                $subtotal += $product['total_producto'];
                $type_affectation= $product['type_affectation'];
                $porcentajeIgv = $this->obtenerPorcentajeIgv( $type_affectation);
                $product['mto_precio_unitario'] = $this->calcularMontoUnitarioConIgv($product['precio_unitario'], $porcentajeIgv);
                $product['igv']=$this->calcularIgv((float)$product['total_producto'],$porcentajeIgv);
                $igv += $product['igv'];
            }
            $total = $subtotal + $igv;
            $cart['subtotal'] = $subtotal;
            $cart['igv'] = $igv;
            $cart['total'] = $total;
            $_SESSION['cart'] = $cart; 
            $this->responseSuccess('Producto agregado correctamente al carrito', $cart);
        } else {

            $this->responseError('Método no permitido', 405);
        }
    }

})->processRequest(); 
