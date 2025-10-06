<?php 
namespace Infrastructure\Api\Adapter;

use Infrastructure\Api\Entity\Venta;
use Infrastructure\Api\Interface\SaleSourceInterface;
use Infrastructure\Api\Repository\DbSaleRepository;

class RepoSaleAdapter implements SaleSourceInterface {

    private DbSaleRepository $saleRepository;
    private array $params;
    public function __construct(DbSaleRepository $saleRepository, array $params) {
        $this->saleRepository = $saleRepository;
        $this->params = $params;
    }
    
    public function getSales(): array {
        $ventas = $this->saleRepository->getAllWithDetails($this->params['start'], $this->params['end']);
        $sales = [];
        foreach ($ventas as $ventaData) {
            $sales[] =new Venta( $ventaData);
        }
        return $sales;
    }
}


