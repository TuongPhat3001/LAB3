<?php

require_once __DIR__ . '/../Models/Product.php';

class SearchController
{
    private $productModel;

    public function __construct($pdo)
    {
        $this->productModel = new Product($pdo);
    }

    public function search($keyword)
    {
        if (empty($keyword)) {
            return [];
        }

        return $this->productModel->search($keyword);
    }
}
