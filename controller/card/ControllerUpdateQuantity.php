<?php
require_once __DIR__ . '/../../vendor/autoload.php';
use App\Traits\SaleDetailCalculatorTrait;

session_start();

(new class {
   use SaleDetailCalculatorTrait;
    public function processRequest()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (isset($_SESSION['username'])) {
                if (!isset($_SESSION['cart'])) {
                    http_response_code(400);
                    echo json_encode(['status' => false, 'message' => 'Cart does not exist.']);
                    exit;
                }

 
                $productId = isset($_POST['id']) ? intval($_POST['id']) : null;
                $delta = isset($_POST['delta']) ? intval($_POST['delta']) : null;

                if (!$productId || $delta === null) {
                    http_response_code(400);
                    echo json_encode(['status' => false, 'message' => 'Invalid input data.']);
                    exit;
                }

                $cart = $_SESSION['cart'];
                $productFound = false;

                foreach ($cart['products'] as $index => &$product) {
                    if ($product['id'] == $productId) {
                        $newQuantity = $product['cantidad'] + $delta;

                        if ($newQuantity < 0) {
                            echo json_encode(['status' => false, 'message' => 'Quantity cannot be less than 0.']);
                            exit;
                        }

                        // Actualizar o eliminar el producto
                        if ($newQuantity === 0) {
                            echo json_encode([
                                'status' => true,
                                'cart' => $cart,
                                'message' => 'The quantity for this product is now 1. Please confirm if you want to remove it.'
                            ]);
                            exit; 
                        } else {
                            $product['cantidad'] = $newQuantity;
                            $baseAmount = $product['cantidad'] * $product['precio_unitario'];
                            $product['total_producto'] = $baseAmount;
                        }

                        $productFound = true;
                        break;
                    }
                }
                unset($product); // Limpia la referencia creada por &$product

                if (!$productFound) {
                    http_response_code(404);
                    echo json_encode(['status' => false, 'message' => 'Product not found in cart.']);
                    exit;
                }

                // Recalcular los totales del carrito con base en el tipo de afectación
                $subtotal = 0;
                $igv = 0;
                foreach ($cart['products'] as $product) {
                    $porcentajeIgv =$this->obtenerPorcentajeIgv($product['type_affectation']);
                    $igv +=  $this->calcularIgv($product['total_producto'],$porcentajeIgv);
                    $subtotal += $product['total_producto'];  // Subtotal sin IGV
                }

                // Calcular el total con IGV
                $total = $subtotal + $igv;

                // Actualizar los valores del carrito en la sesión
                $cart['subtotal'] = $subtotal;
                $cart['igv'] = $igv;
                $cart['total'] = $total;

                $_SESSION['cart'] = $cart;  // Guardar el carrito actualizado en la sesión

                echo json_encode(['status' => true, 'cart' => $cart]);
            } else {
                http_response_code(403);
                echo json_encode(['status' => false, 'message' => 'Unauthorized. Please log in.']);
            }
        } else {
            http_response_code(405);
            echo json_encode(['status' => false, 'message' => 'Method not allowed.']);
        }
    }

    

})->processRequest();
