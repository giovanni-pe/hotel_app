<?php
header("Content-Type: application/json");
require_once __DIR__.'/../../app/utils/generate-invoice.php';
require_once __DIR__.'/../../app/utils/sign-xml.php';
require_once __DIR__.'/../../app/api_facturacion.php';
require_once __DIR__ .'/../../services/api/send_soap_sunat.php';
require_once __DIR__.'/../base/ControllerManagementFiles.php';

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

$request = file_get_contents("php://input");
$data = json_decode($request, true);

if (json_last_error() === JSON_ERROR_NONE) {
    try {

        $result = createOrGetCompanyDirectory('unsigned_xml/','../../storage/');
        $fullpathUnsigned =  $result['status'] ? $result['path'] : throw new Exception($result['error']);
        $result = createOrGetCompanyDirectory('cdr/','../../storage/');
        $fullPathCdr =  $result['status'] ? $result['path'] : throw new Exception($result['error']);
        $result = createOrGetCompanyDirectory('zips/','../../storage/');
        $fullPatzips =  $result['status'] ? $result['path'] : throw new Exception($result['error']);
    
        // Acceder a los datos recibidos
        if ($data['tipComp'] == "01" || $data['tipComp'] == "03")  {
            $company = $data['company'];
            $instancia = new GenerateXMLInvoice();
           // $full_path = "D:\laragon\www\hotel-sugama-app\app\storage\unsigned_xml/";
            $nameInvoice = $company['ruc']. '-' .$data['tipComp'] . '-' .$data['serieComp']. '-' .$data['numeroComp'];
            $result = $instancia->save_xml($data, $company, $fullpathUnsigned, $nameInvoice); // Genera el XML
            $fullPathXml =  $result['status'] ? $result['path'] : throw new Exception($result['error']);
            $fullPathCertificate = realpath(__DIR__ . '/' . $company['digital_Certificate']); 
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
            
            $resultQuery = ApiFacturacion::processResponseFromSunat($sendResult['response'], $fullPathXml, $nameInvoice, $zipName, $fullPathCdr);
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



?>
