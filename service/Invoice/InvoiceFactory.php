<?php

namespace Service\Invoice;

use Greenter\Model\Client\Client;
use Greenter\Model\Company\Address;
use Greenter\Model\Company\Company;
use Greenter\Model\Sale\Invoice;
use Greenter\Model\Sale\FormaPagos\FormaPagoContado;
use Greenter\Model\Sale\SaleDetail;
use Greenter\Model\Sale\Legend;
use DateTime;
use Exception;

class InvoiceFactory
{
    // Método estático para crear la Factura
    public static function createInvoice($data, $company, $client)
    {
        $address = self::createAddress($company);
        $companyData = self::createCompany($company, $address);
        $clientData = self::createClient($client);
        $invoice = self::createInvoiceObject($data, $companyData, $clientData);
        $details = self::createDetails($data['items'], $data['current_igv_percent']);
        $invoice->setDetails($details);
        self::applyTaxes($invoice, $details, $data);
        self::addLegends($invoice, $data);
        return $invoice;
    }

    // Método para crear la dirección
    private static function createAddress($company)
    {
        return (new Address())
            ->setUbigueo($company['ubigeo'])
            ->setDepartamento($company['depEmisor'])
            ->setProvincia($company['provEmisor'])
            ->setDistrito($company['distEmisor'])
            ->setDireccion($company['direccion'])
            ->setCodLocal('0000'); // Por defecto
    }

    // Método para crear la empresa
    private static function createCompany($company, $address)
    {
        return (new Company())
            ->setRuc($company['ruc'])
            ->setRazonSocial($company['razon_social'])
            ->setNombreComercial($company['nombre_comercial'])
            ->setAddress($address);
    }

    // Método para crear el cliente
    private static function createClient($client)
    {
        return (new Client())
            ->setTipoDoc($client['tipoDoc'])
            ->setNumDoc($client['numDoc'])
            ->setRznSocial($client['razonSocial']);
    }

    // Método para crear la factura (Invoice)
    private static function createInvoiceObject($data, $companyData, $clientData)
    {
        return (new Invoice())
            ->setUblVersion('2.1')
            ->setTipoOperacion('0101') // Venta - Cat.51
            ->setTipoDoc($data['tipComp']) // '01'=Factura, '03'=Boleta
            ->setSerie($data['serieComp'])
            ->setCorrelativo($data['numeroComp'])
            ->setFechaEmision(new \DateTime($data['emission_date']))
            ->setFormaPago(new FormaPagoContado()) // Pago al contado
            ->setTipoMoneda($data['tipMoneda'])
            ->setCompany($companyData)
            ->setClient($clientData);
        
    }

    // Método para crear los detalles de los productos/servicios
    private static function createDetails($items, $current_igv_percent)
    {
        $details = [];
        foreach ($items as $item) {
            $details[] = self::createDetail($item, $current_igv_percent);
        }
        return $details;
    }




    public static function createDetail(InvoiceItem $itemDTO, $current_igv_percent)
    {
        // Calculamos la base de IGV
        $mtoBaseIgv = self::calcularBaseIgv($itemDTO);

        // Determinamos el porcentaje de IGV según el tipo de afectación
        $porcentajeIgv = self::obtenerPorcentajeIgv($itemDTO, $current_igv_percent);

        // Calculamos el IGV
        $igv = ($mtoBaseIgv * $porcentajeIgv) / 100;

        // Calculamos el total de impuestos (es el IGV en este caso)
        $totalImpuestos = $igv;

        // Calculamos el monto valor venta (sin impuestos)
        $mtoValorVenta = $itemDTO->getMtoValorUnitarioItem() * $itemDTO->getCtdUnidadItem();

        // Monto unitario con IGV aplicado
        $mtoPrecioUnitario = self::calcularMontoUnitarioConIgv($itemDTO, $porcentajeIgv);

        // Crear el objeto SaleDetail con los valores calculados
        return (new SaleDetail())
            ->setCodProducto($itemDTO->getCodItem())
            ->setUnidad($itemDTO->getCodUnidadItem() ?? 'NIU')
            ->setCantidad($itemDTO->getCtdUnidadItem())
            ->setMtoValorUnitario($itemDTO->getMtoValorUnitarioItem())
            ->setDescripcion($itemDTO->getDesItem() ?? '')
            ->setMtoBaseIgv($mtoBaseIgv)
            ->setPorcentajeIgv($porcentajeIgv)
            ->setIgv($igv)
            ->setTipAfeIgv($itemDTO->getTipAfeIGVItem() ?? '20')
            ->setTotalImpuestos($totalImpuestos)
            ->setMtoValorVenta($mtoValorVenta)
            ->setMtoPrecioUnitario($mtoPrecioUnitario);
    }


 
    private static function calcularBaseIgv(InvoiceItem $itemDTO)
    {
        return $itemDTO->getMtoValorUnitarioItem() * $itemDTO->getCtdUnidadItem();
    }

    private static function obtenerPorcentajeIgv(InvoiceItem $itemDTO, $current_igv_percent)
    {

        if ($itemDTO->getTipAfeIGVItem() === '10') {

            return $current_igv_percent ? $current_igv_percent : 18;
        }
        return 0;
    }

    private static function calcularMontoUnitarioConIgv(InvoiceItem $itemDTO, $porcentajeIgv)
    {
        // Si el tipo de afectación es "10" (gravado), aplicamos el porcentaje de IGV
        if ($porcentajeIgv > 0) {
            $mtoBaseIgv = $itemDTO->getMtoValorUnitarioItem(); // Solo el valor unitario
            return $mtoBaseIgv + ($mtoBaseIgv * $porcentajeIgv) / 100; // Monto con IGV aplicado
        }

        // Si no se aplica IGV (exonerado, inafecto), devolvemos el monto unitario original
        return $itemDTO->getMtoValorUnitarioItem();
    }



    private static function applyTaxes($invoice, $details, $data)
    {
        $totalTaxable = 0;  // Monto Gravado
        $totalExonerated = 0;  // Monto Exonerado
        $totalInafect = 0;  // Monto Inafecto
        $totalTax = 0;  // Total IGV
        $totalFree = 0;  // Monto Gratuito

        // Calcular el monto gravado, exonerado, inafecto y el IGV según el tipo de afectación
        foreach ($details as $detail) {
            $montoBase = $detail->getMtoValorVenta();  // Monto Base del item
            $tipoAfectacion = $detail->getTipAfeIgv();  // Tipo de afectación

            // Manejar cada tipo de afectación de manera explícita
            if ($tipoAfectacion === '10') {  // Gravado (tasa estándar)
                $totalTaxable += $montoBase;
                $totalTax += $detail->getIgv();  // Agregar IGV
            } elseif ($tipoAfectacion === '20') {  // Exonerado
                $totalExonerated += $montoBase;
            } elseif ($tipoAfectacion === '30') {  // Inafecto
                $totalInafect += $montoBase;
            } elseif ($tipoAfectacion === '40') {  // Gratuito
                $totalFree += $montoBase;
            } else {
                // Si el tipo de afectación no es válido, lanzar una excepción o manejarlo adecuadamente
                throw new Exception("Tipo de afectación desconocido: " . $tipoAfectacion);
            }
        }

        // Establecer los valores en el invoice solo si tienen un valor mayor que 0
        if ($totalTaxable > 0) {
            $invoice->setMtoOperGravadas($totalTaxable);
        }
        if ($totalExonerated > 0) {
            $invoice->setMtoOperExoneradas($totalExonerated);  // Monto exonerado
        }
        if ($totalInafect > 0) {
            $invoice->setMtoOperInafectas($totalInafect);  // Monto inafecto
        }
        if ($totalFree > 0) {
            $invoice->setMtoOperGratuitas($totalFree);  // Monto gratuito
        }
    
            $invoice->setMtoIGV($totalTax);  // Total IGV
            $invoice->setTotalImpuestos($totalTax);  // Total impuestos (IGV)
        

        // Valor venta total (gravado + exonerado + inafecto)
        $invoice->setValorVenta($totalTaxable + $totalExonerated + $totalInafect);

        // Subtotal (total antes de impuestos)
        $invoice->setSubTotal($totalTaxable + $totalExonerated + $totalInafect + $totalFree);

        // Monto total de la venta (con impuestos incluidos)
        $invoice->setMtoImpVenta($totalTaxable + $totalTax + $totalExonerated + $totalInafect + $totalFree);
    }


    // Método para añadir leyendas (si es necesario, por ejemplo monto en letras)
    private static function addLegends($invoice, $data)
    {
        // Obtener el monto total en letras
        $totalInWords = self::MontoMonetarioEnLetras($invoice->getSubTotal(), $invoice->getTipoMoneda());

        $legend = (new Legend())
            ->setCode('1000')
            ->setValue($totalInWords);

        $invoice->setLegends([$legend]);
    }


    // Método auxiliar para convertir números a letras (ejemplo: "S/. 1000" => "Mil soles")
    private static function NumerosALetras($monto)
    {
        $maximo = pow(10, 9);
        $unidad = array(1 => "UNO", 2 => "DOS", 3 => "TRES", 4 => "CUATRO", 5 => "CINCO", 6 => "SEIS", 7 => "SIETE", 8 => "OCHO", 9 => "NUEVE");
        $decena = array(10 => "DIEZ", 11 => "ONCE", 12 => "DOCE", 13 => "TRECE", 14 => "CATORCE", 15 => "QUINCE", 20 => "VEINTE", 30 => "TREINTA", 40 => "CUARENTA", 50 => "CINCUENTA", 60 => "SESENTA", 70 => "SETENTA", 80 => "OCHENTA", 90 => "NOVENTA");
        $prefijo_decena = array(10 => "DIECI", 20 => "VEINTI", 30 => "TREINTA Y ", 40 => "CUARENTA Y ", 50 => "CINCUENTA Y ", 60 => "SESENTA Y ", 70 => "SETENTA Y ", 80 => "OCHENTA Y ", 90 => "NOVENTA Y ");
        $centena = array(100 => "CIEN", 200 => "DOSCIENTOS", 300 => "TRESCIENTOS", 400 => "CUANTROCIENTOS", 500 => "QUINIENTOS", 600 => "SEISCIENTOS", 700 => "SETECIENTOS", 800 => "OCHOCIENTOS", 900 => "NOVECIENTOS");
        $prefijo_centena = array(100 => "CIENTO ", 200 => "DOSCIENTOS ", 300 => "TRESCIENTOS ", 400 => "CUANTROCIENTOS ", 500 => "QUINIENTOS ", 600 => "SEISCIENTOS ", 700 => "SETECIENTOS ", 800 => "OCHOCIENTOS ", 900 => "NOVECIENTOS ");
        $sufijo_miles = "MIL";
        $sufijo_millon = "UN MILLON";
        $sufijo_millones = "MILLONES";

        $base = strlen(strval($monto));
        $pren = intval(floor($monto / pow(10, $base - 1)));
        $prencentena = intval(floor($monto / pow(10, 3)));
        $prenmillar = intval(floor($monto / pow(10, 6)));
        $resto = $monto % pow(10, $base - 1);
        $restocentena = $monto % pow(10, 3);
        $restomillar = $monto % pow(10, 6);

        if (!$monto) return "";

        if (is_int($monto) && $monto > 0 && $monto < abs($maximo)) {
            switch ($base) {
                case 1:
                    return $unidad[$monto];
                case 2:
                    return array_key_exists($monto, $decena)  ? $decena[$monto]  : $prefijo_decena[$pren * 10] . self::NumerosALetras($resto);
                case 3:
                    return array_key_exists($monto, $centena) ? $centena[$monto] : $prefijo_centena[$pren * 100] . self::NumerosALetras($resto);
                case 4:
                case 5:
                case 6:
                    return ($prencentena > 1) ? self::NumerosALetras($prencentena) . " " . $sufijo_miles . " " . self::NumerosALetras($restocentena) : $sufijo_miles . " " . self::NumerosALetras($restocentena);
                case 7:
                case 8:
                case 9:
                    return ($prenmillar > 1)  ? self::NumerosALetras($prenmillar) . " " . $sufijo_millones . " " . self::NumerosALetras($restomillar)  : $sufijo_millon . " " . self::NumerosALetras($restomillar);
            }
        } else {
            echo "ERROR con el numero - $monto<br/> Debe ser un numero entero menor que " . number_format($maximo, 0, ".", ",") . ".";
        }
    }

    // Función para convertir el monto total a letras con la moneda correspondiente
    private static function MontoMonetarioEnLetras($monto, $moneda)
    {
        $monto = str_replace(',', '', $monto); //ELIMINA LA COMA

        $pos = strpos($monto, '.');

        if ($pos == false) {
            $monto_entero = $monto;
            $monto_decimal = '00';
        } else {
            $monto_entero = substr($monto, 0, $pos);
            $monto_decimal = substr($monto, $pos, strlen($monto) - $pos);
            $monto_decimal = $monto_decimal * 100;
        }

        $monto = (int)($monto_entero);
        if ($moneda == 'PEN') {
            $texto_con = " CON $monto_decimal/100 SOLES";
        } else if ($moneda == 'USD') {
            $texto_con = " CON $monto_decimal/100 DOLARES AMERICANOS";
        }

        return self::NumerosALetras($monto) . $texto_con;
    }
}
