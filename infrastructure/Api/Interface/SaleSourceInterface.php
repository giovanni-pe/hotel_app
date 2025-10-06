<?php 
namespace Infrastructure\Api\Interface;

interface SaleSourceInterface {
    public function getSales(): array;
}