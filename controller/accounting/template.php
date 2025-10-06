<?php
// =============================================
// VARIABLES EN CABECERA (DATOS SIMULADOS)
// =============================================
$col_span = 27;

// Datos de empresa
$empresa_razon_social = 'HOTEL SUGAMA S.A.C.';
$empresa_nombre_comercial = 'HOTEL SUGAMA';
$empresa_ruc = '20123456789';

// Configuración
$periodo = 'ENERO 2023';
$formapago = true; // Mostrar columna forma de pago
$estadocpe = true; // Mostrar columna estado

// Variables para totales
$totalfinalExonerado = 0;
$totalfinalGravada = 0;
$totalfinalIGV = 0;
$totalfinalImporte = 0;

// Constante para cálculos
define('igv_dec2', 1.18);




// Datos simulados de ventas
$dato = [
    (object)[
        'fec_ven' => '2023-01-15',
        'desc_td' => 'FACTURA',
        'ser_doc' => 'F001',
        'nro_doc' => '1',
        'Cliente' => (object)[
            'tipo_cliente' => '2',
            'ruc' => '20123456789',
            'nombre' => 'CLIENTE DEMO 1'
        ],
        'Detalle' => [
            (object)['codigo_afectacion' => '10', 'valor_venta' => 100, 'total_igv' => 18],
            (object)['codigo_afectacion' => '20', 'valor_venta' => 50, 'total_igv' => 0]
        ],
        'comis_del' => 10,
        'desc_monto' => 5,
        'rc_total' => 2,
        'estado' => 'a',
        'enviado_sunat' => '1',
        'desc_tp' => 'CONTADO'
    ],
    (object)[
        'fec_ven' => '2023-01-18',
        'desc_td' => 'BOLETA DE VENTA',
        'ser_doc' => 'B001',
        'nro_doc' => '1',
        'Cliente' => (object)[
            'tipo_cliente' => '1',
            'dni' => '12345678',
            'nombre' => 'CLIENTE DEMO 2'
        ],
        'Detalle' => [
            (object)['codigo_afectacion' => '10', 'valor_venta' => 200, 'total_igv' => 36]
        ],
        'comis_del' => 5,
        'desc_monto' => 10,
        'rc_total' => 0,
        'estado' => 'a',
        'enviado_sunat' => '1',
        'desc_tp' => 'CRÉDITO'
    ]
];
?>
<!-- ============================================= -->
<!-- HTML -->
<!-- ============================================= -->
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
            <?= $empresa_nombre_comercial ?> - 
            <?= $empresa_ruc ?>
        </td>
    </tr>
    <tr>
        <td colspan="<?= $col_span ?>" class="text-center font-weight">
            FORMATO 14.1 : "REGISTRO DE VENTAS E INGRESOS DEL PERIODO <?= $periodo ?>"
        </td>
    </tr>
    
    <!-- ENCABEZADOS DE COLUMNAS -->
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
        $date_of_issue = date('d-m-Y', strtotime($row->fec_ven));
        $tipo = ['BOLETA DE VENTA' => "03", "FACTURA" => '01'];
        $document_type_id = $tipo[$row->desc_td] ?? '01';
        
        $total_ope_gravadas = 0;
        $total_igv_gravadas = 0;
        $total_ope_exoneradas = 0;
        $total_igv_exoneradas = 0;
        $total_rc = $row->rc_total;

        foreach($row->Detalle as $d){
            if($d->codigo_afectacion == '10'){
                $total_ope_gravadas += $d->valor_venta;
                $total_igv_gravadas += $d->total_igv;
            } else{
                $total_ope_exoneradas += $d->valor_venta;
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
        $totalfinalEx = 0;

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
    
    <!-- FILA DE TOTALES -->
    <tr>
        <td colspan="10"></td>
        <td class="font-weight">TOTALES</td>
        <td><?= number_format($totalfinalGravada, 2) ?></td>
        <td><?= number_format($totalfinalExonerado,2) ?></td>

        <td colspan="3"></td>
        <td><?=$totalfinalIGV?></td>
        <td></td>
        <td><?=$totalfinalImporte?></td>
        <td colspan="8"></td>
    </tr>
</table>
