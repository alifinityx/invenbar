<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($title ?? 'InvenBar') ?> — InvenBar</title>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Custom CSS -->
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/style.css">
</head>
<body class="bg-light">

<div class="d-flex" id="wrapper">

    <!-- Sidebar -->
    <div class="bg-dark text-white" id="sidebar-wrapper">

        <div class="sidebar-heading text-center py-4 fs-4 fw-bold border-bottom border-secondary">
            <i class="fas fa-boxes-stacked text-primary"></i> InvenBar
        </div>

        <div class="list-group list-group-flush my-3">

            <!-- Dashboard -->
            <a href="<?= BASE_URL ?>/dashboard.php"
               class="list-group-item list-group-item-action bg-transparent text-white fw-bold">
                <i class="fas fa-gauge-high me-2"></i> Dashboard
            </a>

            <!-- ========================= -->
            <!-- KATALOG -->
            <!-- ========================= -->
            <div class="text-uppercase text-secondary fw-bold fs-7 px-3 mt-4 mb-2"
                 style="font-size:0.75rem; letter-spacing:0.1em;">
                Katalog
            </div>

            <a href="<?= BASE_URL ?>/categories/index.php"
               class="list-group-item list-group-item-action bg-transparent text-white">
                <i class="fas fa-tags me-2"></i> Categories
            </a>

            <a href="<?= BASE_URL ?>/products/index.php"
               class="list-group-item list-group-item-action bg-transparent text-white">
                <i class="fas fa-box me-2"></i> Products
            </a>

            <a href="<?= BASE_URL ?>/suppliers/index.php"
               class="list-group-item list-group-item-action bg-transparent text-white">
                <i class="fas fa-truck me-2"></i> Suppliers
            </a>

            <!-- ========================= -->
            <!-- PENJUALAN -->
            <!-- ========================= -->
            <div class="text-uppercase text-secondary fw-bold fs-7 px-3 mt-4 mb-2"
                 style="font-size:0.75rem; letter-spacing:0.1em;">
                Penjualan
            </div>

            <a href="<?= BASE_URL ?>/transactions/index.php"
               class="list-group-item list-group-item-action bg-transparent text-white">
                <i class="fas fa-receipt me-2"></i> Transactions
                
            </a>

            <!-- MENU BARU -->
            <a href="<?= BASE_URL ?>/stock_movements/index.php"
               class="list-group-item list-group-item-action bg-transparent text-white">
                <i class="fas fa-arrow-right-arrow-left me-2"></i> Stock Movements
            </a>

            <!-- ========================= -->
            <!-- LAPORAN -->
            <!-- ========================= -->
            <div class="text-uppercase text-secondary fw-bold fs-7 px-3 mt-4 mb-2"
                 style="font-size:0.75rem; letter-spacing:0.1em;">
                Laporan
            </div>

            <a href="<?= BASE_URL ?>/reports/stock.php"
               class="list-group-item list-group-item-action bg-transparent text-white">
                <i class="fas fa-chart-line me-2"></i> Laporan Stok
            </a>

            <!-- ========================= -->
            <!-- SISTEM -->
            <!-- ========================= -->
            <div class="text-uppercase text-secondary fw-bold fs-7 px-3 mt-4 mb-2"
                 style="font-size:0.75rem; letter-spacing:0.1em;">
                Sistem
            </div>

            <a href="<?= BASE_URL ?>/users/index.php"
               class="list-group-item list-group-item-action bg-transparent text-white">
                <i class="fas fa-users me-2"></i> Users
            </a>

            <!-- Logout -->
            <a href="<?= BASE_URL ?>/logout.php"
               class="list-group-item list-group-item-action bg-transparent text-danger mt-4 border-top border-secondary pt-3">
                <i class="fas fa-right-from-bracket me-2"></i> Logout
            </a>

        </div>

    </div>
    <!-- End Sidebar -->

    <!-- Page Content -->
    <div id="page-content-wrapper" class="w-100">

        <nav class="navbar navbar-expand-lg navbar-light bg-white border-bottom px-4 py-3">

            <div class="d-flex align-items-center justify-content-between w-100">

                <button class="btn btn-outline-secondary" id="menu-toggle">
                    <i class="fas fa-bars"></i>
                </button>

                <div class="d-flex align-items-center">

                    <div class="dropdown">

                        <a class="nav-link dropdown-toggle text-dark fw-medium"
                           href="#"
                           role="button"
                           data-bs-toggle="dropdown">

                            <i class="fas fa-circle-user fs-5 text-secondary me-1"></i>

                            <?= htmlspecialchars($_SESSION['user']['name'] ?? 'Admin') ?>

                            <span class="badge bg-primary ms-1">
                                <?= htmlspecialchars($_SESSION['role'] ?? '') ?>
                            </span>

                        </a>

                        <ul class="dropdown-menu dropdown-menu-end shadow border-0 mt-2">

                            <li>
                                <a class="dropdown-item"
                                   href="<?= BASE_URL ?>/users/change_password.php">
                                    <i class="fas fa-key me-2"></i>
                                    Ganti Password
                                </a>
                            </li>

                            <li><hr class="dropdown-divider"></li>

                            <li>
                                <a class="dropdown-item text-danger"
                                   href="<?= BASE_URL ?>/logout.php">
                                    <i class="fas fa-right-from-bracket me-2"></i>
                                    Logout
                                </a>
                            </li>

                        </ul>

                    </div>

                </div>

            </div>

        </nav>

        <div class="container-fluid px-4 py-4">

            <!-- Flash Success -->
            <?php if (!empty($_SESSION['success'])): ?>
                <div class="alert alert-success alert-dismissible fade show shadow-sm">
                    <i class="fas fa-circle-check me-2"></i>
                    <?= htmlspecialchars($_SESSION['success']) ?>
                    <button class="btn-close" data-bs-dismiss="alert"></button>
                </div>
                <?php unset($_SESSION['success']); ?>
            <?php endif; ?>

            <!-- Flash Error -->
            <?php if (!empty($_SESSION['error'])): ?>
                <div class="alert alert-danger alert-dismissible fade show shadow-sm">
                    <i class="fas fa-circle-exclamation me-2"></i>
                    <?= htmlspecialchars($_SESSION['error']) ?>
                    <button class="btn-close" data-bs-dismiss="alert"></button>
                </div>
                <?php unset($_SESSION['error']); ?>
            <?php endif; ?>