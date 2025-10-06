<?php
ob_start();
session_start(); // Inicia la sesión
   header('Content-Type: application/json');

    require_once __DIR__."/../../vendor/autoload.php";
    use Spipu\Html2Pdf\Html2Pdf;
    require_once __DIR__ . '/to_build_reception.php';
    $model = new InvoiceProcessor();
   
   
if (isset($_GET['id']) ) {
    try {
    $id_sale = $_GET['id'];
    $build = $model->getInvoiceData($id_sale);
    if (!$build['status'])   throw new Exception($build['msg'] ?? 'No se pudo obtener datos de la venta.');
      $company = $build['company'];
      $data = $build['dataBody'];
        
    header('Content-Type: application/pdf');
    header('Content-Disposition: inline; filename="ticket.pdf"');
    // Retrieve the parameters
    $type = (int)$data['tipComp'] === 3 ? "BOLETA ELECTRÓNICA" : "FACTURA ELECTRÓNICA";
    $serie = $data['serieComp']. ' - '.$data['numeroComp'];

  
    $date = !empty($data['fecEmision'])  ? date('d/m/Y', strtotime($data['fecEmision'])) : date('d/m/Y');
    $time = date('H:i:s');
    $cdr = "";
    $data['qrcode']="";
    
    ///////////////////////////BODY//////////////////
    ////////// fin body////////////////
    $totalSinIGV=1;
    $username = isset($_SESSION['username']) ? $_SESSION['username'] : 'administrador';
    $totalSinIGV = $totalSinIGV * 0.18;
    $totalAmount = 0.00;
   

    $html2pdf = new Html2Pdf('P', [80, 200], 'es', true, 'UTF-8');
    ob_start(); // Inicia el almacenamiento en búfer de salida
    require_once __DIR__.'/../../factura/print-tikect-02.php';
    $content = ob_get_clean();
    $html2pdf->writeHTML($content);
    $pdfContent = $html2pdf->output('ticket.pdf', 'S'); 
   echo $pdfContent;
  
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