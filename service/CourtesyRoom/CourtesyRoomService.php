<?php
use Infrastructure\Repository\CourtesyRoomRepository;
use Domain\Entity\CourtesyRoom;
use Domain\Entity\ApiResponse;
class CourtesyRoomService {
    private $repository;

    public function __construct(CourtesyRoomRepository $repository) {
        $this->repository = $repository;
    }
    public function save(CourtesyRoom $courtesyRoom): array {
      return $this->repository->saveCourtes($courtesyRoom);
    }
    public function listProductsWithCourtesy(int $clientId, int $roomId){
        return $this->repository->listProductsWithCourtesy($clientId,$roomId);
    }
     public function getProductsByCategory(int $categoryId){
        return $this->repository->getProductsByCategory($categoryId);
    }
     public function getProductsStatusByCategoryAndClientRoom(int $clientId, int $roomId ,int $categoryId,int $receptionId){
        return $this->repository->getProductsStatusByCategoryAndClientRoom($clientId,$roomId,$categoryId,$receptionId);
    }

    public function processCourtesyProducts(int $clientId,int $receptionId, int $roomId, array $products): array{
    $results = [ 'inserted' => 0, 'updated' => 0, 'deleted' => 0, ];
    try{
    foreach ($products as $prod) {
        $courtesyId = !empty($prod['id']) ? (int)$prod['id'] : null;
        $status = (int)$prod['status'];
        $quantity = (int)$prod['quantity'];
        $productId = (int)$prod['product_id'];

        if ($status === 1) {
            if (empty($courtesyId)) {
                if ($this->insertCourtesyProduct($clientId,$receptionId, $roomId, $productId, $quantity)) {
                    $results['inserted']++;
                }
            } else {
                if ($this->updateCourtesyProduct($courtesyId,$receptionId, $clientId, $roomId, $productId, $quantity)) {
                    $results['updated']++;
                }
            }
        } else {
            if (!empty($courtesyId)) {
                if ($this->deleteCourtesyProduct($courtesyId, $productId)) {
                    $results['deleted']++;
                }
            }
        }
    }
     return ApiResponse::successResult(1,$results);
    } catch (Exception $e) {
        throw new Exception("Error fetching products status: " . $e->getMessage());
    }
}

private function insertCourtesyProduct(int $clientId,int $receptionId, int $roomId, int $productId, int $quantity): bool{
    $courtesyRoom = new CourtesyRoom();
    $courtesyRoom->client_id = $clientId;
    $courtesyRoom->room_id = $roomId;
    $courtesyRoom->product_id = $productId;
    $courtesyRoom->reception_id = $receptionId;
    $courtesyRoom->quantity = $quantity;
    $courtesyRoom->delivery_date = date('Y-m-d H:i:s');
    $insertResult = $this->save($courtesyRoom);
    if ($insertResult) {
        $this->repository->decreaseProductStock($productId, $quantity);
        return true;
    }
    return false;
}
private function updateCourtesyProduct(int $courtesyId,int $receptionId, int $clientId, int $roomId, int $productId, int $newQuantity): bool
{
    $currentCourtesy = $this->repository->getCourtesyRoomById($courtesyId);
    if (!$currentCourtesy) {
        throw new Exception("CourtesyRoom con id $courtesyId no encontrado");
    }
    $oldQuantity = (int)$currentCourtesy['quantity'];

    $courtesyRoom = new CourtesyRoom();
    $courtesyRoom->id = $courtesyId;
    $courtesyRoom->client_id = $clientId;
    $courtesyRoom->room_id = $roomId;
    $courtesyRoom->product_id = $productId;
     $courtesyRoom->reception_id = $receptionId;
    $courtesyRoom->quantity = $newQuantity;
    $courtesyRoom->delivery_date = date('Y-m-d H:i:s');
    $updateResult = $this->save($courtesyRoom);
    if ($updateResult) {
        $diff = $newQuantity - $oldQuantity;
        if ($diff > 0) {
            $this->repository->decreaseProductStock($productId, $diff);
        } elseif ($diff < 0) {
            $this->repository->increaseProductStock($productId, abs($diff));
        }
        return true;
    }
    return false;
}
private function deleteCourtesyProduct(int $courtesyId, int $productId): bool
{
    $currentCourtesy = $this->repository->getCourtesyRoomById($courtesyId);
    if (!$currentCourtesy) {
        throw new Exception("CourtesyRoom con id $courtesyId no encontrado");
    }
    $oldQuantity = (int)$currentCourtesy['quantity'];

    $deleteResult = $this->repository->delete_($courtesyId);
    if ($deleteResult) {
        $this->repository->increaseProductStock($productId, $oldQuantity);
        return true;
    }
    return false;
}





}
