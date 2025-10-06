<?php

namespace Infrastructure\Repository\Base;

use Infrastructure\DataProvider\DataProvider;
use Domain\Entity\IEntity;
use ReflectionClass;
use ReflectionProperty;
use Exception;

abstract class BaseRepository implements IRepository
{
    protected $db;
    protected $tableName;
    protected $entityClass;

    public function __construct(string $tableName, string $entityClass)
    {
        $dataProvider = new DataProvider();
        $this->db = $dataProvider->getConnection();
        $this->tableName = $tableName;
        $this->entityClass = $entityClass;
    }

    public function findAll(): array
    {
        $sql = "SELECT * FROM {$this->tableName}";
        $result = $this->db->query($sql);

        $entities = [];
        while ($row = $result->fetch_assoc()) {
            $entities[] = $this->mapToEntity($row);
        }

        return $entities;
    }

    public function findById($id): ?IEntity
    {
        $sql = "SELECT * FROM {$this->tableName} WHERE id = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();

        $row = $result->fetch_assoc();
        return $row ? $this->mapToEntity($row) : null;
    }

    public function save(IEntity $entity): array
    {
        $isInsert = $entity->get_id() === null;

        // Manejar fechas automáticamente
        $now = date('Y-m-d H:i:s');
        if ($isInsert) {
            // Establecer `created_at` y `updated_at` para un nuevo registro
            $entity->set_created_at($now);
            $entity->set_updated_at($now);
        } else {
            // Establecer solo `updated_at` para un registro existente
            $entity->set_updated_at($now);
        }

        // Preparar la consulta y ejecutar según sea inserción o actualización
        if ($isInsert) {
            // Insertar nuevo registro
            $columns = $this->getEntityColumns($entity);
            $placeholders = implode(',', array_fill(0, count($columns), '?'));
            $sql = "INSERT INTO {$this->tableName} (" . implode(',', array_keys($columns)) . ") 
                    VALUES ({$placeholders})";

            $stmt = $this->db->prepare($sql);

            // Separar tipos y valores
            $types = implode('', array_column($columns, 0)); // Concatenar tipos
            $values = array_column($columns, 1);            // Obtener valores

            $stmt->bind_param($types, ...$values);
        } else {
            // Actualizar registro existente
            $columns = $this->getEntityColumns($entity, excludeId: true);
            $assignments = implode(',', array_map(fn($col) => "$col = ?", array_keys($columns)));
            $sql = "UPDATE {$this->tableName} SET {$assignments} WHERE id = ?";

            $stmt = $this->db->prepare($sql);

            $types = implode('', array_column($columns, 0)) . 'i';
            $values = array_merge(array_column($columns, 1), [$entity->get_id()]);

            $stmt->bind_param($types, ...$values);
        }

        try {
            $result = $stmt->execute();
            if (!$result) {
                return [
                    'status' => false,
                    'auth' => true,
                    'msg' => 'Error en la inserción: ' . $stmt->error,
                    'data' => ''
                ];
            }
            $id = $isInsert ? $this->db->insert_id : $entity->get_id();
            return [
                'status' => true,
                'auth' => true,
                'msg' => 'Registro exitoso',
                'data' => $id
            ];
        } catch (Exception $e) {
            return [
                'status' => false,
                'auth' => true,
                'msg' => 'Excepción: ' . $e->getMessage(),
                'data' => ''
            ];
        }
    }


    public function delete($id): array
    {
        $sql = "DELETE FROM {$this->tableName} WHERE id = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param("i", $id);

        try {
            $result = $stmt->execute();
            if (!$result) {
                // Si la ejecución falla, devolver un estado de error
                return [
                    'status' => false,
                    'auth' => true,
                    'msg' => 'Error en la eliminación: ' . $stmt->error,
                    'data' => ''
                ];
            }

            // Retornar los valores de estado
            return [
                'status' => true,
                'auth' => true,
                'msg' => 'Eliminación exitosa',
                'data' => $id
            ];
        } catch (Exception $e) {
            // Manejo de excepciones
            return [
                'status' => false,
                'auth' => true,
                'msg' => 'Excepción: ' . $e->getMessage(),
                'data' => ''
            ];
        }
    }


    protected function mapToEntity(array $row): IEntity
    {
        $entity = new $this->entityClass();

        foreach ($row as $column => $value) {
            $setter = 'set_' . ucfirst($column);
            if (method_exists($entity, $setter)) {
                $entity->$setter($value);
            }
        }

        return $entity;
    }

    protected function getEntityColumns(IEntity $entity, bool $excludeId = false): array
    {
        // Serializar la entidad a un arreglo
        $properties = $entity->jsonSerialize();

        // Excluir campos no deseados, como "requiredFields"
        $excludedFields = ['requiredFields'];
        $filteredProperties = array_filter(
            $properties,
            fn($key) => !in_array($key, $excludedFields, true),
            ARRAY_FILTER_USE_KEY
        );

        $columns = [];
        foreach ($filteredProperties as $propertyName => $value) {
            if ($excludeId && $propertyName === 'id') {
                continue;
            }

            // Determinar el tipo (i = entero, d = decimal, s = cadena)
            $type = is_int($value) ? "i" : (is_float($value) ? "d" : "s");
            $columns[$propertyName] = [$type, $value];
        }

        return $columns;
    }

    /**
     * Realiza una consulta con soporte para búsqueda por similitud, filtros, joins, selección de columnas y ordenamientos.
     * Devuelve las entidades mapeadas si no hay joins, o un array con todos los datos si hay joins.
     *
     * @param string|null $searchTerm - El término de búsqueda (por ejemplo, 'john', 'abc')
     * @param array|null $searchFields - Los campos en los que se realizará la búsqueda (por ejemplo, ['name', 'description'])
     * @param array|null $filters - Filtros adicionales (por ejemplo, ['status' => 'active'])
     * @param array|null $rangeFilters - Filtros por rangos
     * @param array|null $joins - Un arreglo de joins, cada uno con 'table', 'on', y 'type' (por defecto LEFT)
     * @param array|null $orderBy - Un arreglo con los campos para ordenar (campo => dirección), por defecto null
     * @param int $page - Número de página (empezando desde 1), por defecto 1
     * @param int $perPage - Cantidad de registros por página, por defecto 10
     * @param array|null $columns - Un arreglo de las columnas a seleccionar (por defecto null para SELECT *), por defecto null
     * 
     * @return array - Un arreglo con las entidades mapeadas o los datos completos, dependiendo de si hay joins
     */
    public function findWithSearch(
        ?string $searchTerm = null,
        ?array $searchFields = null,
        ?array $filters = null,
        ?array $rangeFilters = null, // Filtros de rango (por ejemplo, min y max)
        ?array $joins = null,
        ?array $orderBy = null,
        int $page = 1,
        int $perPage = 10,
        ?array $columns = null
    ): array {
        try {
            // Inicializar las cláusulas WHERE y parámetros
            $whereClauses = [];
            $params = [];
            $types = '';

            // Filtros específicos (igualdad, operadores específicos)
            if ($filters !== null) {
                foreach ($filters as $column => $value) {
                    $whereClauses[] = "{$this->tableName}.{$column} = ?";
                    $params[] = $value;
                    $types .= is_int($value) ? 'i' : (is_float($value) ? 'd' : 's');
                }
            }

            // Filtros de rango (mínimos y máximos)
            if ($rangeFilters !== null) {
                foreach ($rangeFilters as $filter) {
                    $column = $filter['column'] ?? null;
                    $min = $filter['min'] ?? null;
                    $max = $filter['max'] ?? null;

                    if ($column) {
                        if ($min !== null) {
                            $whereClauses[] = "{$this->tableName}.{$column} >= ?";
                            $params[] = $min;
                            $types .= is_int($min) ? 'i' : (is_float($min) ? 'd' : 's');
                        }
                        if ($max !== null) {
                            $whereClauses[] = "{$this->tableName}.{$column} <= ?";
                            $params[] = $max;
                            $types .= is_int($max) ? 'i' : (is_float($max) ? 'd' : 's');
                        }
                    }
                }
            }

            // Búsqueda por similitud
            if ($searchTerm !== null && $searchFields !== null) {
                $searchClauses = [];
                foreach ($searchFields as $field) {
                    $searchClauses[] = "{$this->tableName}.{$field} LIKE ?";
                    $params[] = '%' . $searchTerm . '%';
                    $types .= 's';
                }
                if (!empty($searchClauses)) {
                    $whereClauses[] = '(' . implode(' OR ', $searchClauses) . ')';
                }
            }

            // Construir los JOINs
            $joinClauses = [];
            if ($joins !== null) {
                foreach ($joins as $join) {
                    $type = strtoupper($join['type'] ?? 'LEFT'); // Default to LEFT JOIN
                    $joinClauses[] = "{$type} JOIN {$join['table']} ON {$join['on']}";
                }
            }

            // Construir la cláusula ORDER BY
            $orderClauses = [];
            if ($orderBy !== null) {
                foreach ($orderBy as $column => $direction) {
                    $orderClauses[] = "{$this->tableName}.{$column} " . strtoupper($direction);
                }
            }

            // Selección de columnas específicas (si se pasa el parámetro $columns)
            $selectColumns = $columns ? implode(', ', $columns) : "{$this->tableName}.*";

            // Construir la consulta SQL
            $sql = "SELECT {$selectColumns} FROM {$this->tableName}";

            // Agregar los JOINs
            if ($joinClauses) {
                $sql .= ' ' . implode(' ', $joinClauses);
            }

            // Agregar la cláusula WHERE
            if ($whereClauses) {
                $sql .= ' WHERE ' . implode(' AND ', $whereClauses);
            }

            // Agregar el ORDER BY
            if ($orderClauses) {
                $sql .= ' ORDER BY ' . implode(', ', $orderClauses);
            }

            // Paginación (LIMIT y OFFSET)
            $offset = ($page - 1) * $perPage;
            $sql .= " LIMIT ? OFFSET ?";
            $params[] = $perPage;
            $params[] = $offset;
            $types .= 'ii';

            // Ejecutar la consulta
            $stmt = $this->db->prepare($sql);
            $stmt->bind_param($types, ...$params);
            $stmt->execute();
            $result = $stmt->get_result();

            // Verificar si hay joins
            if ($joins) {
                $allData = [];
                while ($row = $result->fetch_assoc()) {
                    $allData[] = $row;
                }
                return [
                    'status' => true,
                    'auth' => true,
                    'msg' => 'Consulta exitosa',
                    'data' => $allData
                ];
            }

            // Si no hay joins, mapear a entidades
            $entities = [];
            while ($row = $result->fetch_assoc()) {
                $entities[] = $this->mapToEntity($row);
            }

            return [
                'status' => true,
                'auth' => true,
                'msg' => 'Consulta exitosa',
                'data' => $entities
            ];
        } catch (Exception $e) {
            // Manejo de excepciones
            return [
                'status' => false,
                'auth' => true,
                'msg' => 'Excepción: ' . $e->getMessage(),
                'data' => []
            ];
        }
    }
    public function saveTransactional(IEntity $entity, $connection): array
    {
        $isInsert = $entity->get_id() === null;
        $now = date('Y-m-d H:i:s');
        if ($isInsert) {
            $entity->set_created_at($now);
            $entity->set_updated_at($now);
        } else {
            $entity->set_updated_at($now);
        }

        if ($isInsert) {
            // Insertar nuevo registro
            $columns = $this->getEntityColumns($entity);
            $placeholders = implode(',', array_fill(0, count($columns), '?'));
            $sql = "INSERT INTO {$this->tableName} (" . implode(',', array_keys($columns)) . ") 
                VALUES ({$placeholders})";

            $stmt = $connection->prepare($sql);
            if (!$stmt) {
                return [
                    'status' => false,
                    'auth' => true,
                    'msg' => 'Error preparando la consulta: ' . $connection->error,
                    'data' => ''
                ];
            }

            // Concatenar tipos y obtener valores
            $types = implode('', array_column($columns, 0));
            $values = array_column($columns, 1);

            $stmt->bind_param($types, ...$values);
        } else {

            $columns = $this->getEntityColumns($entity, excludeId: true);
            $assignments = implode(',', array_map(fn($col) => "$col = ?", array_keys($columns)));
            $sql = "UPDATE {$this->tableName} SET {$assignments} WHERE id = ?";

            $stmt = $connection->prepare($sql);
            if (!$stmt) {
                return [
                    'status' => false,
                    'auth' => true,
                    'msg' => 'Error preparando la consulta: ' . $connection->error,
                    'data' => ''
                ];
            }

            $types = implode('', array_column($columns, 0)) . 'i';
            $values = array_merge(array_column($columns, 1), [$entity->get_id()]);

            $stmt->bind_param($types, ...$values);
        }

        try {
            $result = $stmt->execute();
            if (!$result) {
                return [
                    'status' => false,
                    'auth' => true,
                    'msg' => 'Error en la inserción/actualización: ' . $stmt->error,
                    'data' => ''
                ];
            }
            $id = $isInsert ? $connection->insert_id : $entity->get_id();
            return [
                'status' => true,
                'auth' => true,
                'msg' => 'Registro exitoso',
                'data' => $id
            ];
        } catch (Exception $e) {
            return [
                'status' => false,
                'auth' => true,
                'msg' => 'Excepción: ' . $e->getMessage(),
                'data' => ''
            ];
        }
    }
       protected function executeQuery($query, $params = []) {
        try {

            $stmt = $this->db->prepare($query);
            if (!$stmt)  throw new Exception("Error en la preparación de la consulta: " . $this->db->error);
            if (!empty($params)) {
                //$types = str_repeat('s', count($params)); 
                $types = $this->getParamTypes($params);; 
                $stmt->bind_param($types, ...$params);
            }
            $stmt->execute();
            return $stmt;
        } catch (Exception $e) {
            throw new Exception("ERROR::" . $e->getMessage());
        
        }
    }
    protected function getParamTypes($params) {
        $types = '';
        foreach ($params as $param) {
            if (is_int($param)) {
                $types .= 'i'; // Entero
            } elseif (is_float($param)) {
                $types .= 'd'; // Doble
            } elseif (is_string($param)) {
                $types .= 's'; // String
            } else {
                $types .= 's'; // Por defecto, tratar como string
            }
        }
        return $types;
    }
      protected function getFilteredColumns(array $columnsToExclude = ['id', 'created_at', 'updated_at']): array {
        return array_filter($this->getTableColumns(), function ($column) use ($columnsToExclude) {
            return !in_array($column, $columnsToExclude);
        });
    }
       protected function getTableColumns(): array {
        try {
          
            $query = "SHOW COLUMNS FROM {$this->tableName}";
            $result = $this->db->query($query);
            if (!$result)  throw new Exception("Error al obtener las columnas: " . $this->db->error);
            $columns = [];
            while ($row = $result->fetch_assoc()) {
                $columns[] = $row['Field'];
            }
            return $columns;
    } catch (Exception $e) {
        throw new Exception("ERROR::" . $e->getMessage());
    
    }
    }
     protected function buildInsertQuery(array $columns): string {
        return "INSERT INTO {$this->tableName} (" . implode(", ", $columns) . ") VALUES (" . str_repeat("?, ", count($columns) - 1) . "?)";
    }
       protected function getParamsFromData(array $data, array $columns): array {
        return array_map(function ($column) use ($data) {
            return $data[$column] ?? null;
        }, $columns);
    }
     protected function buildUpdateQuery(array $columns): string {
        return "UPDATE {$this->tableName} SET " . implode(", ", array_map(function ($column) {
            return "$column = ?";
        }, $columns)) . " WHERE id = ?";
    }
}
