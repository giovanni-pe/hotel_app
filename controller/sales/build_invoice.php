<?php

use App\Shared\DocumentValidator;
use Domain\Constant\CompanyConstants;
use Infrastructure\Repository\SaleDetailsRepository;
use Infrastructure\Repository\SaleRepository;
use Domain\Entity\Sale;
use Domain\Enum\ReceiptType;
use Service\Invoice\InvoiceItem;
use Service\Invoice\InvoiceFactory;

header("Content-Type: application/json");
require_once __DIR__ . '/../../models/model_company.php';
require_once __DIR__ . '/../../models/model_sales.php';
require_once __DIR__ . '/../../models/model_reservation.php';

class InvoiceProcessor
{
    private $salesModel;
    public function __construct()
    {
        $this->salesModel = new Sales();
    }
    public function getInvoiceData($id)
    {
        try {

            if (empty($id)) throw new Exception("El parámetro 'id' no fue proporcionado.");

            $id_comanny = CompanyConstants::COMPANY_DEFAULT;
            $companymodel = new Company();
            $sale_repository = new SaleRepository();



            $companyresul = $companymodel->getCompanyById($id_comanny);
            $company = $companyresul['status'] === true ? $companyresul['data'] : throw new Exception($companyresul['msg']);

            $sale = $sale_repository->findById($id);
            $sale instanceof Sale || throw new Exception("El objeto recuperado no es una instancia de Sale para el ID: {$id}");
            $items = [];
            if (!$sale->get_id_typeReceipt())  throw new Exception("La venta no fue especificada para boleta o factura.");
            $company = [
                'ruc' => $company['ruc'],
                'razon_social' => $company['name'],
                'nombre_comercial' => $company['businessName'],
                'ubigeo' =>  $company['ubigeocode'],
                'depEmisor' =>  $company['state'],
                'provEmisor' =>  $company['province'],
                'distEmisor' => $company['district'],
                'direccion' =>  $company['address'],
            ];
            $tipoDoc = DocumentValidator::getDocumentType($sale->get_document_number());
            $client = [

                'tipoDoc' => $tipoDoc,
                'numDoc' => $sale->get_document_number(),
                'razonSocial' => $sale->get_denomination(),
            ];

            $saleDetailsRepository = new SaleDetailsRepository();
            $saleDetails = $saleDetailsRepository->findBySaleId($id)['data'];



            foreach ($saleDetails as $detail) {
                if (!$detail || !is_object($detail)) {
                    throw new Exception("Error: El detalle no se encontró o no es un objeto válido.");
                }

                $cod_item = $detail->get_cod_producto() ?: 123456789101;

                $items[] = new InvoiceItem($cod_item, $detail->get_unidad(), $detail->get_quantity(), $detail->get_mto_valor_unitario(), $detail->get_description(), $detail->get_tip_afe_igv());
            }

            $receiptType = ReceiptType::match($sale->get_id_typeReceipt());
            $receiptCode = $receiptType?->value;
            $data = [
                'TipoOperacion' => $sale->get_id_operation_type(),
                'tipComp' => $receiptCode,
                'serieComp' => $sale->get_series(),
                'numeroComp' => $sale->get_correlative(),
                'tipMoneda' => 'PEN',
                'items' => $items,
                'current_igv_percent' => '18'
            ];


            $invoice = InvoiceFactory::createInvoice($data, $company, $client);


            return ["status" => true, 'invoice' => $invoice];
        } catch (Exception $e) {
            return ["status" => false, "msg" => $e->getMessage()];
        }
    }
    function updateSalesWhitResponseSunat($id_sales, $responseApi, $sendResult, $nameInvoice)
    {
        $response = $this->salesModel->updateSalesWhitResponseSunat($id_sales, $responseApi, $sendResult, $nameInvoice);
    }
}
