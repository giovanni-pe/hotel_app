<?php

require_once __DIR__ . '/../../vendor/autoload.php';

use Service\Sale\SaleClientNotificationService;
use App\Traits\JsonResponseTrait;

(new class {

    use JsonResponseTrait; 

    public function run(): void
    {
        try {
            
            if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
                $this->responseError('Solo se permiten peticiones POST.', 405);
                return;
            }

            session_start();
            if (!isset($_SESSION['username'])) {
                $this->responseError('No Autorizado', 403);
                return;
            }
            $saleId = $_POST["sale_id"] ?? null;

            if (is_null($saleId)) {
                throw new \Exception('Falta el ID de la venta.');
            }

            $saleClientNotificationService = new SaleClientNotificationService();

           
           $response= $saleClientNotificationService->sendInvoiceEmissionNotificationBySaleId($saleId);
           
           if (!$response['status']) throw new \Exception($response['msg']);
           
            $this->responseSuccess('Comprobante enviado correctamente al cliente.');
        } catch (\Exception $e) {

            $this->responseError($e->getMessage(), 400);
        }
    }
})->run();
