<?php
namespace Infrastructure\Api\Adapter;

use Infrastructure\Api\Entity\Venta;
use Infrastructure\Api\Interface\SaleSourceInterface;
use Infrastructure\Api\Repository\ApiSaleRepository;

class ApiSaleAdapter implements SaleSourceInterface {
    private ApiSaleRepository $apiRepository;
    private array $params;

    public function __construct(ApiSaleRepository $apiRepository, array $params) {
        $this->apiRepository = $apiRepository;
        $this->params = $params;
    }

    public function getSales(): array {
        $ventas = $this->apiRepository->fetchSales($this->params);
        $sales = [];
        foreach ($ventas as $ventaData) {
            $sales[] =new Venta( $ventaData);
        }
        return $sales;
    }
}