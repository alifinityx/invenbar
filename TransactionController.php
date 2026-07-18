<?php
/**
 * controllers/TransactionController.php
 */

require_once __DIR__ . '/../models/TransactionModel.php';
require_once __DIR__ . '/../models/ProductModel.php';

class TransactionController
{
    private TransactionModel $model;
    private ProductModel     $productModel;

    public function __construct()
    {
        $this->model        = new TransactionModel();
        $this->productModel = new ProductModel();
    }

    public function index(): void
    {
        $startDate = trim($_GET['start_date'] ?? '');
        $endDate   = trim($_GET['end_date']   ?? '');

        $data['title'] = 'Riwayat Transaksi';
        if ($startDate !== '' && $endDate !== '') {
            $data['transactions'] = $this->model->getByDateRange($startDate, $endDate);
        } else {
            $data['transactions'] = $this->model->getAllWithUser();
        }
        $data['start_date'] = $startDate;
        $data['end_date']   = $endDate;
        $this->render('transactions/index', $data);
    }

    public function create(): void
    {
        $data['title']    = 'Buat Transaksi';
        $data['products'] = $this->productModel->getAllWithCategory();
        $this->render('transactions/form', $data);
    }

    public function store(): void
    {
        $productIds = $_POST['product_id'] ?? [];
        $quantities = $_POST['quantity']   ?? [];
        $unitPrices = $_POST['unit_price'] ?? [];
        $notes      = trim($_POST['notes'] ?? '');
        $userId     = (int) ($_SESSION['user_id'] ?? 1);

        if (empty($productIds)) {
            $_SESSION['error'] = 'Pilih minimal satu produk!';
            header('Location: create.php'); exit;
        }

        $items = [];
        foreach ($productIds as $i => $pid) {
            $items[] = [
                'product_id' => (int)   $pid,
                'quantity'   => (int)   ($quantities[$i] ?? 1),
                'unit_price' => (float) ($unitPrices[$i] ?? 0),
            ];
        }

        $newId = $this->model->createTransaction($userId, $items, $notes);

        if ($newId > 0) {
            $_SESSION['success'] = 'Transaksi berhasil dibuat!';
            header("Location: detail.php?id={$newId}");
        } else {
            $_SESSION['error'] = 'Gagal membuat transaksi!';
            header('Location: create.php');
        }
        exit;
    }

    public function detail(int $id): void
    {
        $transaction = $this->model->getByIdWithUser($id);
        if (!$transaction) {
            $_SESSION['error'] = 'Transaksi tidak ditemukan!';
            header('Location: index.php'); exit;
        }
        $data['title']       = 'Detail Transaksi';
        $data['transaction'] = $transaction;
        $data['items']       = $this->model->getItemsByTransactionId($id);
        $this->render('transactions/detail', $data);
    }

    public function destroy(int $id): void
    {
        $ok = $this->model->delete($id);
        $_SESSION[$ok ? 'success' : 'error'] = $ok ? 'Transaksi dihapus!' : 'Gagal menghapus transaksi!';
        header('Location: index.php'); exit;
    }

    private function render(string $view, array $data = []): void
    {
        extract($data);
        require_once __DIR__ . "/../views/{$view}.php";
    }
}