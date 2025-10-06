<?php

namespace Service\Sale;

use Domain\Entity\Sale;
use Domain\Entity\SaleDetails;
use Domain\Entity\Client;
use Domain\Constant\SaleConstants;
use Domain\Enum\Currency;
use Domain\Enum\PaymentTerm;
use Domain\Enum\PayStatus;
use Exception;
use DateTime;
use DateInterval;


class SaleManager
{
    private SaleService $saleService;
    private SaleDetailsService $saleDetailsService;

    public function __construct(
        SaleService $saleService,
        SaleDetailsService $saleDetailsService
    ) {
        $this->saleService = $saleService;
        $this->saleDetailsService = $saleDetailsService;
    }


    public function findSaleByClientRoomReception(int $clientId, int $roomId, int $receptionId): ?Sale
    {
        return $this->saleService->findSaleByClientRoomReceptionId($clientId, $roomId, $receptionId);
    }


    public function createNewSale(
        Client $client,
        int $roomId,
        int $receptionId,
        int $userId,
        ?int $paymentMethodId,
        int $cashboxId,
        $connection = null
    ): Sale {
        $sale = new Sale();
        $sale->set_id_operation_type(SaleConstants::TYPE_OPERATION_VENTA_INTERNA);
        $sale->set_id_currency(Currency::PEN->value);
        $sale->set_id_client($client->get_id());
        $sale->set_denomination($client->get_name() . ' ' . $client->get_last_name());
        $sale->set_document_number($client->get_dni());
        $sale->set_id_room($roomId);
        $sale->set_id_reception($receptionId);
        $sale->set_id_user($userId);
        $sale->set_series_correlative('NOT_EMIT');
        $sale->set_id_payment_method($paymentMethodId);

        $now = new DateTime();
        $sale->set_emission_date($now->format('Y-m-d H:i:s'));
        $sale->set_expiration_date($now->add(new DateInterval('P2D'))->format('Y-m-d H:i:s'));
        $sale->set_series('not_invoice');
        $sale->set_correlative('0');
        $sale->set_isPaid(0);
        $sale->setCashboxId($cashboxId);
        $sale->validate();

        $result = $this->saleService->saveSaleTransactional($sale, $connection);

        $sale->set_id($result['data']);
        return $sale;
    }


    public function updateSale(Sale $sale, $connection = null): bool
    {
        $result = $this->saleService->saveSaleTransactional($sale, $connection);
        return $result['status'];
    }


    public function createServiceDetail(
        Sale $sale,
        int $serviceId,
        string $serviceName,
        float $servicePrice,
        $connection = null
    ): bool {
        $detail = new SaleDetails();
        $detail->set_sale_id($sale->get_id());
        $detail->set_id_room($sale->get_id_room());
        $detail->set_id_reception($sale->get_id_reception());
        $detail->set_description($serviceName);
        $detail->set_mto_valor_unitario($servicePrice);
        $detail->set_status(SaleConstants::DETAIL_STATUS_PENDING);
        $detail->set_pendingP(1);
        $detail->set_isPaid(PayStatus::PENDING->value);
        $detail->set_mto_base_igv($servicePrice);
        $detail->set_quantity(1);

        $detail->set_tip_afe_igv(SaleConstants::TIPO_AFEC_IGV_EXONERADA);
        $detail->set_id_services($serviceId);
        $detail->set_item_type(SaleConstants::ITEM_TYPE_SERVICE);
        $detail->set_cod_producto('SERV' . str_pad($serviceId, 5, '0', STR_PAD_LEFT));
        $detail->set_unidad(SaleConstants::UNIT_GENERIC_SERVICE);
        $detail->set_porcentaje_igv(0);
        $detail->set_igv(0);
        $detail->set_total_impuestos(0);
        $detail->set_mto_valor_venta($servicePrice);
        $detail->set_mto_precio_unitario($servicePrice);

        $errors = $detail->validate();
        if (!empty($errors)) {
            throw new Exception('Error en detalle de servicio: ' . implode(', ', $errors));
        }

        $result = $this->saleDetailsService->saveSaleDetailTrasactional($detail, $connection);
        return $result['status'];
    }


    public function createRoomDetail(
        Sale $sale,
        int $roomId,
        string $roomNumber,
        string $startDate,
        string $endDate,
        int $days,
        float $roomPrice,
        float $discount = 0,
        $connection = null
    ): bool {
        $detail = new SaleDetails();
        $detail->set_sale_id($sale->get_id());
        $detail->set_id_room($sale->get_id_room());
        $detail->set_id_reception($sale->get_id_reception());
        $detail->set_description('HAB. ' . $roomNumber . ' - ' .
            date('d/m/Y', strtotime($startDate)) .
            ' al ' . date('d/m/Y', strtotime($endDate)) .
            ' (' . $days . 'd)');
        $detail->set_mto_valor_unitario($roomPrice - $discount);
        $detail->set_status(SaleConstants::DETAIL_STATUS_PENDING);
        $detail->set_pendingP(PaymentTerm::PAY_IN_ADVANCE->value);
        $detail->set_isPaid(PayStatus::PAID->value);
        $detail->set_mto_base_igv(($roomPrice - $discount) * $days);
        $detail->set_quantity($days);
        $detail->set_discount($discount);

        $detail->set_tip_afe_igv(SaleConstants::TIPO_AFEC_IGV_EXONERADA);
        $detail->set_item_type(SaleConstants::ITEM_TYPE_ROOM);
        $detail->set_cod_producto('ROOM' . str_pad($roomId, 5, '0', STR_PAD_LEFT));
        $detail->set_unidad(SaleConstants::UNIT_GENERIC_SERVICE);
        $detail->set_porcentaje_igv(0);
        $detail->set_igv(0);
        $detail->set_total_impuestos(0);
        $detail->set_mto_valor_venta(($roomPrice - $discount) * $days);
        $detail->set_mto_precio_unitario($roomPrice - $discount);

        $errors = $detail->validate();
        if (!empty($errors)) {
            throw new Exception('Error en detalle de habitación: ' . implode(', ', $errors));
        }

        $result = $this->saleDetailsService->saveSaleDetailTrasactional($detail, $connection);
        return $result['status'];
    }
    public function findSaleByReceptionId(int $receptionId): ?Sale
    {
        return $this->saleService->findSaleByReceptionId($receptionId);
    }
    public function createRoomExtensionDetail(
        Sale $sale,
        int $roomId,
        string $roomNumber,
        string $startDate,
        string $endDate,
        int $days,
        float $roomPrice,
        float $discount,
        int $isPending ,
        int $isPaid ,
        $connection 
    ): bool {
        $detail = new SaleDetails();
        $detail->set_sale_id($sale->get_id());
        $detail->set_id_room($sale->get_id_room());
        $detail->set_id_reception($sale->get_id_reception());
        $detail->set_description('EXTENSIÓN HAB. ' . $roomNumber . ' - ' .
            date('d/m/Y', strtotime($startDate)) .
            ' al ' . date('d/m/Y', strtotime($endDate)) .
            ' (' . $days . 'd)');
        $detail->set_mto_valor_unitario($roomPrice - $discount);
        $detail->set_status(SaleConstants::DETAIL_STATUS_PENDING);
        $detail->set_pendingP($isPending);
        $detail->set_isPaid($isPaid);
        $detail->set_mto_base_igv(($roomPrice - $discount) * $days);
        $detail->set_quantity($days);
        $detail->set_discount($discount);

        $detail->set_tip_afe_igv(SaleConstants::TIPO_AFEC_IGV_EXONERADA);
        $detail->set_item_type(SaleConstants::ITEM_TYPE_ROOM);
        $detail->set_cod_producto('ROOM_EXT' . str_pad($roomId, 5, '0', STR_PAD_LEFT));
        $detail->set_unidad(SaleConstants::UNIT_GENERIC_SERVICE);
        $detail->set_porcentaje_igv(0);
        $detail->set_igv(0);
        $detail->set_total_impuestos(0);
        $detail->set_mto_valor_venta(($roomPrice - $discount) * $days);
        $detail->set_mto_precio_unitario($roomPrice - $discount);

        $errors = $detail->validate();
        if (!empty($errors)) {
            throw new Exception('Error en detalle de extensión: ' . implode(', ', $errors));
        }

        $result = $this->saleDetailsService->saveSaleDetailTrasactional($detail, $connection);
        if(!$result['status']) throw new Exception('Error en detalle de extensión: ' . $result['msg']);
        return $result['status'];
    }
}
