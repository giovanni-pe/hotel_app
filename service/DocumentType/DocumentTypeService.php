<?php

use Infrastructure\Repository\DocumentTypeRepository;

class DocumentTypeService
{
    private DocumentTypeRepository $documentTypeRepository;

    public function __construct(DocumentTypeRepository $documentTypeRepository)
    {
        $this->documentTypeRepository = $documentTypeRepository;
    }

    public function getDocumentTypeByCode($code): DocumentType
    {
        $documentTypeResult = $this->documentTypeRepository->findDocumentTypeByCode($code);
        if (!$documentTypeResult instanceof DocumentType)throw new Exception('Invalid DocumentType returned or not found.');
        return $documentTypeResult;
    }
}
