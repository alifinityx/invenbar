<?php
/**
 * controllers/ReportController.php
 * Menangani laporan stok barang.
 */

require_once __DIR__ . '/../models/ProductModel.php';

class ReportController
{
    private ProductModel $productModel;

    public function __construct()
    {
        $this->productModel = new ProductModel();
    }

    public function stock(): void
    {
        $data['title']           = 'Laporan Stok';
        $data['products']        = $this->productModel->getAllWithCategory();
        $data['totalStockValue'] = $this->productModel->totalStockValue();
        $this->render('reports/stock', $data);
    }

    private function render(string $view, array $data = []): void
    {
        extract($data);
        require_once __DIR__ . "/../views/{$view}.php";
    }
}