<?php

header("Content-Type: application/json");
require_once __DIR__.'/../../app/utils/generate-invoice.php';
require_once __DIR__.'/../../app/utils/sign-xml.php';
require_once __DIR__.'/../../app/api_facturacion.php';
require_once __DIR__ .'/../../services/api/send_soap_sunat.php';
require_once __DIR__.'/../base/ControllerManagementFiles.php';
require_once __DIR__.'/to_build_reception.php';

register_shutdown_function(function () {
    $last_error = error_get_last();
    if ($last_error && in_array($last_error['type'], [E_ERROR, E_PARSE, E_COMPILE_ERROR, E_CORE_ERROR])) {
        http_response_code(500);
        echo json_encode(['status' => false, 'msg' => 'Error interno del servidor']);
        exit;
    }
});

// Configurar un manejador de excepciones
set_exception_handler(function ($exception) {
    http_response_code(500);
    echo json_encode(['status' => false, 'msg' => $exception->getMessage()]);
    exit;
});

 if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $reception = $_GET['reception'];

    try {
        if(empty($reception)){
           echo json_encode(["status" => true, "msg" => "Faltan datos para generar boleta o factura"]);
           exit; 
        }

        //aqui llegar el json de vetas y sus detalles mas la compnia
        $model = new InvoiceProcessor();
        $build = $model->getInvoiceData($id);
        $company = $build['status'] === true ? $build['company'] : throw new Exception($build['msg']);
        $data = $build['dataBody']; // Aquí estaba el error, ahora corregido.

       //creamos directorios
        $result = createOrGetCompanyDirectory('unsigned_xml/','../../storage/');
        $fullpathUnsigned =  $result['status'] ? $result['path'] : throw new Exception($result['error']);
        $result = createOrGetCompanyDirectory('cdr/','../../storage/');
        $pathCdr =  $result['status'] ? $result['path'] : throw new Exception($result['error']);
        $result = createOrGetCompanyDirectory('zips/','../../storage/');
        $fullPatzips =  $result['status'] ? $result['path'] : throw new Exception($result['error']);
        if (empty($data['tipComp'])) throw new Exception("La venta no fue especificada para boleta o factura.");
        
    
        // Acceder a los datos recibidos
        if ($data['tipComp'] == "01" || $data['tipComp'] == "03")  {// si es boleta o factura

           
            $instancia = new GenerateXMLInvoice();
           // $full_path = "D:\laragon\www\hotel-sugama-app\app\storage\unsigned_xml/";
            $nameInvoice = $company['ruc']. '-' .$data['tipComp'] . '-' .$data['serieComp']. '-' .$data['numeroComp'];

            $result = $instancia->save_xml($data, $company, $fullpathUnsigned, $nameInvoice); // Genera el XML

            $fullPathXml =  $result['status'] ? $result['path'] : throw new Exception($result['error']);


            $fullPathCertificate = $company['digital_Certificate']; 
            
            $response = ApiFacturacion::digitallySignXML($fullPathXml, $company['certificate_key'], $fullPathCertificate);

            if (!$response['status']) throw new Exception($response['msg']);
            
            $zipResult = ApiFacturacion::createZip($fullPatzips, $fullPathXml,$nameInvoice); 
            if ($zipResult['status'] !== true) throw new Exception($zipResult['msg']);
            
            $zipName = $zipResult['zipName'];
            $base64ZipContent = base64_encode(file_get_contents($zipResult['fullPathZip']));

            $xmlRequest = ApiFacturacion::createXmlRequest($zipName, $base64ZipContent, $company);
            
            if (!is_string($xmlRequest)) throw new Exception("Error creando la solicitud XML.");
            
            $url = "https://e-beta.sunat.gob.pe/ol-ti-itcpfegem-beta/billService"; // dev
            //$url = "https://e-factura.sunat.gob.pe/ol-ti-itcpfegem/billService?wsdl"; // prod
            
            $sendResult = sendSoapRequest($xmlRequest, $url);
            if ($sendResult['httpCode'] !== 200) throw new Exception("Error en la respuesta del servicio: HTTP Code " . $sendResult['httpCode']);
            
            $resultQuery = ApiFacturacion::processResponseFromSunat($sendResult['response'], $fullPathXml, $nameInvoice, $zipName, $pathCdr);
        
            $response_ =  $model->updateSalesWhitResponseSunat($id,$resultQuery,$sendResult, $nameInvoice.'.xml');
            echo json_encode(['status' => ($resultQuery['status'] === '1'), 'msg' => $resultQuery["msg"]]);

        }
    } catch (Exception $e) {
         http_response_code($e->getCode() ?: 500);
        echo json_encode(['status' => false, 'msg' => 'Error: ' . $e->getMessage()]);
    }
} else {
    // Manejar errores de decodificación
    echo json_encode(['status' => false, 'msg' => 'Error al decodificar JSON: ' . json_last_error_msg()]);
}

function createOrGetDirectory($companyName, $base_path) {
  if (empty($companyName) || empty($base_path)) {
      throw new Exception("El nombre de la compañía y la ruta base no deben estar vacíos.");
  }

  // Modificar el nombre de la compañía para crear un nombre de directorio válido
  $modified_name = strtolower(preg_replace('/[ .]+/', '_', trim($companyName)));
  $directory_path = rtrim($base_path, DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR . $modified_name;

  
  try {
      // Verificar si el directorio ya existe
      if (!file_exists($directory_path)) {
          // Intentar crear el directorio
          if (!mkdir($directory_path, 0777, true)) {
              $last_error = error_get_last();
              throw new Exception("Error al crear el directorio: " . $last_error['message']);
          }
      }
      return ['status' => true, 'path' => $directory_path]; 
  } catch (Exception $e) {
      return ['status' => false, 'error' => "No se pudo crear el directorio: " . $e->getMessage()];
  }
}








/*header("Content-Type: application/json");
    require_once __DIR__.'/../../models/model_client.php';
    require_once __DIR__.'/../../models/model_company.php';
    require_once __DIR__.'/../../models/model_sales.php';
    require_once __DIR__.'/../../models/model_reservation.php';
try {
    if (isset($_GET['id'])) {
        $id = $_GET['id'];

        $id_comanny=1;
        $companymodel = new Company();
        $companyresul= $companymodel->getCompanyById($id_comanny);
        $company = $companyresul['status'] === true ? $companyresul['data'] : throw new Exception($companyresul['msg']);

        $salesModel = new Sales();
        $sesulSale = $salesModel->get_sales_by_Id($id);
        $_sale = $sesulSale['status'] === true ? $sesulSale['data'] : throw new Exception($sesulSale['msg']);

        $typeDcumetBD = $salesModel->get_code_by_Id_typeReceipt($_sale['id_typeReceipt']);
        $typeReceipt = $typeDcumetBD['status'] === true ? $typeDcumetBD['data'] : throw new Exception($typeDcumetBD['msg']);

        $clientmodel = new Client();
        $response =$clientmodel->showClient($_sale['id_client']);
        $client = $response['status'] === true ? $response['data'] : throw new Exception($response['msg']);

        $sesulSales = $salesModel->get_sales_by_reception($_sale['id_reception'],$_sale['id_client'],$_sale['id_room']);
        $salesBD = $sesulSales['status'] === true ? $sesulSales['data'] : throw new Exception($sesulSales['msg']);

         $reservation = new Reservation();
         $reserbation_resul= $reservation->getServicesByRommIdAndClientId($_sale['id_client'],$_sale['id_room']);
        $servicesBD = $reserbation_resul['status'] === true ? $reserbation_resul['data'] : throw new Exception($reserbation_resul['msg']);

         ///////////Company///////////
         $companyData = [
            "ruc" => $company['ruc'],
            "logo" => $company['logo'],
            "razon_social" => $company['name'],
            "direccion" => $company['address'],
            "codigo_pais" =>'PE',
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
        //////BODY/////////////////
        
        $dataBody = [
        "tipOperacion" => $_sale['id_operation_type'],//venta interna
        "fecEmision" => $_sale['emission_date'],
        "fecVencimiento" =>  $_sale['expiration_date'],
        "tipComp" => $typeReceipt['code'],
        "serieComp" => $_sale['series'],
        "numeroComp" => $_sale['correlative'],
        "tipDocUsuario" => empty($client['id'])   ? "0" : ((strlen($client['dni']) == 8) ? '03' : '01'),
        "codCliente" => empty($client['id']) ? '' : $client['id'],
        "numDocUsuario" => empty($client['id'])  ? "00000000"   : $client['dni'], 
        "rznSocialUsuario" => empty($client['id']) ? "CLIENTES VARIOS" : $client['name'], 
        "codPaisCliente" => "PE",
        "codLocalEmisor" => "",
        "desDireccionCliente" => "-",
        "deptCliente" => empty($client['id']) ? "San Martin" : '',
        "provCliente" => empty($client['id']) ? "San Martin" : '',
        "distCliente" => empty($client['id']) ? "Tarapoto" : '',
        "codUbigeoCliente" => "220901",
        "tipMoneda" => ($_sale['id_currency'] == 1) ? "PEN" : "USD",
        "tipCambio" => $_sale['exchange_rate'],
        "Gravada" => "0.00",
        "Inafecta" => "0.00",
        "Gratuita" => "0.00",
        "Anticipo" => "0.00",
        "DsctoGlobal" => "0.00",
        "otrosCargos" => "0.00",
        "mtoIgv" => "0",
        "Exonerada" => $_sale['totalTaxedOperations'],
        "mtoTotal" => $_sale['subtotal'],
        "UBL" => "2.1",
        "items"=> [],
      ];

      ///////////////////DETALLS//////////
      //venta en habitaciones
        foreach ($salesBD as $sale) {
        $product_name = !empty($sale['product_name']) ? $sale['product_name'] : $sale['service_name'];
        $product_price = !empty($sale['product_price']) ? $sale['product_price'] : $sale['service_price'];
        $dataBody['items'] = [
                    "CodItem" =>  $sale["product_id"],
                    'description'=>$sale['description'],
                    'desItem' => !empty($product_name) ? $product_name:$sale['description'] ,
                    "codUnidadMedida" => "ZZ",
                    'ctdUnidadItem' => $sale['quantity'],
                    "codProducto" => $sale["code"],
                    "mtoValorUnitario" => !empty($product_price) ? $product_price :$sale['amount'],
                    "mtoDsctoItem" => $sale["discount"],
                    "mtoIgvItem" => "0",
                    "tipAfeIGV" => "20",
                    "tipPrecio" => "01",
                    "mtoPrecioVentaItem" => !empty($product_price) ? $product_price :$sale['amount'],
                    "mtoValorVentaItem" => !empty($product_price) ? $product_price :$sale['amount'],
                    "porcentajeIgv" => "0"
        ];
        }
        foreach ($servicesBD as $service) {
        $dataBody['items'] = [
                    "CodItem" => $service['id'],
                    'description'=>'',
                    "codUnidadMedida"=> "ZZ",
                    'desItem' => $service['name'],
                    'mtoValorUnitario' =>  $service['price'],
                    "codProducto"=>  '',
                    'ctdUnidadItem' => 1,
                    "mtoDsctoItem"=> "0.00",
                    "mtoIgvItem"=> "0",
                    "tipAfeIGV"=> "20",
                    "tipPrecio"=> "01",
                    "mtoPrecioVentaItem"=> $service['price'],
                    "mtoValorVentaItem"=> $service['price'],
                    "porcentajeIgv"=> "0"
        ];
        }




   
        echo json_encode(["status" => "success", "message" => "Datos procesados correctamente", "id" => $dataBody]);

    } else {
        throw new Exception("El parámetro 'id' no fue proporcionado.");
    }

} catch (Exception $e) {
    // En caso de error, devolver un mensaje de error
    echo json_encode(["status" => "error", "message" => $e->getMessage()]);
}
*/

?>
