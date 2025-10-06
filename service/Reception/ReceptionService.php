<?php

namespace Service\Reception;

use Infrastructure\Repository\ReceptionRepository;
use Exception;
use Domain\Entity\Reception;

class ReceptionService
{
    private ReceptionRepository $ReceptionRepository;


    public function __construct(ReceptionRepository $ReceptionRepository)
    {
        $this->ReceptionRepository = $ReceptionRepository;
    }

    public function showReceptionDetailById(int $id): ?array
    {
        $Reception = $this->ReceptionRepository->showReceptionDetailById($id);
        if (!$Reception) throw new Exception("Detalle no encontrado con el id: $id");
        return $Reception;
    }
    public function getMinceturReport($startDate, $endDate): array
    {
        $Reception = $this->ReceptionRepository->getMinceturReport($startDate, $endDate);
        if (!$Reception) throw new Exception("datos no encontrados");
        return $Reception;
    }
    public function createReceptionTransactional(Reception $recepcion, $connection): array
    {
        $result = $this->ReceptionRepository->saveTransactional($recepcion, $connection);
        if (!$result['status']) throw new Exception("Error al guardar la recepción");
        return $result;
    }
    public function updateReception(Reception $reception, $connection): array
    {
        $result = $this->ReceptionRepository->saveTransactional($reception, $connection);
        if (!$result['status']) throw new Exception("Error al actualizar la recepción");
        return $result;
    }
    public function findReceptionById(int $id): Reception
    {
        $reception = $this->ReceptionRepository->findById($id);
        if (!$reception) throw new Exception("Recepción no encontrada con el id: $id");
        return $reception;
    }
}
