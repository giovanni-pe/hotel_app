<?php

namespace Service\Sale;

use Infrastructure\Repository\SaleRepository;

class SaleSearchService
{
    private SaleRepository $SaleRepository;

    public function __construct()
    {
        $this->SaleRepository = new SaleRepository;
    }

    /**
     * Busca ventas basadas en filtros y parámetros específicos.
     *
     * @param string|null $startDate - Fecha de inicio del rango.
     * @param string|null $endDate - Fecha de fin del rango.
     * @param string|null $search - Término de búsqueda en documento o razón social.
     * @param string|null $typeDocument - Tipo de documento.
     * @return array - Lista de ventas encontradas con los campos solicitados.
     */
    public function searchSales(
        ?string $startDate = null,
        ?string $endDate = null,
        ?string $search = null,
        ?string $typeDocument = null
    ): array {
        $searchFields = ['series_correlative', 'id_typeReceipt', 'id_client'];
        $filters = [];
        $rangeFilters = [];
        $joins = [];

        if ($startDate) {
            $rangeFilters[] = ['column' => 'emission_date', 'min' => $startDate];
        }
        if ($endDate) {
            $rangeFilters[] = ['column' => 'emission_date', 'max' => $endDate];
        }
        if ($search) {
            $filters[] = ['id_client', 'LIKE', "%$search%"];
        }
        if ($typeDocument) {
            $filters[] = ['id_typeReceipt', '=', $typeDocument];
        }

        // Selección de columnas específicas basadas en la estructura de la entidad Sale
        $columns = [
            'emission_date AS fecha',
            'id_typeReceipt AS documento',
            'id_payment_method AS pago',
            'id_typeReceipt AS doc_relacionado',
            'id_client AS ruc_dni',
            'description AS razon_social',
            'totalExemptOperations AS exonerada',
            'totalTaxedOperations AS gravada',
            'totalUnaffectedOperations AS inafecta',
            'total_igv AS igv',
            'subtotal + total_igv AS importe'
        ];

        $response = $this->SaleRepository->findWithSearch(
            $search,
            $searchFields,
            $filters,
            $rangeFilters,
            $joins,
            ['emission_date' => 'DESC'],
            1, // Página por defecto
            10, // Registros por página por defecto
            $columns
        );

        return $response['data'];
    }
}
