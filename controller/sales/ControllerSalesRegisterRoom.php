<?php

// Ajusta a tu sistema de autoload
require_once __DIR__ . '/../../vendor/autoload.php';

use Infrastructure\DataProvider\DataProvider;
use Service\Sale\RoomSaleService;
use Infrastructure\Repository\SaleRepository;
use Infrastructure\Repository\SaleDetailsRepository;
use Service\Series\SeriesService;
use Service\Product\ProductService;
use Service\Cash\CashService;
use App\Traits\JsonResponseTrait;
use Domain\Constant\SaleConstants;
use Infrastructure\Repository\ClientRepository;
use Infrastructure\Transaction\TransactionManager;
use Service\Client\ClientService;

(new class {

    use JsonResponseTrait;

    public function run(): void
    {
        try {
            // ------------------------------------------------------------------
            // 1. Verificar método HTTP
            // ------------------------------------------------------------------
            if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
                $this->responseError('Solo se permiten peticiones POST.', 405);
                return;
            }

            // ------------------------------------------------------------------
            // 2. Manejo de sesión y autenticación
            // ------------------------------------------------------------------
            session_start();
            if (!isset($_SESSION['username'])) {
                $this->responseError('No Autorizado', 403);
                return;
            }
            $cashboxId = $_SESSION['CASHBOX_ID'];
            // (Ejemplo) Activar una cookie si se requiere
            setcookie("activo", 1, time() + 3600);

            // ------------------------------------------------------------------
            // 3. Decodificar JSON desde $_POST["data"]
            // ------------------------------------------------------------------
            $jsonData = json_decode($_POST["data"] ?? '', true);
            if (empty($jsonData)) {
                throw new \Exception('Datos de la solicitud no válidos.');
            }

            // ------------------------------------------------------------------
            // 4. Extraer datos obligatorios
            // ------------------------------------------------------------------
            $idClient    = $jsonData["id_client"]    ?? null;
            $idRoom      = $jsonData["id_room"]      ?? null;
            $idReception = $jsonData["id_reception"] ?? null;
            $sales       = $jsonData["sales"]        ?? [];

            if (empty($sales)) {
                throw new \Exception('No hay compra para registrar.');
            }
            if (is_null($idClient) || is_null($idRoom) || is_null($idReception)) {
                throw new \Exception('Faltan datos obligatorios: cliente, habitación o recepción.');
            }

            // Usuario de la sesión
            $idUser = $_SESSION["iduser"] ?? null;
            if (is_null($idUser)) {
                throw new \Exception('Usuario no identificado en la sesión.');
            }

            // ------------------------------------------------------------------
            // 5. Instanciar repositorios y servicios necesarios
            // ------------------------------------------------------------------
            $saleRepository        = new SaleRepository();
            $saleDetailsRepository = new SaleDetailsRepository();
            $seriesService         = new SeriesService();
            $productService        = new ProductService(); 
            $cashService           = new CashService();
            $clientRepositoriy     = new ClientRepository();   
            $clientService         = new ClientService($clientRepositoriy);

            // Servicio principal con la lógica de negocio 
            $roomSaleService = new RoomSaleService( new TransactionManager(new DataProvider()),
                $saleRepository,
                $saleDetailsRepository,
                $seriesService,
                $productService,
                $cashService,
                $clientService,  
            );

            // ------------------------------------------------------------------
            // 6. Ejecutar la lógica de negocio (Use Case)
            // ------------------------------------------------------------------
            $result = $roomSaleService->registerRoomSale(
                $idClient,
                $idRoom,
                $idReception,
                $idUser,
                $sales,
                SaleConstants::PAY_METHOD_CONTADO,$cashboxId 
            );

            // ------------------------------------------------------------------
            // 7. Interpretar la respuesta del servicio y responder
            // ------------------------------------------------------------------
            if (!$result['status']) {
                // Error reportado por la capa de servicio
                throw new \Exception($result['msg']);
            }

            // Respuesta exitosa
            $this->responseSuccess($result['msg'], $result['data']);

        } catch (\Exception $e) {
            // Manejo de excepción genérica
            $this->responseError($e->getMessage(), 400);
        }
    }
})->run(); 