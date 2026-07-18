<?php

session_start();

require_once __DIR__ . '/../models/StockMovementModel.php';
require_once __DIR__ . '/../models/ProductModel.php';

class StockController
{
    private StockMovementModel $movementModel;
    private ProductModel $productModel;

    public function __construct()
    {
        $this->movementModel = new StockMovementModel();
        $this->productModel  = new ProductModel();
    }

    /**
     * Daftar seluruh pergerakan stok
     */
    public function index(): void
    {
        $movements = $this->movementModel->getAll();

        require_once __DIR__ . '/../stock_movements/index.php';
    }

    /**
     * Form Restock
     */
    public function restock(): void
    {
        $products = $this->productModel->getAll();

        require_once __DIR__ . '/../stock_movements/restock.php';
    }

    /**
     * Simpan Restock
     */
    public function storeRestock(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header("Location: restock.php");
            exit;
        }

        $productId = (int)($_POST['product_id'] ?? 0);
        $qty       = (int)($_POST['quantity'] ?? 0);
        $reference = trim($_POST['reference'] ?? 'RESTOCK');

        if ($productId <= 0 || $qty <= 0) {
            $_SESSION['error'] = "Data tidak valid.";
            header("Location: restock.php");
            exit;
        }

        // Ambil user login
        $userId = $_SESSION['user']['id'] ?? 1;

        $success = $this->movementModel->restock(
            $productId,
            $qty,
            $reference,
            $userId
        );

        if ($success) {
            $_SESSION['success'] = "Restock berhasil.";
        } else {
            $_SESSION['error'] = "Restock gagal.";
        }

        header("Location: index.php");
        exit;
    }

    /**
     * History per produk
     */
    public function history(int $productId): void
    {
        $product = $this->productModel->getById($productId);

        if (!$product) {
            $_SESSION['error'] = "Produk tidak ditemukan.";
            header("Location: index.php");
            exit;
        }

        $movements = $this->movementModel->getByProduct($productId);

        require_once __DIR__ . '/../stock_movements/history.php';
    }
}