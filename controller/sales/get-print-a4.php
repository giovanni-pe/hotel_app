<?php
ob_start();
session_start(); // Inicia la sesión
header('Content-Type: application/json');

require_once __DIR__."/../../vendor/autoload.php";
use Spipu\Html2Pdf\Html2Pdf;
require_once __DIR__ . '/to_build_reception.php';
$model = new InvoiceProcessor();

if (isset($_GET['id'])) {
    try {
        $id_sale = $_GET['id'];
       // $isDownload = filter_var($buil['isDownload'], FILTER_VALIDATE_BOOLEAN);

        $build = $model->getInvoiceData($id_sale);
        if (!$build['status']) throw new Exception($build['msg'] ?? 'No se pudo obtener datos de la venta.');
        $company = $build['company'];
        $venta = $build['dataBody'];
        
        if ($isDownload == false) {
            // Si no se quiere descargar, muestra el PDF en línea
            header('Content-Type: application/pdf');
            header('Content-Disposition: inline; filename="ticket.pdf"');

            $username = isset($_SESSION['username']) ? $_SESSION['username'] : 'Demo';
            $namerole = isset($_SESSION['namerole']) ? $_SESSION['namerole'] : 'Admin';
            $Invoice = (int)$venta['tipComp'] === 3 ? "BOLETA DE VENTA ELECTRÓNICA" : "FACTURA  DE VENTA ELECTRÓNICA";

            $namePdf = $company['ruc'].$venta['tipComp'].'-'.$venta['serieComp'].'-'.$venta['numeroComp'].'.pdf';
            
            $html2pdf = new Html2Pdf('P', 'A4', 'es', true, 'UTF-8'); 
            ob_start(); // Inicia el almacenamiento en búfer de salida
            require_once __DIR__.'/../../factura/report-pdf-a4.php';
            $content = ob_get_clean();
            $html2pdf->writeHTML($content);
            $pdfContent = $html2pdf->output('ticket.pdf', 'S');
            echo $pdfContent;
        } else {
            // Si se quiere descargar el PDF
            $namePdf = $company['ruc'].$venta['tipComp'].'-'.$venta['serieComp'].'-'.$venta['numeroComp'].'.pdf';
            
            header('Content-Type: application/pdf');
            header('Content-Disposition: attachment; filename="' . $namePdf . '"');
            header('Cache-Control: no-cache, no-store, must-revalidate'); // Evita que el navegador cachee el archivo
            header('Pragma: no-cache');
            header('Expires: 0');

            $html2pdf = new Html2Pdf('P', 'A4', 'es', true, 'UTF-8');
            ob_start(); // Inicia el almacenamiento en búfer de salida
            require_once __DIR__.'/../../factura/report-pdf-a4.php';
            $content = ob_get_clean();
            $html2pdf->writeHTML($content);
            $pdfContent = $html2pdf->output('ticket.pdf', 'S');
            echo $pdfContent;
        }
    } catch (Exception $e) {
        header('Content-Type: application/json');
        echo json_encode(['msg' => $e->getMessage()]); // Return the error message in 'msg'
        exit;
    }
} else {
    // If parameters are missing, return an error response
    header('Content-Type: application/json');
    echo json_encode(['error' => 'Missing parameters']);
}
?>
