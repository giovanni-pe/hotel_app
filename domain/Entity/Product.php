<?php 

namespace Domain\Entity;

class Product extends BaseEntity
{
    private $product_type_id;
    private $name;
    private $code;
    private $barcode;
    private $price;
    private $description;
    private $stock;
    private $is_salable;
    private $is_disposable;
    private $id_concept;
    private $photo;
    private $user_creation;
    private $user_update;
    private $class_id;
    private $category_id;
    private $unidad;
    private $warehouse_id;
    private $type_affecction_id;

    /**
     * @return mixed
     */
    public function get_product_type_id()
    {
        return $this->product_type_id;
    }

    /**
     * @param mixed $product_type_id
     * @return $this
     */
    public function set_product_type_id($product_type_id)
    {
        $this->product_type_id = $product_type_id;
        return $this;
    }

    /**
     * @return mixed
     */
    public function get_name()
    {
        return $this->name;
    }

    /**
     * @param mixed $name
     * @return $this
     */
    public function set_name($name)
    {
        $this->name = $name;
        return $this;
    }

    /**
     * @return mixed
     */
    public function get_code()
    {
        return $this->code;
    }

    /**
     * @param mixed $code
     * @return $this
     */
    public function set_code($code)
    {
        $this->code = $code;
        return $this;
    }

    /**
     * @return mixed
     */
    public function get_barcode()
    {
        return $this->barcode;
    }

    /**
     * @param mixed $barcode
     * @return $this
     */
    public function set_barcode($barcode)
    {
        $this->barcode = $barcode;
        return $this;
    }

    /**
     * @return mixed
     */
    public function get_price()
    {
        return $this->price;
    }

    /**
     * @param mixed $price
     * @return $this
     */
    public function set_price($price)
    {
        $this->price = $price;
        return $this;
    }

    /**
     * @return mixed
     */
    public function get_description()
    {
        return $this->description;
    }

    /**
     * @param mixed $description
     * @return $this
     */
    public function set_description($description)
    {
        $this->description = $description;
        return $this;
    }

    /**
     * @return mixed
     */
    public function get_stock()
    {
        return $this->stock;
    }

    /**
     * @param mixed $stock
     * @return $this
     */
    public function set_stock($stock)
    {
        $this->stock = $stock;
        return $this;
    }

    /**
     * @return mixed
     */
    public function get_is_salable()
    {
        return $this->is_salable;
    }

    /**
     * @param mixed $is_salable
     * @return $this
     */
    public function set_is_salable($is_salable)
    {
        $this->is_salable = $is_salable;
        return $this;
    }

    /**
     * @return mixed
     */
    public function get_is_disposable()
    {
        return $this->is_disposable;
    }

    /**
     * @param mixed $is_disposable
     * @return $this
     */
    public function set_is_disposable($is_disposable)
    {
        $this->is_disposable = $is_disposable;
        return $this;
    }

    /**
     * @return mixed
     */
    public function get_id_concept()
    {
        return $this->id_concept;
    }

    /**
     * @param mixed $id_concept
     * @return $this
     */
    public function set_id_concept($id_concept)
    {
        $this->id_concept = $id_concept;
        return $this;
    }

    /**
     * @return mixed
     */
    public function get_photo()
    {
        return $this->photo;
    }

    /**
     * @param mixed $photo
     * @return $this
     */
    public function set_photo($photo)
    {
        $this->photo = $photo;
        return $this;
    }

    /**
     * @return mixed
     */
    public function get_user_creation()
    {
        return $this->user_creation;
    }

    /**
     * @param mixed $user_creation
     * @return $this
     */
    public function set_user_creation($user_creation)
    {
        $this->user_creation = $user_creation;
        return $this;
    }

    /**
     * @return mixed
     */
    public function get_user_update()
    {
        return $this->user_update;
    }

    /**
     * @param mixed $user_update
     * @return $this
     */
    public function set_user_update($user_update)
    {
        $this->user_update = $user_update;
        return $this;
    }

    /**
     * @return mixed
     */
    public function get_class_id()
    {
        return $this->class_id;
    }

    /**
     * @param mixed $class_id
     * @return $this
     */
    public function set_class_id($class_id)
    {
        $this->class_id = $class_id;
        return $this;
    }

    /**
     * @return mixed
     */
    public function get_category_id()
    {
        return $this->category_id;
    }

    /**
     * @param mixed $category_id
     * @return $this
     */
    public function set_category_id($category_id)
    {
        $this->category_id = $category_id;
        return $this;
    }

    /**
     * @return mixed
     */
    public function get_unidad()
    {
        return $this->unidad;
    }

    /**
     * @param mixed $unidad
     * @return $this
     */
    public function set_unidad($unidad)
    {
        $this->unidad = $unidad;
        return $this;
    }

    /**
     * @return mixed
     */
    public function get_warehouse_id()
    {
        return $this->warehouse_id;
    }

    /**
     * @param mixed $warehouse_id
     * @return $this
     */
    public function set_warehouse_id($warehouse_id)
    {
        $this->warehouse_id = $warehouse_id;
        return $this;
    }

    /**
     * @return mixed
     */
    public function get_type_affecction_id()
    {
        return $this->type_affecction_id;
    }

    /**
     * @param mixed $type_affecction_id
     * @return $this
     */
    public function set_type_affecction_id($type_affecction_id)
    {
        $this->type_affecction_id = $type_affecction_id;
        return $this;
    }
}

?>
