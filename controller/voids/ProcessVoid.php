<?php

use App\Voiding\RequestValidator;
use App\Voiding\VoidFactory;
use App\Voiding\SunatVoidService;
use Infrastructure\DataProvider\DataProvider;
use Infrastructure\Repository\CompanyRepository;
use Infrastructure\Repository\PaymentDetailRepository;
use Infrastructure\Repository\PaymentRepository;
use Infrastructure\Repository\ProductRepository;
use Infrastructure\Repository\ReceptionRepository;
use Infrastructure\Repository\ReservationRepository;
use Infrastructure\Repository\SaleDetailsRepository;
use Infrastructure\Repository\SaleRepository;
use Infrastructure\Repository\VoidedDocumentRepository;
use Infrastructure\Transaction\TransactionManager;
use Service\Cash\CashService;
use Service\Company\CompanyService;
use Service\Payment\PaymentDetailService;
use Service\Payment\PaymentService;
use Service\Product\ProductService;
use Service\Reception\ReceptionService;
use Service\Reservation\ReservationServiceShort;
use Service\Sale\SaleService;
use Service\Series\SeriesService;
use Service\VoidedDocument\VoidedDocumentService;
use UseCase\VoidReceipt\VoidReceiptUseCase;

header("Content-Type: application/json");
require_once __DIR__ . '/../../vendor/autoload.php';
$see = require_once __DIR__ . '/../../greenterconfig/config.php';
session_start();

if (!isset($_SESSION['username'])) {
    echo json_encode(['status' => false, "auth" => false, 'msg' => 'unauthorized']);
    exit;
}

try {
    $id_user= $_SESSION["iduser"];
    $request = RequestValidator::validate($_POST);
    $request->setUserId($id_user);
    // Inicializar servicios
    $saleService = new SaleService(new SaleRepository(), new SaleDetailsRepository());
    $companyService = new CompanyService(new CompanyRepository());
    $seriesService = new SeriesService();

    // Crear factory con todas las dependencias
    $noteFactory = new VoidFactory(
        $see,
        $seriesService,
        $saleService,
        $companyService
    );

    $suntaVoidService = new SunatVoidService(
        $saleService,
        $companyService,
        $noteFactory,
        $see
    );


    $transactionManager = new TransactionManager(new DataProvider());
    $paymentService = new PaymentService(new PaymentRepository());
    $creditNoteService= new VoidedDocumentService(new VoidedDocumentRepository());
    $paymentDetailService= new PaymentDetailService(new PaymentDetailRepository());
    $cashService=new CashService();
    $receptionService=new ReceptionService(new ReceptionRepository());
    $reservationService=new ReservationServiceShort(new ReservationRepository());

    $voidReceiptUseCase = new VoidReceiptUseCase(
        new ProductService(new ProductRepository()),
        $saleService,
        $paymentService,
        $transactionManager,
        $suntaVoidService,
        $creditNoteService,
        $paymentDetailService,
        $cashService,
        $receptionService,
        $reservationService
    );
    $saleid = $voidReceiptUseCase->execute($request);
    echo json_encode(['status' => true, 'auth' => true, 'msg' => $saleid]);
} catch (Exception $e) {
    echo json_encode(['status' => false, "auth" => false, 'msg' => $e->getMessage()]);
}
