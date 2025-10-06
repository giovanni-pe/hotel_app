<?php

use Infrastructure\Repository\SaleDetailsRepository;
use Infrastructure\Repository\SaleRepository;
use Domain\Entity\Sale;
use Domain\Entity\SaleDetails;
use Greenter\Model\Sale\SaleDetail;

header("Content-Type: application/json");
require_once __DIR__ . '/../../models/model_client.php';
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

            $id_comanny = 1;
            $companymodel = new Company();
            $sale_repository = new SaleRepository();



            $companyresul = $companymodel->getCompanyById($id_comanny);
            $company = $companyresul['status'] === true ? $companyresul['data'] : throw new Exception($companyresul['msg']);

            //$sesulSale = $this->salesModel->get_sales_by_Id($id);
            $sale = $sale_repository->findById($id);
            $sale instanceof Sale || throw new Exception("El objeto recuperado no es una instancia de Sale para el ID: {$id}");
            if($sale->get_id_room() && $sale->get_id_reception()){

            }

            //$_sale = $sesulSale['status'] === true ? $sesulSale['data'] : throw new Exception($sesulSale['msg']);
             // $typeDcumetBD = $this->salesModel->get_code_by_Id_typeReceipt($_sale['id_typeReceipt']);
             //if (empty($_sale['id_typeReceipt']))  throw new Exception("La venta no fue especificada para boleta o factura.");
            if (!$sale->get_id_typeReceipt())  throw new Exception("La venta no fue especificada para boleta o factura.");
            
            // $typeDcumetBD = $this->salesModel->get_code_by_Id_typeReceipt($_sale['id_typeReceipt']);
            $typeDcumetBD=$this->salesModel->get_code_by_Id_typeReceipt($sale->get_id_typeReceipt());
            $typeReceipt = $typeDcumetBD['status'] === true ? $typeDcumetBD['data'] : throw new Exception($typeDcumetBD['msg']);

            //$typeDcumetBD = $this->salesModel->get_series_by_document_type($typeReceipt['id']);
           // $serie = $typeDcumetBD['status'] === true ? $typeDcumetBD['data'] : throw new Exception($typeDcumetBD['msg']);


            $clientmodel = new Client();
            $response = $clientmodel->showClient($sale->get_id_client());
            $client = $response['status'] === true ? $response['data'] : throw new Exception($response['msg']);

            // //venta echos al habotacio
            // $sesulSales = $this->salesModel->get_sales_by_reception($_sale['id_reception'], $_sale['id_client'], $_sale['id_room']);
            // $salesBD = $sesulSales['status'] === true ? $sesulSales['data'] : throw new Exception($sesulSales['msg']);

            // //servicos que a selecion en reservaviones
            // $reservation = new Reservation();
            // $reserbation_resul = $reservation->getServicesByRommIdAndClientId($_sale['id_client'], $_sale['id_room']);
            // $servicesBD = $reserbation_resul['status'] === true ? $reserbation_resul['data'] : throw new Exception($reserbation_resul['msg']);


            $companyData = [
                "ruc" => $company['ruc'],
                "logo" => $company['logo'],
                "razon_social" => $company['name'],
                "direccion" => $company['address'],
                "codigo_pais" => 'PE',
                "ubigeo" => $company['ubigeocode'],
                "telefono" => $company['phone'],
                "nombre_comercial" => $company['businessName'],
                "depEmisor" => $company['state'],
                "distEmisor" => $company['district'],
                "provEmisor" => $company['province'],
                "urbEmisor" => $company['ubigeocode'],
                "localEmisor" => "",
                "digital_Certificate" => $company['digital_Certificate'],
                "certificate_key" => $company['certificate_key'],
                "sol_user" => $company['sol_user'],
                "sol_password" => $company['sol_password']
            ];
            $company = [
                'ruc' => '20512312345',
                'razon_social' => 'Mi Empresa S.A.',
                'nombre_comercial' => 'MiEmpresa',
                'ubigeo' => '150101',
                'depEmisor' => 'Lima',
                'provEmisor' => 'Lima',
                'distEmisor' => 'Lima',
                'direccion' => 'Av. Siempre Viva 123'
            ];

            $dataBody = [
                //"tipOperacion" => $_sale['id_operation_type'],//venta interna
                "tipOperacion" => "0101", //venta interna
                "fecEmision" => $sale->get_emission_date(),
                "fecVencimiento" =>  $sale->get_expiration_date(),
                "tipComp" => $typeReceipt['code'],
                "serieComp" => $sale->get_series(),
                "numeroComp" => $sale->get_correlative(),
                "tipDocUsuario" => empty($client['id'])   ? "0" : ((strlen($client['dni']) == 8) ? '03' : '01'),
                "codCliente" => $sale->get_id_client(),
                "numDocUsuario" => empty($client['id'])  ? "00000000"   : $client['dni'],
                "rznSocialUsuario" => empty($client['id']) ? "CLIENTES VARIOS" : $client['name'] . '' . $client['last_name'],
                "codPaisCliente" => "PE",
                "codLocalEmisor" => "",
                "type_document" => "6",
                "comentario" => "",
                "icbper" => "",
                "desDireccionCliente" => "",
                "deptCliente" => empty($client['id']) ? "San Martin" : '',
                "provCliente" => empty($client['id']) ? "San Martin" : '',
                "distCliente" => empty($client['id']) ? "Tarapoto" : '',
                "codUbigeoCliente" => "220901",
                "tipMoneda" => ($sale->get_id_currency()== 1) ? "PEN" : "USD",
                "tipCambio" => $sale->get_exchange_rate(),
                "methoPayment" => "EFECTIVO",
                "Gravada" => "0.00",
                "Inafecta" => "0.00",
                "Gratuita" => "0.00",
                "Anticipo" => "0.00",
                "DsctoGlobal" => "0.00",
                "otrosCargos" => "0.00",
                "mtoIgv" => "0",
                "Exonerada" => $sale->get_totalExemptOperations(),
                "mtoTotal" => $sale->get_amount(),
                "UBL" => "2.1",
                "items" => [],
            ];
         
          
            $saleDetailsRepository = new SaleDetailsRepository();
            $saleDetails = $saleDetailsRepository->findBySaleId($id)['data'];
     
            foreach ($saleDetails as $detail) {
                if (!$detail || !is_object($detail)) {
                    throw new Exception("Error: El detalle no se encontró o no es un objeto válido.");
                }
                
                $cod_item = $detail->get_cod_producto() ?: 123456789101;
                 

                $dataBody['items'][] = [
                    "CodItem" => $cod_item, // Código del producto/servicio o genérico
                    "codUnidadMedida" =>$detail->get_unidad(),
                    "ctdUnidadItem" => $detail->get_quantity(),
                    "codProducto" => $cod_item,
                    "desItem" => $detail->get_description(),
                    "mtoValorUnitario" =>$detail->get_mto_valor_unitario(),
                    "mtoDsctoItem" => "0.00",
                    "mtoIgvItem" => $detail->get_igv() ?? "0",
                    "tipAfeIGV" => $detail->get_tip_afe_igv(),
                    "tipPrecio" => "01", 
                    "mtoPrecioVentaItem" => $detail->get_mto_precio_unitario(),
                    "mtoValorVentaItem" => $detail->get_mto_valor_venta(),
                    "porcentajeIgv" => $detail->get_porcentaje_igv() ?? "0"
                ];
            }


            $total = 0;
            foreach ($dataBody['items'] as $item) {
                $total += $item['mtoPrecioVentaItem'] * $item['ctdUnidadItem'];
            }

            $companyData['Exonerada'] = $total;
            $companyData['mtoTotal'] = $total;


            return ["status" => true,  "company" => $companyData,  "dataBody" => $dataBody];
        } catch (Exception $e) {
            return ["status" => false, "msg" => $e->getMessage()];
        }
    }
    function updateSalesWhitResponseSunat($id_sales, $responseApi, $sendResult, $nameInvoice)
    {
        $response = $this->salesModel->updateSalesWhitResponseSunat($id_sales, $responseApi, $sendResult, $nameInvoice);
    }
}
