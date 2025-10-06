<?php

namespace Service\Series;


use Infrastructure\Repository\SeriesRepository;
use Domain\Entity\Series;

class SeriesService
{
    private $seriesRepository;

    public function __construct()
    {
        // Aquí se instancia directamente el repositorio
        $this->seriesRepository = new SeriesRepository();
    }

    /**
     * Obtiene la serie basada en documentTypeId y actualiza su correlativo en memoria (sin guardar).
     */
    public function getSeriesAndUpdateCorrelative(int $documentTypeId): ?Series
    {
        // Busca la serie según el documentTypeId
        $serie = $this->seriesRepository->findSeriesByDocumentTypeId($documentTypeId);

        if ($serie) {
            // Incrementa el correlativo localmente
            $serie->set_correlative($serie->get_correlative() + 1);
            return $serie;
        }

        return null;
    }

    /**
     * Guarda la serie actualizada en la base de datos.
     */
    public function saveSeries(Series $serie): bool
    {
        return $this->seriesRepository->save($serie)['status'];
    }

    public function validateNewCorrelative(int $documentTypeId, int $newCorrelative): bool
    {
        $serie = $this->seriesRepository->findSeriesByDocumentTypeId($documentTypeId);

        if ($serie) {
            $currentCorrelative = $serie->get_correlative();
            if ($newCorrelative > $currentCorrelative && $newCorrelative === $currentCorrelative + 1) {
                return true;
            }
        }

        return false;
    }

    /**
     * Actualiza el correlativo de la serie en la base de datos si es válido.
     */
    public function updateCorrelative(int $documentTypeId, int $newCorrelative): bool
    {

        if ($this->validateNewCorrelative($documentTypeId, $newCorrelative)) {
            $serie = $this->seriesRepository->findSeriesByDocumentTypeId($documentTypeId);
            if ($serie) {
                $serie->set_correlative($newCorrelative);
                return $this->saveSeries($serie);
            }
        }

        return false;
    }
    public function SaveSeriesCorrelativeTransactional(Series $series, $connection): void
    {
        if (!$this->validateNewCorrelative($series->get_document_typeId(), $series->get_correlative())) {
            throw new \Exception('Invalid correlative for the series');
        }
        $result = $this->seriesRepository->saveTransactional($series, $connection);
        if (!$result['status'])  throw new \Exception('Error saving series correlative');
    }
    public function GetNextSeriesBySerieCode(String $code): Series
    {
        $serie = $this->seriesRepository->findByCode($code);
        if (!$serie instanceof Series) throw new \Exception('Error finding next series');
        $serie->set_correlative($serie->get_correlative() + 1);
        return $serie;
    }
}
