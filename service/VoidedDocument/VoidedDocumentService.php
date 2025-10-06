<?php

namespace Service\VoidedDocument;

use Domain\Entity\VoidedDocument;
use Infrastructure\Repository\VoidedDocumentRepository;

class VoidedDocumentService
{
    private VoidedDocumentRepository $VoidedDocumentRepository;

    public function __construct(VoidedDocumentRepository $VoidedDocumentRepository)
    {
        $this->VoidedDocumentRepository = $VoidedDocumentRepository;
    }
    public function saveVoidedDocumentTransactionl($VoidedDocument, $connection): int
    {
        return ($r = $this->VoidedDocumentRepository->saveTransactional($VoidedDocument, $connection))['status']
            ? $r['data']
            : throw new \Exception('Error saving credit note' . $r['msg'] );
    }
    public function getVoidedDocumentById(int $id):VoidedDocument 
    {
        $VoidedDocument = $this->VoidedDocumentRepository->findById($id);
        if (!$VoidedDocument instanceof VoidedDocument) throw new \Exception('Credit note not found');
        return $VoidedDocument;
    }
}
