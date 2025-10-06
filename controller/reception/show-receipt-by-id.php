<?php
ob_start();
session_start(); // Inicia la sesión
header('Content-Type: application/json');
date_default_timezone_set('America/Lima');

require_once __DIR__ . "/../../vendor/autoload.php";

use Spipu\Html2Pdf\Html2Pdf;

require_once __DIR__ . '/../../models/model_client.php';
require_once __DIR__ . '/../../models/model_company.php';
require_once __DIR__ . '/../../models/model_sales.php';
require_once __DIR__ . '/../../models/model_reservation.php';

use  Domain\Entity\Sale;
use  Infrastructure\Repository\SaleDetailsRepository;
use  Infrastructure\Repository\SaleRepository;
use  Domain\Entity\SaleDetails;
use  Service\Series\SeriesService;


if (isset($_GET['id'])  && isset($_GET['room_id']) && isset($_GET['serie'])&& isset($_GET['numero'])) {
 
    try {
        
        if (isset($_SESSION['username'])) {
            setcookie("activo", 1, time() + 3600);
        } else {
            echo json_encode(['msg' => 'User not logged in']);
            exit;
        }
        header('Content-Type: application/pdf');
        header('Content-Disposition: inline; filename="ticket.pdf"');
        // Retrieve the parameters
        $id_reception = $_GET['id'];
        $id_client = $_GET['id_client'];
        $room_id = $_GET['room_id'];
        //$sale_id = $_GET['sale_id'];
    
        $sale_repository=new SaleRepository();
        $sale_db= $sale_repository->findSaleByClientRoomReception($id_client,$room_id,$id_reception);
        $sale_id = $sale_db->get_id();
    
        $invoice_document_type= $_GET['document_type_id'];
        $serie_up=$_GET['serie'];
        $correlative=$_GET['numero'];

        $id_comanny = 1;

        $companymodel = new Company();

        $companyresul = $companymodel->getCompanyById($id_comanny);
        $company = $companyresul['status'] === true ? $companyresul['data'] : throw new Exception($companyresul['msg']);
        
        $clientmodel = new Client();
        $response = $clientmodel->showClient($id_client);
        $client = $response['status'] === true ? $response['data'] : throw new Exception($response['msg']);

        $salesModel = new Sales();
        $sesulSale = $salesModel->get_sales_by_Id($sale_id);
        $_sale = $sesulSale['status'] === true ? $sesulSale['data'] : throw new Exception($sesulSale['msg']);
        $serie = $serie_up . ' - 0' .$correlative;
        $type = (int)$invoice_document_type === 3 ? "BOLETA ELECTRÓNICA" : "FACTURA ELECTRÓNICA";
        $date = !empty($_sale['created_at'])  ? date('d/m/Y', strtotime($_sale['created_at'])) : date('d/m/Y');
        $time = !empty($_sale['time']) ? $_sale['time'] : date('H:i:s');
        $cdr = !empty($_sale['icbper']) ? $_sale['icbper'] : "";
        $id_rom=!empty($_sale['id_room'])?$_sale['id_room']: null;
        $price= $id_rom!==null?$salesModel->getRoomsPriceBySalesId($sale_id)['data']:0;

    
        $sesulSales = $salesModel->get_sales_by_reception($id_reception, $id_client, $room_id);
        $salesBD = $sesulSales['status'] === true ? $sesulSales['data'] : throw new Exception($sesulSales['msg']);
        
        /////////////actualizar correlativo//////////
        $series_service=new SeriesService();

        $series_service->updateCorrelative($invoice_document_type,$correlative);


        // $reservation = new Reservation();
        // $reserbation_resul = $reservation->getServicesByRommIdAndClientId($id_client, $room_id);
        // $servicesBD = $reserbation_resul['status'] === true ? $reserbation_resul['data'] : throw new Exception($reserbation_resul['msg']);

        ///////////////////////////BODY//////////////////


        $sales = [];
    
        $sale_details_repository = new SaleDetailsRepository();
        $sale_details_query = $sale_details_repository->findBySaleId($sale_id);
        $sale_details = $sale_details_query['status'] === true
            ? $sale_details_query['data']
            : null;


     if($sale_details!==null){
        foreach ($sale_details as $sale_detail) {
            
            if ($sale_detail instanceof SaleDetails) {
                $quantity=$sale_detail->get_quantity();
                $unit_price=$sale_detail->get_mto_valor_unitario();
                $amount=$quantity*$unit_price;
                $sales[] = [
                    'quantity' => $quantity ,
                    'description' => $sale_detail->get_description(),
                    'product_precie' => $unit_price,
                    'amount' => $sale_detail->get_mto_base_igv(),
                    'impuestos' => $sale_detail->get_total_impuestos(),
                ];
            } else {
                throw new Exception("El detalle de la venta no es un objeto SaleDetail válido.");
            }
        }}

       
        ////////// fin body////////////////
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
        $pdfPath ='../../storage/pdfs/ticket_' . uniqid() . '.pdf';
        //Actualizar la informacion de la venta//
        $denomination= $client['name'].''.$client['last_name'];
        $sale_db->set_ticket_pdf_url($pdfPath);
        $sale_db->set_id_typeReceipt($invoice_document_type);
        $sale_db->set_correlative($correlative);
        $sale_db->set_series( $serie_up);
        $sale_db->set_series_correlative($serie);
        $sale_db->set_denomination($denomination);
        $sale_db->set_document_number($client['dni']);
        $sale_db->set_emission_date((new DateTime('now'))->format('Y-m-d H:i:s'));
        $sale_db->set_expiration_date((new DateTime('now'))->add(new DateInterval('P2D'))->format('Y-m-d H:i:s'));
        $sale_repository->save($sale_db);
        file_put_contents($pdfPath, $pdfContent);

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
