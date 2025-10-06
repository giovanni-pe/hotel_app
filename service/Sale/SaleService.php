<?php

namespace Service\Sale;

use App\Sunat\SunatResponseDto;
use Domain\Entity\Sale;
use Exception;
use Infrastructure\Repository\SaleRepository;
use Infrastructure\Repository\SaleDetailsRepository;


class SaleService
{
    private SaleRepository $saleRepository;
    private SaleDetailsRepository $saleDetailsRepository;

    public function __construct(SaleRepository $saleRepository, SaleDetailsRepository $saleDetailsRepository)
    {
        $this->saleRepository = $saleRepository;
        $this->saleDetailsRepository = $saleDetailsRepository;
    }
    public function getSaleById(int $id): Sale
    {
        $sale = $this->saleRepository->findById($id);

        if (!$sale) {
            throw new Exception("Venta no encontrada.");
        }
        return $sale;
    }

    public function saveSale(Sale $sale): array
    {
        try {
            $result = $this->saleRepository->save($sale);

            if (!$result['status']) {
                throw new Exception("Error al guardar la venta");
            }

            return [
                'status' => true,
                'msg' => 'Venta guardada exitosamente.',
                'data' => $result['data']
            ];
        } catch (Exception $e) {
            return [
                'status' => false,
                'msg' => 'Error al guardar la venta: ' . $e->getMessage(),
                'data' => null
            ];
        }
    }

    public function getSaleDetailsBySaleId(int $saleId): array
    {
        $result = $this->saleDetailsRepository->findBySaleId($saleId);

        if (!$result || empty($result['data'])) {
            throw new Exception("Detalles de la venta no encontrados.");
        }

        return $result['data'];
    }



    public function updateSalesWhitResponseSunat(SunatResponseDto $dto): array
    {
        try {
            $sale = $this->saleRepository->findById($dto->id_sales);

            if (!$sale instanceof Sale) {
                throw new Exception("Venta no encontrada o tipo incorrecto con ID: {$dto->id_sales}");
            }

            $sale->set_sunatStatus($dto->sunatStatus);
            $sale->set_sunatCode($dto->sunatCode);
            $sale->set_sunatMessage($dto->sunatMessage);
            $sale->set_xml_name($dto->xmlName);
            $sale->set_xml_base64($dto->xmlBase64);
            $sale->set_cdr_base64($dto->cdrBase64);
            $sale->set_cdr_name($dto->cdrName);
            $sale->set_voucher_status($dto->voucherStatus);
            $sale->set_isSubmit($dto->isSubmit);

            $result = $this->saleRepository->save($sale);

            if (!$result['status']) {
                throw new Exception("Error al actualizar la venta con la respuesta de SUNAT");
            }

            return [
                'status' => true,
                'msg' => 'Venta actualizada correctamente con la respuesta de SUNAT.',
                'data' => $result['data']
            ];
        } catch (Exception $e) {
            return [
                'status' => false,
                'msg' => 'Error al actualizar la venta: ' . $e->getMessage(),
                'data' => null
            ];
        }
    }

    public function findSaleByClientRoomReceptionId(int $clientId, int $roomId, int $receptionId): ?Sale
    {
        $sale = $this->saleRepository->findSaleByClientRoomReception($clientId, $roomId, $receptionId);
        if (!$sale instanceof Sale) throw new Exception("Venta no encontrada con el cliente ID: $clientId, habitación ID: $roomId y recepción ID: $receptionId");
        return $sale;
    }
    public function saveSaleTransactional(Sale $sale, $connection): array
    {
        $result = $this->saleRepository->saveTransactional($sale, $connection);
        if (!$result['status']) throw new Exception("Error al guardar la venta");
        return [ 'status' => true,'msg' => 'Venta guardada exitosamente.','data' => $result['data']];
    }
    public function findSaleByReceptionId(int $receptionId ): ?Sale
    {
        $sale = $this->saleRepository->findSaleByReceptionId($receptionId);
        if (!$sale instanceof Sale) throw new Exception("Venta no encontrada con la recepción ID: $receptionId");
        return $sale;
    }
}
