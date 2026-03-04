<?php
class Product
{
    private $productname;
    private $category;
    private $quantity;
    private $price;


    public function __construct($productname, $category, $quantity, $price)
    {
        $this->productname = $productname;
        $this->category = $category;
        $this->quantity = $quantity;
        $this->price = $price;

    }



    public function getProductName()
    {
        return $this->productname;
    }
    public function getCategory()
    {
        return $this->category;
    }
    public function getQuantity()
    {
        return $this->quantity;

    }
    public function getPrice()
    {
        return $this->price;

    }

    public function addProduct()
    {
        return $this->price;

    }



}
?>