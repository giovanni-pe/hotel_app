<?php
// =============================================
// VARIABLES EN CABECERA (DATOS REALES)
// =============================================
$col_span = 27;

// Datos reales de empresa desde API
$empresa_razon_social = $empresa['razon_social'] ?? 'HOTEL SUGAMA SOCIEDAD ANONIMA CERRADA';
$empresa_nombre_comercial = $empresa['nombre_comercial'] ?? 'SUGAMA - HOTEL';
$empresa_ruc = $empresa['ruc'] ?? '20613466241';

// Configuración dinámica
$periodo = date('F Y', strtotime($ventas[0]['fec_ven'] ?? 'now'));
$formapago = true;
$estadocpe = true;

// Variables para totales
$totalfinalExonerado = 0;
$totalfinalGravada = 0;
$totalfinalIGV = 0;
$totalfinalImporte = 0;

// Constante para cálculos
define('igv_dec2', 1.18);

// Conversión de array asociativo a objeto
$dato = array_map(function($venta) {
    return (object)[
        'created_at' => $venta['created_at'],
        'desc_td' => $venta['desc_td'],
        'ser_doc' => $venta['ser_doc'],
        'nro_doc' => $venta['nro_doc'],
        'Cliente' => (object)$venta['Cliente'],
        'Detalle' => array_map(function($detalle) {
            return (object)$detalle;
        }, $venta['Detalle']),
        'comis_del' => $venta['comis_del'] ?? 0,
        'desc_monto' => $venta['desc_monto'] ?? 0,
        'rc_total' => $venta['rc_total'] ?? 0,
        'estado' => $venta['estado'],
        'enviado_sunat' => $venta['enviado_sunat'],
        'desc_tp' => $venta['desc_tp']
    ];
}, $ventas);
?>

<style>
    .text-center { text-align: center; }
    .font-weight { font-weight: bold; }
    table { border-collapse: collapse; width: 100%; }
    td { padding: 5px; border: 1px solid #000; }
</style>

<table id="bootstrap-table" border='1'>
    <!-- CABECERA -->
    <tr>
        <td colspan="<?= $col_span ?>">
            <?= $empresa_razon_social ?> - 
            <?= $empresa_nombre_comercial ?>  
            <?= $nameTitle ?> - 
            <?= $empresa_ruc ?>
        </td>
    </tr>
    <tr>
        <td colspan="<?= $col_span ?>" class="text-center font-weight">
            FORMATO 14.1 : "REGISTRO DE VENTAS E INGRESOS <?= $period ?? '' ?>"
        </td>
    </tr>
    
    <!-- PRIMER NIVEL DE ENCABEZADOS -->
    <tr>
        <td colspan="2">NUMERO CORRELATIVO DEL REGISTRO O CUO.</td>
        <td>FECHA DE EMISION</td>
        <td>FECHA VENC.</td>
        <td colspan="3">COMPROBANTE DE PAGO</td>
        <td colspan="3">INFORMACION DE CLIENTE</td>
        <td>VALOR EXPORT.</td>
        <td>BASE IMPONIBLE</td>
        <td colspan="2">IMPORTE TOTAL</td>
        <td>ISC</td>
        <td>RC</td>
        <td>IGV</td>
        <td>OTROS TRIB.</td>
        <td>IMPORTE TOTAL</td> 
        <td>TIPO CAMBIO</td>
        <td>MONEDA</td>
        <td colspan="4">REFERENCIA</td>
        <?= $formapago ? '<td>FORMA PAGO</td>' : '' ?>
        <?= $estadocpe ? '<td>ESTADO</td>' : '' ?>
    </tr>
    
    <!-- SEGUNDO NIVEL DE ENCABEZADOS -->
    <tr>
        <td colspan="2"></td>
        <td></td>
        <td></td>
        <td>TIPO</td>
        <td>SERIE</td>
        <td>NUMERO</td>
        <td>TIPO</td>
        <td>RUC</td>
        <td>CLIENTE</td>
        <td></td>
        <td></td>
        <td>EXONERADA</td> 
        <td>INAFECTA</td>
        <td></td>
        <td></td>
        <td></td>
        <td></td>
        <td></td>
        <td></td>
        <td></td>
        <td>FECHA</td>
        <td>TIPO</td>
        <td>SERIE</td>
        <td>NUMERO</td>
        <?= $formapago ? '<td></td>' : '' ?>
        <?= $estadocpe ? '<td></td>' : '' ?>
    </tr>
    
    <!-- FILAS DINÁMICAS -->
    <?php
    $loop = 1;
    foreach($dato as $id => $row) {
        $date_of_issue = date('d-m-Y', strtotime($row->created_at));
        $tipo = ['BOLETA DE VENTA' => "03", "FACTURA" => '01'];
        $document_type_id = $tipo[$row->desc_td] ?? '01';
        
        $total_ope_gravadas = 0;
        $total_igv_gravadas = 0;
        $total_ope_exoneradas = 0;
        $total_igv_exoneradas = 0;
        $total_rc = $row->rc_total;
        $status = $row->estado ?? '';

        foreach($row->Detalle as $d){
            if (isset($status) && $status == 'a') {
                if ($d->codigo_afectacion == '10') {
                    $total_ope_gravadas += $d->valor_venta;
                    $total_igv_gravadas += $d->total_igv;
                } else {
                    $total_ope_exoneradas += $d->valor_venta;
                }
            }
            
        }

        $total_taxed = $total_ope_gravadas - ($row->desc_monto / igv_dec2);
        $total_exonerated = ($total_ope_exoneradas > 0) ? ($total_ope_exoneradas + $row->comis_del) : 0;
        $total_igv = $total_igv_gravadas - ($row->desc_monto - ($row->desc_monto / igv_dec2));
        $total = $total_ope_exoneradas > 0 
            ? $total_taxed + $total_igv + $total_exonerated + $total_rc 
            : $total_taxed + $total_igv + $total_exonerated + $row->comis_del + $total_rc;

        // Acumuladores
        $totalfinalExonerado += $total_exonerated;
        $totalfinalGravada += $total_taxed;
        $totalfinalIGV += $total_igv;
        $totalfinalImporte += $total;
    ?>
    <tr>
        <td>06</td>
        <td><?= $loop++ ?></td>
        <td><?= $date_of_issue ?></td>
        <td></td>
        <td><?= $document_type_id ?></td>
        <td><?= $row->ser_doc ?></td>
        <td><?= $row->nro_doc ?></td>
        <td><?= ($row->Cliente->tipo_cliente == '2') ? '6' : $row->Cliente->tipo_cliente ?></td>
        <td><?= ($row->Cliente->tipo_cliente == '2') ? $row->Cliente->ruc : $row->Cliente->dni ?></td>
        <td><?= $row->Cliente->nombre ?></td>
        <td>0</td>
        <td><?= number_format($total_taxed, 2) ?></td>
        <td><?= number_format($total_exonerated, 2) ?></td>
        <td>0</td>
        <td>0</td>
        <td><?= number_format($total_rc, 2) ?></td>
        <td><?= number_format($total_igv, 2) ?></td>
        <td>0</td>
        <td><?= number_format($total, 2) ?></td>
        <td></td>
        <td>S/</td>
        <td></td>
        <td></td>
        <td></td>
        <td></td>
        <?php if($formapago): ?>
        <td><?= $row->desc_tp ?></td>
        <?php endif; ?>
        <?php if($estadocpe): ?>
        <td>
            <?= match(true) {
                $row->estado == 'i' => 'ANULADO',
                $row->enviado_sunat != '1' && $row->estado == 'a' => 'SIN ENVIAR',
                $row->enviado_sunat == '1' && $row->estado == 'a' => 'ACEPTADO',
                default => 'DESCONOCIDO'
            } ?>
        </td>
        <?php endif; ?>
    </tr>
    <?php } ?>
    
    <!-- TOTALES -->
    <tr>
        <td colspan="10"></td>
        <td class="font-weight">TOTALES</td>
        <td><?= number_format($totalfinalGravada, 2) ?></td>
        <td><?= number_format($totalfinalExonerado,2) ?></td>
        <td colspan="3"></td>
        <td><?= number_format($totalfinalIGV, 2) ?></td>
        <td></td>
        <td><?= number_format($totalfinalImporte, 2) ?></td>
        <td colspan="8"></td>
    </tr>
</table>
