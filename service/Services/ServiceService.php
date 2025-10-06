<?php

namespace Service\Services;

use Domain\Entity\Service;
use Infrastructure\Repository\ServiceRepository;

class ServiceService
{
    private ServiceRepository $serviceRepository;
    public function __construct(
        ServiceRepository $serviceRepository,
    ) {
        $this->serviceRepository = $serviceRepository;
    }
    public function getServicesByReservationId(int $id): array
    {
        $result = $this->serviceRepository->findById($id);
        if (!is_array($result))throw new \Exception("Service with ID {$id} not found.");
        return $result;
    }
    public function saveServiceTransactional(Service $service, $connection): array
    {
        return $this->serviceRepository->saveTransactional($service, $connection);
    }

    public function getServiceById(int $id): Service
    {
        $result = $this->serviceRepository->findById($id);
        if ($result === null ) {
            throw new \Exception("Service with ID {$id} not found.");
        }
        return $result;
    }
}
