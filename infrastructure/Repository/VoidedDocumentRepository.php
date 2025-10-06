<?php

namespace Infrastructure\Repository;

use Domain\Entity\VoidedDocument;
use Infrastructure\Repository\Base\BaseRepository;


class VoidedDocumentRepository extends BaseRepository
{
    public function __construct()
    {
        parent::__construct('voided_documents', VoidedDocument::class);
    }
   public function listVoids(array $f = []): array
{
    [$where, $types, $vals] = $this->buildWhere($f);

    $sql = "
        SELECT
            id,
            serie_baja,
            correlativo_baja,
            tip_doc_afectado,
            num_doc_afectado,
            motivo_baja_descripcion,
            fecha_emision,
            ticket,
            sunat_status,
            xml_path,
            cdr_zip_path,
            CONCAT_WS('-', serie_baja, correlativo_baja) AS series_correlative,
            CONCAT_WS('-',  tip_doc_afectado, num_doc_afectado) AS doc_afectado
        FROM {$this->tableName}
        {$where}
        ORDER BY fecha_emision DESC, id DESC
    ";

    $stmt = $this->db->prepare($sql);
    if (!$stmt) {
        throw new \RuntimeException('Prepare failed: ' . $this->db->error);
    }

    if ($types !== '') {
        $stmt->bind_param($types, ...$vals);
    }
    if (!$stmt->execute()) {
        throw new \RuntimeException('Execute failed: ' . $stmt->error);
    }

    $res = $stmt->get_result();
    if (!$res) {
        throw new \RuntimeException('get_result failed: ' . $stmt->error);
    }

    return $res->fetch_all(MYSQLI_ASSOC);
}

private function buildWhere(array $f): array
{
    $w = [];
    $t = '';
    $v = [];

    // Filtro SOLO por fecha_emision
    if (!empty($f['date_init'])) {
        $w[] = "fecha_emision >= ?";
        $t  .= 's';
        $v[] = $f['date_init'];
    }
    if (!empty($f['date_end'])) {
        $w[] = "fecha_emision <= ?";
        $t  .= 's';
        $v[] = $f['date_end'];
    }

    // Búsqueda libre
    if (!empty($f['search'])) {
        $like = '%' . mb_strtoupper($f['search'], 'UTF-8') . '%';
        $w[]  = "(UPPER(CONCAT_WS('-', serie_baja, correlativo_baja)) LIKE ?
                  OR UPPER(num_doc_afectado) LIKE ?
                  OR UPPER(motivo_baja_descripcion) LIKE ?
                  OR UPPER(ticket) LIKE ?)";
        $t   .= 'ssss';
        array_push($v, $like, $like, $like, $like);
    }

    $where = $w ? 'WHERE ' . implode(' AND ', $w) : '';
    return [$where, $t, $v];
}

}
