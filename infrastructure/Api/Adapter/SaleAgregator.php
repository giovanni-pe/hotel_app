<?php 
namespace Infrastructure\Api\Adapter;

use Infrastructure\Api\Interface\SaleSourceInterface;

class SaleAgregator {
    private array $sources = [];

    public function addSource(SaleSourceInterface $source): void {
        $this->sources[] = $source;
    }

    public function getCombinedSales(): array {
        $combined = [];
        foreach ($this->sources as $source) {
            $combined = array_merge($combined, $source->getSales());
        }
        return $combined;
    }
}