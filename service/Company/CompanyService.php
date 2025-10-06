<?php

namespace Service\Company;

use Domain\Entity\Company;
use Exception;
use Infrastructure\Repository\CompanyRepository;

class CompanyService
{
    private CompanyRepository $companyRepository;

    public function __construct(CompanyRepository $companyRepository)
    {
        $this->companyRepository = $companyRepository;
    }

    /**
     * Obtiene una empresa por ID o lanza una excepción si no existe.
     */
    public function getCompanyById(int $id): Company
    {
        $company = $this->companyRepository->findById($id);

        if (!$company) {
            throw new Exception("Empresa no encontrada.");
        }
        return $company;
    }

    public function getCompanyByRuc(string $ruc): Company
    {
        $company = $this->companyRepository->findCompanyByRuc($ruc);

        if (!$company) {
            throw new Exception("Empresa no encontrada con el RUC: $ruc");
        }

        return $company;
    }

    public function saveCompany(Company $company): array
    {
        try {
            $result = $this->companyRepository->save($company);

            if (!$result['status']) {
                throw new Exception("Error al guardar empresa");
            }

            return [
                'status' => true,
                'msg' => 'Empresa guardada exitosamente.',
                'data' => $result['data']
            ];
        } catch (Exception $e) {
            return [
                'status' => false,
                'msg' => 'Error al guardar la empresa: ' . $e->getMessage(),
                'data' => null
            ];
        }
    }
}
