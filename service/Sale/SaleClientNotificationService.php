<?php

namespace Service\Sale;

use App\Mailer\MailerFacade;
use Infrastructure\Repository\SaleRepository;

class SaleClientNotificationService
{
    private SaleRepository $saleRepository;

    public function __construct()
    {
        $this->saleRepository = new SaleRepository();
    }


    public function findSaleById(int $saleId): array
    {
        if ($saleId <= 0) {
            throw new \Exception("ID de venta inválido.");
        }

        $saleData = $this->saleRepository->findSaleWithClientById($saleId);

        if (!isset($saleData['status']) || $saleData['status'] !== true || !isset($saleData['data'])) {
            throw new \Exception("Venta no encontrada con el ID proporcionado.");
        }

        $result = is_array($saleData['data']) ? $saleData['data'] : [];

        if (empty($result)) {
            throw new \Exception("Los datos de la venta están vacíos o en formato inválido.");
        }

        return $result;
    }

    public function notifyInvoiceEmissionToClient(array $saleData): void
    {
        if (empty($saleData['client']['email'])) throw new \Exception("Falta el correo electrónico del cliente.");
        if (empty($saleData['sale']['ticket_pdf_url'])) throw new \Exception("Falta la URL del PDF del comprobante.");
        if (empty($saleData['sale']['series_correlative'])) throw new \Exception("Falta el correlativo de la serie del comprobante.");
        if (empty($saleData['client']['name']))throw new \Exception("Falta el nombre del cliente.");
        if (empty($saleData['client']['last_name']))throw new \Exception("Falta el apellido del cliente.");
        

        $clientEmail = $saleData['client']['email'];
        $invoicePdfUrl = $saleData['sale']['ticket_pdf_url'];
        $invoicePdfName = 'invoice.pdf';
        $seriesCorrelative = $saleData['sale']['series_correlative'];
        $clientName = $saleData['client']['name'];
        $clientLastName = $saleData['client']['last_name'];

        $htmlContent = $this->generateEmailContent($clientName, $clientLastName, $seriesCorrelative);

        $attachments = [
            [
                'path' => $invoicePdfUrl,
                'name' => $invoicePdfName
            ]
        ];

        MailerFacade::sendEmail(
            $clientEmail,
            'Emision de Comprobante - SUNAT - Hotel Sugama',
            $htmlContent,
            'Se ha emitido su comprobante electronico',
            $attachments
        );
    }

    private function generateEmailContent(string $clientName, string $clientLastName, string $seriesCorrelative): string
    {
        return "
            <html>
                <head>
                    <style>
                       body {
                            font-family: 'Arial', sans-serif;
                            line-height: 1.6;
                            color: rgb(36, 51, 68);
                            background-color: #f8f9fa;
                            margin: 0;
                            padding: 0;
                        }
                        .header {
                            background: linear-gradient(135deg, rgb(36, 51, 68) 0%, rgb(25, 35, 45) 100%);
                            color: white;
                            padding: 30px 20px;
                            text-align: center;
                            border-bottom: 4px solid rgb(183, 141, 30);
                        }
                        .header h1 {
                            margin: 0;
                            font-size: 28px;
                            font-weight: 600;
                            letter-spacing: 1px;
                        }
                        .header p {
                            margin: 10px 0 0;
                            font-size: 16px;
                            color: rgb(183, 141, 30);
                            font-weight: bold;
                        }
                        .content {
                            max-width: 600px;
                            margin: 30px auto;
                            padding: 30px;
                            background-color: #ffffff;
                            border-radius: 4px;
                            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
                            border-top: 3px solid rgb(183, 141, 30);
                        }
                        .footer {
                            background: rgb(36, 51, 68);
                            color: white;
                            text-align: center;
                            padding: 20px;
                            font-size: 12px;
                        }
                        h2 {
                            color: rgb(36, 51, 68);
                            font-size: 22px;
                            margin-top: 0;
                            border-bottom: 1px solid #eee;
                            padding-bottom: 10px;
                        }
                        .details {
                            margin: 25px 0;
                            padding: 20px;
                            background-color: #f8f9fa;
                            border-left: 4px solid rgb(183, 141, 30);
                            border-radius: 0 4px 4px 0;
                        }
                        .details strong {
                            color: rgb(36, 51, 68);
                        }
                        p {
                            margin-bottom: 16px;
                            font-size: 15px;
                        }
                        .highlight {
                            color: rgb(183, 141, 30);
                            font-weight: bold;
                        }
                        .signature {
                            margin-top: 30px;
                            font-style: italic;
                            color: #666;
                        }
                    </style>
                </head>
                <body>
                    <div class='header'>
                        <h1>Hotel Sugama</h1>
                        <p><strong>Emision de Comprobante - SUNAT</strong></p>
                    </div>
    
                    <div class='content'>
                        <h2>Estimado/a $clientName $clientLastName,</h2>
                        <p>¡Felicitaciones! Usted es un contribuyente distinguido. Nos complace informarle que su factura ha sido emitida con éxito. A continuación, encontrará los detalles de su transaccion:</p>
    
                        <div class='details'>
                            <strong>Correlativo de la Serie:</strong> $seriesCorrelative<br>
                        </div>
    
                        <p>Le hemos adjuntado el documento en formato PDF para su referencia.</p>
                        <p>Gracias por elegir el Hotel Sugama. Si tiene alguna pregunta o requiere asistencia adicional, no dude en ponerse en contacto con nosotros.</p>
                    </div>
    
                    <div class='footer'>
                        <p>Hotel Sugama | Huánuco, Perú</p>
                    </div>
                </body>
            </html>
        ";
    }


    public function sendInvoiceEmissionNotificationBySaleId(int $saleId): array
    {
        try {
            $saleData = $this->findSaleById($saleId);
            $this->notifyInvoiceEmissionToClient($saleData);

            return [
                'status' => true,
                'msg' => 'Notificación enviada correctamente.'
            ];
        } catch (\Exception $e) {
            return [
                'status' => false,
                'msg' => $e->getMessage()
            ];
        }
    }
}
