<?php

// Ajusta a tu sistema de autoload
require_once __DIR__ . '/../../vendor/autoload.php';


use Domain\Entity\Web\Payment;
use Service\Cash\CashService;
use App\Traits\JsonResponseTrait;
use Domain\Enum\PayStatus;
use Infrastructure\DataProvider\DataProvider;
use Service\Payment\PaymentDetailDto;
use Service\Services\ServiceService;
use Infrastructure\Repository\CashRepository;
use Infrastructure\Repository\ClientRepository;
use Infrastructure\Repository\PaymentDetailRepository;
use Infrastructure\Repository\SaleDetailsRepository;
use Infrastructure\Repository\SaleRepository;
use Infrastructure\Repository\ServiceRepository;
use Infrastructure\Repository\PaymentRepository;
use Infrastructure\Transaction\TransactionManager;
use Service\Client\ClientService;
use Service\Payment\PaymentDetailService;
use Service\Payment\PaymentDto;
use Service\Payment\PaymentManager;
use Service\Payment\PaymentService;
use Service\Product\ProductService;
use Service\Sale\RoomSaleService;
use Service\Series\SeriesService;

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

            $userId = $_SESSION['iduser'] ?? null;
            $cashboxId = $_SESSION['CASHBOX_ID'];
            setcookie("activo", 1, time() + 3600);
            $service_id = $_POST['service_id'] ?? null;
            $pay_mode_id = $_POST['pay_mode_id'] ?? null;
            $room_id = $_POST['room_id'] ?? null;
            $reception_id = $_POST['reception_id'] ?? null;
            $client_id = $_POST['client_id'] ?? null;
            if (!$service_id) {
                $this->responseError('El ID del servicio es requerido.', 400);
                return;
            }
            $cashBoxService = new CashService();
            if (!$cashBoxService->isCashboxOpen($userId)) {
                $this->responseError('La caja no está abierta. Abra la caja primero.', 400);
                return;
            }
            $servicesService = new  ServiceService(new ServiceRepository());
            $earlyAndLate = $servicesService->getServiceById($service_id);
            $saleRepository        = new SaleRepository();
            $sale=$saleRepository->findSaleByClientRoomReception($client_id, $room_id, $reception_id);
            if (!$sale) {
                $this->responseError('No se encontró una venta activa para el cliente, habitación y recepción especificados.', 404);
                return;
            }
            $items[] = [
                'id_service' => $earlyAndLate->get_id(),
                'quantity' => 1,
                'unit_price' => $earlyAndLate->get_price(),
                'name' => $earlyAndLate->get_name(),
                'pendingP' => 0.0,
                'isPaid' => 0,
                'discount' => 0,
            ];

            $paymentDto = new PaymentDto(null, $sale->get_id(), $earlyAndLate->get_price(), PayStatus::IN_PROGRESS->value);
            $detailDto = new PaymentDetailDto(
                $userId,
                null,
                $earlyAndLate->get_name(),
                $earlyAndLate->get_price(),
                $pay_mode_id,
                $cashboxId,
                'early_and_late',
                PayStatus::PAID->value,
            );
            $paymentDto->addPaymentDetail($detailDto);

            $saleDetailsRepository = new SaleDetailsRepository();
            $seriesService         = new SeriesService();
            $productService        = new ProductService();
            $cashService           = new CashService();
            $clientRepositoriy     = new ClientRepository();
            $clientService         = new ClientService($clientRepositoriy);
            $dataProvider          = new DataProvider();
            $paymentManager       = new   PaymentManager(new PaymentService(new PaymentRepository()), new PaymentDetailService(new PaymentDetailRepository()));

            $roomSaleService = new RoomSaleService(
                new TransactionManager($dataProvider),
                $saleRepository,
                $saleDetailsRepository,
                $seriesService,
                $productService,
                $cashService,
                $clientService,
                $paymentManager,
            );

            $result = $roomSaleService->registerRoomSale(
                $client_id,
                $room_id,
                $reception_id,
                $userId,
                $items,
                $pay_mode_id,
                $cashboxId,
                $paymentDto
            );

            $this->responseSuccess($result['msg'], $result['data']);
        } catch (\Exception $e) {

            $this->responseError($e->getMessage(), 400);
        }
    }
})->run();
