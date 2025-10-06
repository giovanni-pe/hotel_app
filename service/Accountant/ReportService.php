<?php 

namespace Service\Accountant;

use Infrastructure\Api\Adapter\ApiSaleAdapter;
use Infrastructure\Api\Adapter\RepoSaleAdapter;
use Infrastructure\Api\Adapter\SaleAggregator;
use Infrastructure\Api\Adapter\SaleAgregator;
use Infrastructure\Api\Repository\ApiSaleRepository;
use Infrastructure\Api\Repository\DbSaleRepository;
use Service\Accountant\ReportParams;

class ReportService 
{
    private DbSaleRepository $dbSaleRepository;
    private ApiSaleRepository $apiSaleRepository;
    
    public function __construct(DbSaleRepository $dbSaleRepository, ApiSaleRepository $apiSaleRepository) 
    {
        $this->dbSaleRepository = $dbSaleRepository;
        $this->apiSaleRepository = $apiSaleRepository;
    }
    
    public function generateCombinedReport(ReportParams $reportParams): array 
    {
        $params = $this->buildReportParams($reportParams);
        $salesData = $this->fetchSalesData($reportParams->getReportType(), $params);
        
        return [
            'status' => true,
            'combined_sales' => $salesData
        ];
    }
    
    private function buildReportParams(ReportParams $reportParams): array
    {
       
        
        return [
            'start' => $reportParams->getStartDate() ?? '2025-04-14',
            'end' => $reportParams->getEndDate() ?? '2025-04-28',
            'search_type' => '1',
            'month' => '04-2025',
            'invoice_status' => 'on',
            'payment_method' => 'on'
        ];
    }
    
    private function fetchSalesData(?string $reportType, array $params): array
    {
        $reportHandlers = [
            'external' => fn(array $params) => (new ApiSaleAdapter($this->apiSaleRepository, $params))->getSales(),
            'internal' => fn(array $params) => (new RepoSaleAdapter($this->dbSaleRepository, $params))->getSales(),
            '' => fn(array $params) => $this->getCombinedSales($params),
            null => fn(array $params) => $this->getCombinedSales($params)
        ];
        
        return $reportHandlers[$reportType]($params);
    }
    
    private function getCombinedSales(array $params): array
    {
        $aggregator = new SaleAgregator();
        $aggregator->addSource(new ApiSaleAdapter($this->apiSaleRepository, $params));
        $aggregator->addSource(new RepoSaleAdapter($this->dbSaleRepository, $params));
        
        return $aggregator->getCombinedSales();
    }
}
