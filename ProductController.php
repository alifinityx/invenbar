<?php
/**
 * controllers/ProductController.php
 */

require_once __DIR__ . '/../models/ProductModel.php';
require_once __DIR__ . '/../models/CategoryModel.php';
require_once __DIR__ . '/../models/SupplierModel.php';

class ProductController
{
    private ProductModel $model;
    private CategoryModel $categoryModel;
    private SupplierModel $supplierModel;

    public function __construct()
    {
        $this->model = new ProductModel();
        $this->categoryModel = new CategoryModel();
        $this->supplierModel = new SupplierModel();
    }

    // ── Tampilkan daftar produk ──
    public function index(): void
    {
        $keyword = trim($_GET['q'] ?? '');

        $data['products'] = $keyword
            ? $this->model->search($keyword)
            : $this->model->getAllWithCategory();

        $data['title'] = 'Manajemen Produk';
        $data['keyword'] = $keyword;

        $this->render('products/index', $data);
    }

    // ── Form tambah produk ──
    public function create(): void
    {
        $data['title'] = 'Tambah Produk';
        $data['product'] = null;
        $data['categories'] = $this->categoryModel->getAll();
        $data['suppliers'] = $this->supplierModel->getAll();

        $this->render('products/form', $data);
    }

    // ── Simpan produk baru ──
    public function store(): void
    {
        if ($this->model->findByCode(trim($_POST['code']))) {
            $_SESSION['error'] = 'Kode produk sudah digunakan!';
            header('Location: create.php');
            exit;
        }

        $ok = $this->model->create([
            'code'        => trim($_POST['code']),
            'name'        => trim($_POST['name']),
            'category_id' => (int) $_POST['category_id'],
            'supplier_id' => !empty($_POST['supplier_id']) ? (int) $_POST['supplier_id'] : null,
            'price'       => (float) $_POST['price'],
            'stock'       => (int) $_POST['stock'],
            'unit'        => trim($_POST['unit']),
        ]);

        $_SESSION[$ok ? 'success' : 'error'] = $ok
            ? 'Produk berhasil ditambahkan!'
            : 'Gagal menambahkan produk!';

        header('Location: index.php');
        exit;
    }

    // ── Form edit produk ──
    public function edit(int $id): void
    {
        $product = $this->model->getByIdWithCategory($id);

        if (!$product) {
            $_SESSION['error'] = 'Produk tidak ditemukan!';
            header('Location: index.php');
            exit;
        }

        $data['title'] = 'Edit Produk';
        $data['product'] = $product;
        $data['categories'] = $this->categoryModel->getAll();
        $data['suppliers'] = $this->supplierModel->getAll();

        $this->render('products/form', $data);
    }

    // ── Update produk ──
    public function update(int $id): void
    {
        $ok = $this->model->update($id, [
            'code'        => trim($_POST['code']),
            'name'        => trim($_POST['name']),
            'category_id' => (int) $_POST['category_id'],
            'supplier_id' => !empty($_POST['supplier_id']) ? (int) $_POST['supplier_id'] : null,
            'price'       => (float) $_POST['price'],
            'stock'       => (int) $_POST['stock'],
            'unit'        => trim($_POST['unit']),
        ]);

        $_SESSION[$ok ? 'success' : 'error'] = $ok
            ? 'Produk berhasil diperbarui!'
            : 'Gagal memperbarui produk!';

        header('Location: index.php');
        exit;
    }

    // ── Hapus produk ──
    public function destroy(int $id): void
    {
        $ok = $this->model->delete($id);

        $_SESSION[$ok ? 'success' : 'error'] = $ok
            ? 'Produk berhasil dihapus!'
            : 'Gagal menghapus produk!';

        header('Location: index.php');
        exit;
    }

    private function render(string $view, array $data = []): void
    {
        extract($data);
        require_once __DIR__ . "/../views/{$view}.php";
    }
}