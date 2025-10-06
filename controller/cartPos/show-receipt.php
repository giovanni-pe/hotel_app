<?php
ob_start();
header('Content-Type: application/json');

require_once __DIR__ . "/../../vendor/autoload.php";

use Spipu\Html2Pdf\Html2Pdf;

require_once __DIR__ . '/../../models/model_client.php';
require_once __DIR__ . '/../../models/model_company.php';
require_once __DIR__ . '/../../models/model_sales.php';
require_once __DIR__ . '/../../models/model_reservation.php';


    try {
        header('Content-Type: application/pdf');
        header('Content-Disposition: inline; filename="ticket.pdf"');
        // Retrieve the parameters

        $id_client =$clientId;
        $invoice_document_type= $documentTypeId;
        $id_comanny = 1;

        $companymodel = new Company();

        $companyresul = $companymodel->getCompanyById($id_comanny);
        $company = $companyresul['status'] === true ? $companyresul['data'] : throw new Exception($companyresul['msg']);

        $clientmodel = new Client();
        $response = $clientmodel->showClient($id_client);
        $client = $response['status'] === true ? $response['data'] : throw new Exception($response['msg']);

 
        $serie = $newSale->get_series_correlative($serie.'-'.$numero);
        $type = (int)$invoice_document_type === 3 ? "BOLETA ELECTRÓNICA" : "FACTURA ELECTRÓNICA";
        $date = !empty($_sale['created_at'])  ? date('d/m/Y', strtotime($_sale['created_at'])) : date('d/m/Y');
        $time = !empty($_sale['time']) ? $_sale['time'] : date('H:i:s');
        $cdr = !empty($_sale['icbper']) ? $_sale['icbper'] : "";


      
        $totalSinIGV = 1;
        $username = isset($_SESSION['username']) ? $_SESSION['username'] : 'administrador';
        $totalSinIGV = $totalSinIGV * 0.18;
        $totalAmount = 0.00;


        $html2pdf = new Html2Pdf('P', [80, 200], 'es', true, 'UTF-8');
        ob_start(); // Inicia el almacenamiento en búfer de salida
        require_once __DIR__ . '/../../factura/print-tikect.php';
        $content = ob_get_clean();
        $html2pdf->writeHTML($content);
        $pdfContent = $html2pdf->output('ticket.pdf', 'S');
        echo $pdfContent;
    } catch (Exception $e) {
        header('Content-Type: application/json');
        echo json_encode(['msg' => $e->getMessage()]); // Return the error message in 'msg'
        exit;
    }
