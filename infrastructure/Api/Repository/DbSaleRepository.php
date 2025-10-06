<?php

namespace Infrastructure\Api\Repository;

use Domain\Entity\Sale;
use Infrastructure\Repository\Base\BaseRepository;

class DbSaleRepository extends BaseRepository
{
    public function __construct()
    {
        parent::__construct('sales', Sale::class);
    }

    public function getAllWithDetails($start_date = null, $end_date = null): array
    {
        $start_date = $start_date . ' 00:00:00';
        $end_date = $end_date . ' 23:59:59';

        $sql = "SELECT s.*, pm.descripcion as desc_tp FROM {$this->tableName} s 
        INNER JOIN pay_modes pm ON s.id_payment_method = pm.id
        WHERE s.isSubmit=1 ";

        // Filtro por fecha de emisión
        if ($start_date && $end_date) {
            $sql .= " AND s.emission_date  BETWEEN '{$this->db->real_escape_string($start_date)}' AND '{$this->db->real_escape_string($end_date)}'";
        } elseif ($start_date) {
            $sql .= " AND s.emission_date  >= '{$this->db->real_escape_string($start_date)}'";
        } elseif ($end_date) {
            $sql .= " AND s.emission_date  <= '{$this->db->real_escape_string($end_date)}'";
        }

        $sql .= " AND (s.correlative != 'NOT_EMIT' OR s.correlative IS NULL)";
        $sql .= " ORDER BY s.correlative ASC";

        $result = $this->db->query($sql);
        $sales = [];

        while ($row = $result->fetch_assoc()) {
            $row['Cliente'] = [
                'id_cliente' => $row['id_client'],
                'tipo_cliente' => $row['client_document_type_code'] ?? '',
                'dni' => $row['document_number'] ?? '',
                'ruc' => '',
                'nombre' => $row['denomination'] ?? '',
                'telefono' => $row['client_phone_number'] ?? '',
                'fecha_nac' => $row['fecha_nac'] ?? '1970-01-01',
                'direccion' => $row['client_address'] ?? '',
                'referencia' => '',
                'estado' => 'a'
            ];
            $row['id_ven'] = $row['id'] ?? null;
            $row['pago_efe'] = $row['pago_efe'] ?? 0.0;
            $row['pago_tar'] = $row['pago_tar'] ?? 0.0;
            $row['stotal'] =  $row['amount'] ?? 0.0;
            $row['fec_ven'] = $row['fec_ven'] ?? $row['emission_date'] ?? null;
            $row['desc_td'] = $row['desc_td'] ?? $row['document_type'] ?? null;
            $row['ser_doc'] = $row['series'] ?? null;
            $row['created_at'] = $row['created_at'] ?? null;
            $row['nro_doc'] = isset($row['correlative']) ? str_pad($row['correlative'], 8, '0', STR_PAD_LEFT) : null;
            $row['estado'] = $row['estado']
                ?? (isset($row['voucher_status'])
                    ? ($row['voucher_status'] === 'ACEPTADO' ? 'a' : 'i')
                    : null);
            $row['total'] =  $row['amount'] ?? 0.0;
            $row['id_cli'] = $row['id_client'] ?? null;
            $row['igv'] = $row['igv'] ?? 0.0;
            $row['desc_tipo'] = $row['desc_tipo'] ?? null;
            $row['desc_personal'] = $row['desc_personal'] ?? null;
            $row['desc_caja'] = $row['desc_caja'] ?? null;
            $row['Pedido'] = $row['Pedido'] ?? false;
            $row['enviado_sunat'] = $row['isSubmit'];
            $row['Detalle'] = $this->getSaleDetailsBySaleId((int)$row['id']);
            $sales[] = $row;
        }
        return $sales;
    }
    private function getSaleDetailsBySaleId(int $saleId): array
    {
        $sql = "SELECT * FROM sale_details WHERE sale_id = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param("i", $saleId);
        $stmt->execute();
        $result = $stmt->get_result();
        $details = [];
        while ($row = $result->fetch_assoc()) {
            $details[] = [
                'codigo_producto' => $row['cod_producto'],
                'nombre_producto' => $row['description'],
                'codigo_afectacion' => $row['tip_afe_igv'],
                'cantidad' => $row['quantity'],
                'valor_unitario' => $row['mto_valor_unitario'],
                'precio_unitario' => $row['mto_precio_unitario'],
                'valor_venta' => $row['mto_valor_venta'],
                'total_igv' => $row['total_impuestos']
            ];
        }
        return $details;
    }
}
