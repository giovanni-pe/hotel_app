<?php

namespace Service\Cash;

use Exception;
use mysqli;

class CashManager
{
    private CashService $cashService;
    private ?int $currentUserId = null;


    public function __construct(CashService $cashService)
    {
        $this->cashService = $cashService;
        $this->initSession();
    }


    private function initSession(): void
    {
        if (session_status() == PHP_SESSION_NONE)session_start();
        setcookie("activo", 1, time() + 3600);
        if (!isset($_SESSION['username']))throw new Exception('User not logged in');
        $this->currentUserId = $_SESSION["iduser"] ?? null;
        if ($this->currentUserId === null) throw new Exception('User ID not found in session');
        
    }


    public function isCashboxOpen(): bool
    {
        return $this->cashService->isCashboxOpen($this->currentUserId);
    }



    public function updateLodgingAmountTransactional(float $amount, mysqli $connection): array
    {
        return $this->cashService->updateLodgingAmountTransactional($this->currentUserId, $amount, $connection);
    }

    public function updateSalesAmountTransactional(float $amount, mysqli $connection): array
    {
        return $this->cashService->updateSalesAmountTransactional($this->currentUserId, $amount, $connection);
    }

    public function getCurrentUserId(): int
    {
        return $this->currentUserId;
    }
}
