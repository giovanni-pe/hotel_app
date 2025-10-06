<?php

namespace Service\Product;

use Infrastructure\Repository\ProductRepository;

class ProductSearchService
{
    private ProductRepository $productRepository;

    public function __construct(ProductRepository $productRepository)
    {
        $this->productRepository = $productRepository;
    }

    /**
     * Busca productos basados en términos, filtros, joins y otras configuraciones.
     *
     * @param string|null $searchTerm - Término de búsqueda (parcial) para los campos especificados.
     * @param float|null $minPrice - Precio mínimo para el rango de precios.
     * @param float|null $maxPrice - Precio máximo para el rango de precios.
     * @param int $page - Número de página para la paginación.
     * @param int $perPage - Cantidad de registros por página.
     * @param int|null $category_id - ID de la categoría (opcional).
     * @return array - Lista de productos encontrados.
     */
    public function searchProducts(
        ?string $searchTerm = null,
        ?float $minPrice = null,
        ?float $maxPrice = null,
        int $page = 1,
        int $perPage = 10,
        ?int $category_id = null
    ): array {
        // Validar parámetros de entrada y asignar valores predeterminados si son inválidos
        $searchTerm = $searchTerm ?: null; // Asegurar que sea null si no hay valor
        $minPrice = is_numeric($minPrice) ? (float)$minPrice : 1;
        $maxPrice = is_numeric($maxPrice) ? (float)$maxPrice : null;
        $page = max(1, $page); // Asegurar que la página sea al menos 1
        $perPage = max(1, $perPage); // Asegurar que perPage sea al menos 1
        $category_id = $category_id ?: null;

        // Campos para la búsqueda
        $searchFields = ['name', 'code', 'barcode', 'description'];

        // Filtros específicos
        $filters = ['status' => 1];
        if ($category_id !== null) {
            $filters['product_type_id'] = $category_id;
        }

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
        if ($maxPrice !== null && $maxPrice>0) {
            $rangeFilters[] = [
                'column' => 'price',
                'max' => $maxPrice
            ];
        }


        // Configuración de joins
        $joins = [
            [
                'table' => 'product_types',
                'on' => 'products.product_type_id = product_types.id',
                'type' => 'LEFT'
            ]
        ];

        // Selección de columnas
        $columns = [
            'products.id',
            'products.name',
            'products.price',
            'products.description',
            'products.stock',
            'products.barcode',
            'products.code',
            'products.status',
            'products.created_at',
            'products.photo',
            'product_types.name AS category_name'
        ];

        $response=$this->productRepository->findWithSearch(
            $searchTerm,
            $searchFields,
            $filters,
            $rangeFilters,
            $joins,
            ['created_at' => 'DESC'], // Ordenar por fecha de creación descendente
            $page,
            $perPage,
            $columns
        );
        return $response['data'];
    }
}
