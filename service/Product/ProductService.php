<?php

namespace Service\Product;
use Infrastructure\Repository\ProductRepository;
use Domain\Entity\Product;

/**
 * Servicio que encapsula la lógica relacionada con productos,
 */
class ProductService
{
    private Product $product;
    private ProductRepository $productRepository;

    /**
     * Inyectamos el model_product para su uso interno
     */
    public function __construct()
    {
        $this->product= new Product();
        $this->productRepository=new ProductRepository();

    }

    /**
     * Actualiza el stock del producto con un delta (positivo o negativo).
     *
     * @param int $productId  ID del producto a actualizar
     * @param int $quantityDelta Delta de cantidad (p.ej. -5 para disminuir stock en 5)
     * @return array ['status'=>bool, 'msg'=>string] tal como devuelve el model original
     */
    public function updateProductStock(Product $product, $delta, $conection): array
    {
        
        $product->set_stock($product->get_stock()+$delta);
        $response=$this->productRepository->saveTransactional($product,$conection);
        return $response;
    }
    public function findProductById($product_id){
        return $this->productRepository->findById($product_id);
    }
}
