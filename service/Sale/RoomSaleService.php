<?php

namespace Service\Sale;

use Exception;
use Domain\Constant\SaleConstants;
use Domain\Entity\Sale;
use Domain\Entity\SaleDetails;
use Domain\Entity\Product;
use Infrastructure\Repository\SaleRepository;
use Infrastructure\Repository\SaleDetailsRepository;
use Service\Series\SeriesService;
use Service\Cash\CashService;
use Service\Product\ProductService;
use DateTime;
use DateInterval;
use App\Traits\SaleDetailCalculatorTrait;
use Domain\Enum\Currency;
use Domain\Enum\PaymentTerm;
use Domain\Enum\PayStatus;
use Service\Client\ClientService;
use Domain\Entity\Client;
use GuzzleHttp\Promise\Is;
use Infrastructure\Transaction\TransactionManager;
use Service\Payment\PaymentManager;
use Service\Payment\PaymentDto;

use function DI\get;

class RoomSaleService
{

    use SaleDetailCalculatorTrait;
    private TransactionManager $transactionManager;
    private SaleRepository $saleRepository;
    private SaleDetailsRepository $saleDetailsRepository;
    private SeriesService $seriesService;
    private ProductService $productService;
    private CashService $cashService;
    private ClientService $clientService;
    private ?PaymentManager $paymentManager;

    public function __construct(
        TransactionManager $transactionManager,
        SaleRepository $saleRepository,
        SaleDetailsRepository $saleDetailsRepository,
        SeriesService $seriesService,
        ProductService $productService,
        CashService $cashService,
        ClientService $clientService,
        ?PaymentManager $paymentManager = null,

    ) {
        $this->transactionManager = $transactionManager;
        $this->saleRepository = $saleRepository;
        $this->saleDetailsRepository = $saleDetailsRepository;
        $this->seriesService = $seriesService;
        $this->productService = $productService;
        $this->cashService = $cashService;
        $this->clientService = $clientService;
        $this->paymentManager = $paymentManager;
    }


    public function registerRoomSale(
        int $idClient,
        int $idRoom,
        int $idReception,
        int $idUser,
        array $sales,
        ?int $idPaymetod,
        ?int $cashboxId,
        ?PaymentDto $paymentDto = null
    ): array {
        return $this->transactionManager->transactional(function ($connection) use ($idClient, $idRoom, $idReception, $idUser, $sales, $idPaymetod, $cashboxId, $paymentDto) {

            if (!$this->cashService->isCashboxOpen($idUser)) {
                throw new Exception('Caja no está aperturada.');
            }

            $productsServicesAmount = 0;
            $roomAmount = 0;
            $existingSale = $this->saleRepository->findSaleByClientRoomReception($idClient, $idRoom, $idReception);
            if ($existingSale instanceof Sale) {
                $existingSale->setCashboxId($cashboxId);
                $sale = $existingSale;
                $result = $this->processSaleItems($sale, $sales, $connection,$idUser);
                $productsServicesAmount = $result['products_services_amount'];
                $roomAmount = $result['room_amount'];
                $advances=$result['advances'];
                $currentAmount = $sale->get_amount() ?? 0;
                $sale->set_amount($currentAmount + $productsServicesAmount + $roomAmount+$advances);
                $result = $this->saleRepository->saveTransactional($sale, $connection);
                if (!$result['status']) {
                    throw new Exception('Error al actualizar la venta.');
                }
            } else {
                $client = $this->clientService->getClientById($idClient);
                $sale = $this->createNewSale($client, $idRoom, $idReception, $idUser, $idPaymetod);
                $sale->setCashboxId($cashboxId);

                $resultSave = $this->saleRepository->saveTransactional($sale, $connection);
                if (!isset($resultSave['status']) || !$resultSave['status']) {
                    throw new Exception('Error al registrar la venta.');
                }
                $saleId = $resultSave['data'] ?? null;
                if (!$saleId) {
                    throw new Exception('No se recibió un ID de venta válido.');
                }
                $sale->set_id($saleId);
                $result = $this->processSaleItems($sale, $sales, $connection,$idUser);
                $productsServicesAmount = $result['products_services_amount'];
                $roomAmount = $result['room_amount'];
                $currentAmount = $sale->get_amount() ?? 0;
                $advances=$result['advances'];
                $sale->set_amount($currentAmount + $productsServicesAmount + $roomAmount + $advances);
                $resultUpdate = $this->saleRepository->saveTransactional($sale, $connection);
                if (!$resultUpdate['status']) {
                    throw new Exception('Error al guardar la venta con el monto actualizado.');
                }
            }


            $paymentResult = null;
            if ($paymentDto !== null) {
                $paymentEntities = $this->paymentManager->preparePaymentEntities($paymentDto);
                $paymentResult = $this->paymentManager->processPaymentEntities(
                    $sale->get_id(),
                    $paymentEntities['payment'],
                    $paymentEntities['details'],
                    $connection
                );
            }

            $this->cashService->updateSalesAmountTransactional($idUser, $productsServicesAmount, $connection);
            $this->cashService->updateLodgingAmountTransactional($idUser, $roomAmount, $connection);
            return [
                'status' => true,
                'msg' => 'Venta registrada correctamente.',
                'data' => ['sale_id' => $sale->get_id()]
            ];
        });
    }


    private function createNewSale(Client $client, int $idRoom, int $idReception, int $idUser, ?int $idPaymetod): Sale
    {

        $denomination = $client->get_name() . ' ' . $client->get_last_name();
        $sale = new Sale();
        $sale->set_id_operation_type(SaleConstants::TYPE_OPERATION_VENTA_INTERNA);
        $sale->set_id_currency(Currency::PEN->value);
        $sale->set_id_client($client->get_id());
        $sale->set_denomination($denomination);
        $sale->set_document_number($client->get_dni());
        $sale->set_id_room($idRoom);
        $sale->set_id_reception($idReception);
        $sale->set_id_user($idUser);
        $sale->set_series_correlative('NOT_EMIT');

        $sale->set_id_payment_method($idPaymetod);
        $now = new DateTime();
        $sale->set_emission_date($now->format('Y-m-d H:i:s'));
        $sale->set_expiration_date($now->add(new DateInterval('P2D'))->format('Y-m-d H:i:s'));
        $sale->set_series('not_invoice');
        $sale->set_correlative('0');
        $sale->set_isPaid(0);
        $sale->validate();

        return $sale;
    }


    private function processSaleItems(Sale $sale, array $items, $connection,$idUser): array
    {
        $totalProductsServicesAmount = 0.0;
        $totalRoomAmount = 0.0;
        $advances=0.0;

        foreach ($items as $itemData) {
            $item = $this->createRoomSaleItemDTOFromData($itemData);

            $this->createSaleDetail(
                $sale,
                $item->idProduct,
                $item->idService,
                $item->quantity,
                $item->unitPrice,
                $item->name,
                $item->pendingP,
                $item->isPaid,
                $item->idRoom,
                $connection,
                $item->discount,
                $item->getAdvance(),
                $idUser
            );


            if ($item->idRoom) {
                if ($item->getAdvance()) {
                    $totalRoomAmount += $item->calculateAmount() - $item->getAdvance();
                    $advances +=$item->getAdvance();
                } else {
                    $totalRoomAmount += $item->calculateAmount();
                }
            } else {
                if (!$item->pendingP) {
                    $totalProductsServicesAmount += $item->calculateAmount();
                }
            }
        }

        return [
            'products_services_amount' => $totalProductsServicesAmount,
            'room_amount' => $totalRoomAmount,
            'advances'=>$advances,
        ];
    }

    private function createRoomSaleItemDTOFromData(array $data): RoomSaleItemDTO
    {

        return new RoomSaleItemDTO(
            $data['id_product'] ?? null,
            $data['id_service'] ?? null,
            $data['quantity'] ?? 0,
            $data['unit_price'],
            $data['name'] ?? '',
            $data['pendingP'],
            $data['isPaid'] ?? '',
            $data['id_room'] ?? null,
            $data['discount'] ?? null,
            $data['advance'] ?? null,
        );
    }


    private function createSaleDetail(
        Sale $sale,
        ?int $idProduct,
        ?int $idService,
        int $quantity,
        float $unitPrice,
        string $description,
        bool $isPending,
        $isPaid,
        ?int $idRoom,
        $conection,
        ?float $discount,
        ?float $advance,
        ?int $idUser,
    ): void {
        $detail = new SaleDetails();
        $detail->set_sale_id($sale->get_id());
        $detail->set_id_room($sale->get_id_room());
        $detail->set_id_reception($sale->get_id_reception());
        $detail->set_description($description);
        $detail->set_mto_valor_unitario($unitPrice);
        $status = SaleConstants::DETAIL_STATUS_PENDING;
        $isPaid = $isPending ? PayStatus::PENDING->value : PayStatus::PAID->value;
        $isPending = $isPending ? PaymentTerm::PAY_AT_CHECKOUT->value : PaymentTerm::PAY_IN_ADVANCE->value;
        $detail->set_status($status);
        $detail->set_pendingP($isPending);
        $detail->set_isPaid($isPaid);
        $montoTotal = $unitPrice * $quantity;
        $detail->set_mto_base_igv($montoTotal);
        $detail->set_quantity($quantity);
        if ($idProduct) {
            $product = $this->productService->findProductById($idProduct);
            if ($product instanceof Product) {
                $detail->set_id_product($idProduct);
                $detail->set_cod_producto('PROD' . str_pad($idProduct, 5, '0', STR_PAD_LEFT));
                $detail->set_item_type(SaleConstants::ITEM_TYPE_PRODUCT);
                $detail->set_unidad($product->get_unidad());
                $type_affectation = $product->get_type_affecction_id();
                $detail->set_tip_afe_igv($type_affectation);
                $detail = $this->applyTaxesToDetail($detail);
                $detail->set_mto_valor_venta($montoTotal);
                $detail->set_discount($discount);
                $this->decreaseStock($product, $quantity, $conection);
            } else {
                throw new Exception('Producto no válido.');
            }
        } elseif ($idService) {
            $detail->set_tip_afe_igv(SaleConstants::TIPO_AFEC_IGV_EXONERADA);
            $detail->set_id_services($idService);
            $detail->set_item_type(SaleConstants::ITEM_TYPE_SERVICE);
            $detail->set_cod_producto('SERV' . str_pad($idService, 5, '0', STR_PAD_LEFT));
            $detail->set_unidad(SaleConstants::UNIT_GENERIC_SERVICE);
            $detail->set_porcentaje_igv(0);
            $detail->set_igv(0);
            $detail->set_total_impuestos(0);
            $detail->set_mto_valor_venta($montoTotal);
            $detail->set_mto_precio_unitario($unitPrice);
            $detail->set_discount($discount);
        } elseif ($idRoom) {
            $detail->set_tip_afe_igv(SaleConstants::TIPO_AFEC_IGV_EXONERADA);
            $detail->set_item_type(SaleConstants::ITEM_TYPE_ROOM);
            $detail->set_cod_producto('ROOM' . str_pad($idRoom, 5, '0', STR_PAD_LEFT));
            $detail->set_unidad(SaleConstants::UNIT_GENERIC_SERVICE);
            $detail->set_porcentaje_igv(0);
            $detail->set_igv(0);
            $detail->set_total_impuestos(0);
            $detail->set_mto_valor_venta($montoTotal);
            $detail->set_mto_precio_unitario($unitPrice);
            $detail->set_discount($discount);
        }
        $errors = $detail->validate();
        if (!empty($errors)) {
            throw new Exception(implode(', ', $errors));
        }
        $saveResult = $this->saleDetailsRepository->saveTransactional($detail, $conection);
        if (!$saveResult['status']) {
            throw new Exception('No se pudo guardar el detalle de venta.' . $saveResult['msg']);
        }
    }
    private function decreaseStock($product, $quantity, $conection)
    {
        $stock_available = ($product->get_stock() - $quantity) >= 0 ? true : false;
        if ($stock_available) {
            $this->productService->updateProductStock($product, -$quantity, $conection);
        } else {
            throw new Exception('Stock Insuficiente: ' . $product->get_name());
        }
    }
    private function applyTaxesToDetail(SaleDetails $detail): SaleDetails
    {
        $igv_percent = $this->obtenerPorcentajeIgv($detail->get_tip_afe_igv());
        $detail->set_porcentaje_igv($igv_percent);
        $igv = $this->calcularIgv($detail->get_mto_base_igv(), $igv_percent);
        $detail->set_igv($igv);
        $detail->set_total_impuestos($igv);
        $unit_price = $this->calcularMontoUnitarioConIgv($detail->get_mto_valor_unitario(), $igv_percent);
        $detail->set_mto_precio_unitario($unit_price);
        return $detail;
    }
}
