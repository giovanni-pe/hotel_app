<?php

namespace Service\Cash;

require_once __DIR__ . '/../../models/model_cash.php';

use Cash;
use Infrastructure\Repository\CashRepository;
use Domain\Entity\Cash as ECash;
use Exception;

class CashService
{
    private Cash $cashboxModel;
    private CashRepository $cashRepository;


    public function __construct()
    {
        $this->cashboxModel = new Cash();
        $this->cashRepository = new CashRepository();
    }


    public function isCashboxOpen(int $idUser): bool
    {
        $state = $this->cashRepository->checkCashboxState($idUser);
        return ($state === 'open');
    }


    public function updateSalesAmount(int $idUser, float $totalAmount): void
    {

        $this->cashboxModel->updateSalesAmountRoom($idUser, $totalAmount);
    }
    public function updateLodgingAmount(int $idUser, float $totalAmount): void
    {

        $this->cashboxModel->updateLodgingAmount($idUser, $totalAmount);
    }
    public function updateLodgingAmountTransactional(int $idUser, float $amount, $connection): array
    {
        if (!$this->isCashboxOpen($idUser)) {
            return [
                'status' => false,
                'auth' => true,
                'msg' => 'La caja no está abierta. Abra la caja primero.',
                'data' => ''
            ];
        }

        return $this->cashRepository->updateLodgingAmountTransactional($idUser, $amount, $connection);
    }
    public function updateSalesAmountTransactional(int $idUser, float $amount, $connection): array
    {
        if (!$this->isCashboxOpen($idUser)) {
            return [
                'status' => false,
                'auth' => true,
                'msg' => 'La caja no está abierta. Abra la caja primero.',
                'data' => ''
            ];
        }

        return $this->cashRepository->updateSalesAmountRoomTransactional($idUser, $amount, $connection);
    }

    public function findById(int $id): ?ECash
    {
        $cash = $this->cashRepository->findById($id);
        if (!$cash instanceof ECash) throw new Exception("caja no encontrada");
        return $cash;
    }

    public function updateCashTransactional(ECash $cash, $connection)
    {
        $response = $this->cashRepository->saveTransactional($cash, $connection);
        if (!$response['status']) throw new Exception("error updating cash");
    }
    public function updateCash(ECash $cash)
    {
        $response = $this->cashRepository->save($cash);
        if (!$response['status']) throw new Exception("error updating cash");
    }
}
