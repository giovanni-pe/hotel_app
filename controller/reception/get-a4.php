<?php
ob_start();
 session_start(); // Inicia la sesión
require_once __DIR__."/../../vendor/autoload.php";
use Spipu\Html2Pdf\Html2Pdf;

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    try {
        // Establece los encabezados para la respuesta
        header('Content-Type: application/pdf');
        header('Content-Disposition: inline; filename="ticket.pdf"');

        //FORMACION DE BODY///////////

        $data = json_decode(file_get_contents("php://input"), true);
        $sales = !empty($data['sales']) ? $data['sales'] : []; // Valor por defecto: array vacío
        $client = !empty($data['client']) ? $data['client'] : []; // Valor por defecto: array vacío
        $company = !empty($data['company']) ? $data['company'] : []; // Valor por 
         $reservation = !empty($data['reservation']) ? $data['reservation'] : []; // Valor por 
         $type_print = !empty($data['type_print']) ? $data['type_print'] : ""; // Valor por 
        
        $type = $type_print == "03" ? "BOLETA ELECTRÓNICA" : "FACTURA  ELECTRÓNICA ";
        $serie = $type_print == "03"  ? "B001" : "F001";
        // Asigna el valor de la sesión a la variable, o "administrador" si no está definida
        $username = isset($_SESSION['username']) ? $_SESSION['username'] : 'administrador';
        $totalSinIGV = $totalSinIGV * 0.18;
        $totalAmount = 0.00;
        
      
        if (!empty($reservation)) {
       // Crear un nuevo producto basado en la reserva
        $newSale = [
        'produc_name' => 'Habitación N° ' . $reservation['number'], // Cambiar 'number' según tu estructura
        'product_precie' => (float)$reservation['amountRoom'], // Cambiar 'amountRoom' según tu estructura
        'amount' => (float)$reservation['amount'],
        'quantity' => 1 // Cantidad fija como 1
      ];

         // Agregar el nuevo producto a la lista de ventas
         $sales[] = $newSale; // Usar [] para agregar al final del array
     }
 //FINALIZACION B

        // Crea una nueva instancia de Html2Pdf con tamaño personalizado
        $html2pdf = new Html2Pdf('P', [80, 200], 'es', true, 'UTF-8');

        // Aquí está el contenido HTML que quieres convertir a PDF
       // $content = "<h1>Ticket de Compra</h1><p>Este es un ticket generado usando Html2Pdf.</p>";
        ob_start(); // Inicia el almacenamiento en búfer de salida
        require_once __DIR__.'/../../factura/print-tikect.php';
        $content = ob_get_clean();

        // Establece el contenido del PDF
        $html2pdf->writeHTML($content);

        // Genera y devuelve el PDF como cadena
        $pdfContent = $html2pdf->output('ticket.pdf', 'S'); // Cambiado a 'S' para obtenerlo como cadena

        // Imprime el contenido del PDF
        echo $pdfContent;
    } catch (Exception $e) {
        echo $e;
        exit;
    }
} else {
    echo "Solicitud no válida.";
    exit;
}
?>
