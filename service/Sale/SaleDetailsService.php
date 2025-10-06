<?php

namespace Service\Sale;

use Domain\Constant\SaleConstants;
use Domain\Entity\SaleDetails;
use Domain\Enum\PayStatus;
use Infrastructure\Repository\SaleDetailsRepository;
use Exception;


class SaleDetailsService
{
    private SaleDetailsRepository $saleDetailsRepository;

    public function __construct(SaleDetailsRepository $saleDetailsRepository)
    {
        $this->saleDetailsRepository = $saleDetailsRepository;
    }


    public function saveSaleDetailTrasactional(SaleDetails $saleDetail, $connection): array
    {
        $errors = $saleDetail->validate();
        if (!empty($errors)) throw new Exception("Error al guardar el detalle de venta: " . implode(", ", $errors));
        return $this->saleDetailsRepository->saveTransactional($saleDetail, $connection);
    }

    public function findDetailsBySaleId(int $saleId): array
    {
        return $this->saleDetailsRepository->findBySaleId($saleId);
    }


    public function getSaleDetailById(int $detailId): ?SaleDetails
    {

        return $this->saleDetailsRepository->findById($detailId);
    }


    public function updateDetailStatus(int $detailId, int $status, $connection = null): array
    {
        $detail = $this->getSaleDetailById($detailId);

        if (!$detail instanceof SaleDetails) {
            throw new Exception("Detalle de venta no encontrado");
        }
        return $this->saveSaleDetailTrasactional($detail, $connection);
    }
    public function updatePaymentStatus(int $detailId, int $isPaid, $connection = null): array
    {
        $detail = $this->getSaleDetailById($detailId);

        if (!$detail) throw new Exception("Detalle de venta no encontrado");
        $detail->set_isPaid($isPaid);

        return $this->saveSaleDetailTrasactional($detail, $connection);
    }


    public function calculateSaleTotals(int $saleId, $connection = null): array
    {
        $details = $this->findDetailsBySaleId($saleId);

        $totals = [
            'products' => 0,
            'services' => 0,
            'rooms' => 0,
            'total' => 0
        ];

        foreach ($details as $detail) {
            $amount = $detail->get_mto_valor_venta();

            switch ($detail->get_item_type()) {
                case SaleConstants::ITEM_TYPE_PRODUCT:
                    $totals['products'] += $amount;
                    break;
                case SaleConstants::ITEM_TYPE_SERVICE:
                    $totals['services'] += $amount;
                    break;
                case SaleConstants::ITEM_TYPE_ROOM:
                    $totals['rooms'] += $amount;
                    break;
            }

            $totals['total'] += $amount;
        }

        return $totals;
    }

    public function areAllDetailsPaid(int $saleId, $connection = null): bool
    {
        $details = $this->findDetailsBySaleId($saleId);

        foreach ($details as $detail) {
            if ($detail->get_isPaid() != PayStatus::PAID->value) {
                return false;
            }
        }

        return count($details) > 0;
    }


    public function getPendingDetails(int $saleId, $connection = null): array
    {
        $details = $this->findDetailsBySaleId($saleId);
        $pendingDetails = [];

        foreach ($details as $detail) {
            if ($detail->get_isPaid() != PayStatus::PAID->value) {
                $pendingDetails[] = $detail;
            }
        }

        return $pendingDetails;
    }


    public function calculatePendingAmount(int $saleId, $connection = null): float
    {
        $pendingDetails = $this->getPendingDetails($saleId, $connection);
        $total = 0;

        foreach ($pendingDetails as $detail) {
            $total += $detail->get_mto_valor_venta();
        }

        return $total;
    }
}
