<?php

namespace Service\Services;

use Infrastructure\Repository\ServiceRepository;

class ServiceSearchService
{
    private ServiceRepository $ServiceRepository;

    public function __construct()
    {
        $this->ServiceRepository = new ServiceRepository();
    }

    /**
     * Busca Servicios basados en términos, filtros, joins y otras configuraciones.
     *
     * @param string|null $searchTerm - Término de búsqueda (parcial) para los campos especificados.
     * @param float|null $minPrice - Precio mínimo para el rango de precios.
     * @param float|null $maxPrice - Precio máximo para el rango de precios.
     * @param int $page - Número de página para la paginación.
     * @param int $perPage - Cantidad de registros por página.
     * @return array - Lista de Servicios encontrados.
     */
    public function searchServices(
        ?string $searchTerm = null,
        ?float $minPrice = null,
        ?float $maxPrice = null,
        int $page = 1,
        int $perPage = 10,
    ): array {
        // Validar parámetros de entrada y asignar valores predeterminados si son inválidos
        $searchTerm = $searchTerm ?: null; 
        $minPrice = is_numeric($minPrice) ? (float)$minPrice : null;
        $maxPrice = is_numeric($maxPrice) ? (float)$maxPrice : null;
        $page = max(1, $page); 
        $perPage = max(1, $perPage); 

        // Campos para la búsqueda
        $searchFields = ['name',  'description'];

        // Filtros específicos
        $filters = ['status' => 1, 'category' => 2];


        // Filtros de rango (mínimos y máximos)
        $rangeFilters = [];
        // Filtros de rango (mínimos y máximos)
        $rangeFilters = [];
        if ($minPrice !== null) {
            $rangeFilters[] = [
                'column' => 'price',
                'min' => $minPrice,
            ];
        }
        if ($maxPrice !== null && $maxPrice > 0) {
            $rangeFilters[] = [
                'column' => 'price',
                'max' => $maxPrice
            ];
        }


        // Configuración de joins
        $joins = null;

        // Selección de columnas
        $columns = [
            'services.id',
            'services.name',
            'services.price',
            'services.description',
            'services.status',
            'services.photo'
        ];

        $response = $this->ServiceRepository->findWithSearch(
            $searchTerm,
            $searchFields,
            $filters,
            $rangeFilters,
            $joins,
            ['created_at' => 'DESC'], 
            $page,
            $perPage,
            $columns
        );
        return $response['data'];
    }
}
