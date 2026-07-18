<?php
/**
 * dashboard.php
 * Halaman utama setelah login.
 */
session_start();
if (empty($_SESSION['user'])) {
    header('Location: login.php');
    exit;
}

define('BASE_URL', '');

// Muat semua model yang dibutuhkan
require_once __DIR__ . '/models/UserModel.php';
require_once __DIR__ . '/models/CategoryModel.php';
require_once __DIR__ . '/models/ProductModel.php';
require_once __DIR__ . '/models/TransactionModel.php';
require_once __DIR__ . '/models/SupplierModel.php';

// Buat instance model
$userModel        = new UserModel();
$categoryModel    = new CategoryModel();
$productModel     = new ProductModel();
$transactionModel = new TransactionModel();
$supplierModel    = new SupplierModel();

// Ambil data statistik
$totalUsers        = $userModel->count();
$totalCategories   = $categoryModel->count();
$totalProducts     = $productModel->count();
$totalSuppliers    = $supplierModel->count();
$totalTransactions = $transactionModel->count();
$totalToday        = $transactionModel->totalAmountToday();
$stockValue        = $productModel->totalStockValue();

$title = 'Dashboard';
require_once __DIR__ . '/views/layouts/header.php';
?>

<!-- Stat Cards -->
<div class="d-flex justify-content-between align-items-end mb-4">
    <div>
        <h2 class="h3 mb-1 text-gray-800">
            Dashboard <span class="text-primary fw-bold">Overview</span>
        </h2>
        <span class="text-muted small">
            <i class="far fa-calendar-alt me-1"></i>
            <?= date('l, d F Y') ?>
        </span>
    </div>
</div>

<div class="row g-4 mb-4">

    <!-- Categories -->
    <div class="col-xl-2 col-md-6">
        <div class="card border-0 shadow-sm h-100 py-2"
             style="border-left:4px solid #6f42c1 !important;">
            <div class="card-body">
                <div class="row align-items-center">
                    <div class="col">
                        <div class="text-xs fw-bold text-uppercase mb-1"
                             style="color:#6f42c1;">
                            Categories
                        </div>
                        <div class="h5 mb-0 fw-bold text-gray-800">
                            <?= $totalCategories ?>
                        </div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-tags fa-2x text-muted opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Products -->
    <div class="col-xl-2 col-md-6">
        <div class="card border-0 shadow-sm h-100 py-2"
             style="border-left:4px solid #198754 !important;">
            <div class="card-body">
                <div class="row align-items-center">
                    <div class="col">
                        <div class="text-xs fw-bold text-success text-uppercase mb-1">
                            Products
                        </div>
                        <div class="h5 mb-0 fw-bold text-gray-800">
                            <?= $totalProducts ?>
                        </div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-box fa-2x text-muted opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Suppliers -->
    <div class="col-xl-2 col-md-6">
        <div class="card border-0 shadow-sm h-100 py-2"
             style="border-left:4px solid #20c997 !important;">
            <div class="card-body">
                <div class="row align-items-center">
                    <div class="col">
                        <div class="text-xs fw-bold text-uppercase mb-1"
                             style="color:#20c997;">
                            Suppliers
                        </div>
                        <div class="h5 mb-0 fw-bold text-gray-800">
                            <?= $totalSuppliers ?>
                        </div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-truck fa-2x text-muted opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Transactions -->
    <div class="col-xl-3 col-md-6">
        <div class="card border-0 shadow-sm h-100 py-2"
             style="border-left:4px solid #0d6efd !important;">
            <div class="card-body">
                <div class="row align-items-center">
                    <div class="col">
                        <div class="text-xs fw-bold text-primary text-uppercase mb-1">
                            Transactions
                        </div>
                        <div class="h5 mb-0 fw-bold text-gray-800">
                            <?= $totalTransactions ?>
                        </div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-receipt fa-2x text-muted opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Revenue Today -->
    <div class="col-xl-3 col-md-6">
        <div class="card border-0 shadow-sm h-100 py-2"
             style="border-left:4px solid #fd7e14 !important;">
            <div class="card-body">
                <div class="row align-items-center">
                    <div class="col">
                        <div class="text-xs fw-bold text-uppercase mb-1"
                             style="color:#fd7e14;">
                            Revenue Today
                        </div>
                        <div class="h6 mb-0 fw-bold text-gray-800">
                            Rp <?= number_format($totalToday, 0, ',', '.') ?>
                        </div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-coins fa-2x text-muted opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>

<!-- Stock Value & Users -->
<div class="row g-4 mb-4">

    <div class="col-md-6">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body d-flex align-items-center">
                <div class="bg-success bg-opacity-10 rounded p-3 me-3 text-success">
                    <i class="fas fa-warehouse fa-2x"></i>
                </div>
                <div>
                    <div class="text-muted fw-semibold small text-uppercase mb-1">
                        Total Stock Value
                    </div>
                    <div class="fs-4 fw-bold text-success">
                        Rp <?= number_format($stockValue, 0, ',', '.') ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body d-flex align-items-center">
                <div class="bg-primary bg-opacity-10 rounded p-3 me-3 text-primary">
                    <i class="fas fa-users fa-2x"></i>
                </div>
                <div>
                    <div class="text-muted fw-semibold small text-uppercase mb-1">
                        Total Users
                    </div>
                    <div class="fs-4 fw-bold text-dark">
                        <?= $totalUsers ?>
                        <span class="fs-6 fw-normal text-muted">Akun</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>

<!-- 5 Latest Transactions -->
<div class="card border-0 shadow-sm mb-4">
    <div class="card-header bg-white border-bottom-0 pt-4 pb-0 d-flex justify-content-between align-items-center">
        <h6 class="m-0 font-weight-bold text-primary">
            5 Latest Transactions
        </h6>

        <a href="transactions/index.php"
           class="btn btn-sm btn-outline-primary">
            Lihat Semua
        </a>
    </div>

    <div class="card-body p-0 mt-3">

        <div class="table-responsive">

            <table class="table table-hover align-middle mb-0">

                <thead class="table-light">
                    <tr>
                        <th class="ps-4">Code</th>
                        <th>Cashier</th>
                        <th>Total Amount</th>
                        <th class="pe-4">Date</th>
                    </tr>
                </thead>

                <tbody>

                <?php
                $recent = $transactionModel->getAllWithUser();
                $recent = array_slice($recent, 0, 5);

                foreach ($recent as $row):
                ?>

                    <tr>
                        <td class="ps-4">
                            <span class="badge bg-light text-dark border font-monospace">
                                <?= htmlspecialchars($row['code']) ?>
                            </span>
                        </td>

                        <td><?= htmlspecialchars($row['cashier_name']) ?></td>

                        <td class="fw-bold text-success">
                            Rp <?= number_format($row['total_amount'], 0, ',', '.') ?>
                        </td>

                        <td class="text-muted small pe-4">
                            <?= date('d M Y H:i', strtotime($row['created_at'])) ?>
                        </td>
                    </tr>

                <?php endforeach; ?>

                <?php if (empty($recent)): ?>

                    <tr>
                        <td colspan="4" class="text-center text-muted py-4">
                            Belum ada transaksi
                        </td>
                    </tr>

                <?php endif; ?>

                </tbody>

            </table>

        </div>

    </div>

</div>

<?php require_once __DIR__ . '/views/layouts/footer.php'; ?>