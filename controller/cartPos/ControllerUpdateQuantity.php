<?php

use UseCase\PosCard\UpdateCartItemUseCase;

session_start();
require_once __DIR__ . "/../../vendor/autoload.php";

use Infrastructure\Repository\ProductRepository;
use Infrastructure\Repository\ServiceRepository;
use App\Traits\JsonResponseTrait;

(new class {

    use JsonResponseTrait;

    public function run(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->responseError('Method not allowed.', 405);
            return;
        }

        if (!isset($_SESSION['username'])) {
            $this->responseError('Unauthorized. Please log in.', 401);
            return;
        }

        if (!isset($_SESSION['cartPos'])) {
            $this->responseError('cartPos does not exist.', 400);
            return;
        }
      

        $uniqueId = $_POST['unique_id'] ?? null;
        $delta = isset($_POST['delta']) ? intval($_POST['delta']) : null;

        if (!$uniqueId || $delta === null || !str_contains($uniqueId, '-')) {
            $this->responseError('Invalid input data.', 400);
            return;
        }

        $productRepository = new ProductRepository();
        $serviceRepository = new ServiceRepository();

        try {
            $useCase = new UpdateCartItemUseCase($_SESSION['cartPos'], $productRepository, $serviceRepository);
            $response = $useCase->execute($uniqueId, $delta);
            $this->responseSuccess('update_success', $response);
        } catch (\Exception $e) {
            $this->responseError($e->getMessage());
        }
    }

})->run();
