<?php require_once __DIR__ . '/../layouts/header.php'; ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="h3 mb-0 text-gray-800">Laporan <span class="text-primary fw-bold">Stok Barang</span></h2>
    <button class="btn btn-outline-secondary" onclick="window.print()">
        <i class="fas fa-print me-1"></i> Cetak Laporan
    </button>
</div>

<div class="card shadow-sm border-0 mb-4 bg-white">
    <div class="card-body p-4">
        <!-- Summary Cards -->
        <div class="row g-4 mb-4">
            <div class="col-md-6">
                <div class="border rounded p-3 bg-light d-flex align-items-center">
                    <div class="bg-primary bg-opacity-10 text-primary rounded p-3 me-3">
                        <i class="fas fa-box-open fa-2x"></i>
                    </div>
                    <div>
                        <div class="text-muted fw-semibold small text-uppercase">Total Item Produk</div>
                        <div class="fs-4 fw-bold text-dark"><?= count($products) ?></div>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="border rounded p-3 bg-light d-flex align-items-center">
                    <div class="bg-success bg-opacity-10 text-success rounded p-3 me-3">
                        <i class="fas fa-wallet fa-2x"></i>
                    </div>
                    <div>
                        <div class="text-muted fw-semibold small text-uppercase">Total Nilai Aset Stok</div>
                        <div class="fs-4 fw-bold text-success">Rp <?= number_format($totalStockValue, 0, ',', '.') ?></div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Stock Table -->
        <div class="table-responsive border rounded">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-4" style="width: 5%">#</th>
                        <th style="width: 15%">Kode Produk</th>
                        <th style="width: 30%">Nama Produk</th>
                        <th style="width: 15%">Kategori</th>
                        <th class="text-end" style="width: 15%">Harga Satuan</th>
                        <th class="text-center" style="width: 10%">Stok</th>
                        <th class="pe-4 text-end" style="width: 15%">Nilai Stok</th>
                    </tr>
                </thead>
                <tbody class="border-top-0">
                    <?php if (empty($products)): ?>
                    <tr>
                        <td colspan="7" class="text-center py-5 text-muted">
                            <i class="fas fa-box-open fs-1 text-light mb-3 d-block"></i>
                            Belum ada data produk
                        </td>
                    </tr>
                    <?php else: ?>
                    <?php foreach ($products as $i => $p):
                        $itemValue = $p['stock'] * $p['price'];
                    ?>
                    <tr>
                        <td class="ps-4 text-muted"><?= $i + 1 ?></td>
                        <td><span class="badge bg-light text-dark border font-monospace"><?= htmlspecialchars($p['code']) ?></span></td>
                        <td class="fw-semibold text-dark"><?= htmlspecialchars($p['name']) ?></td>
                        <td>
                            <span class="badge bg-secondary bg-opacity-10 text-secondary border border-secondary border-opacity-25 rounded-pill px-2">
                                <?= htmlspecialchars($p['category_name']) ?>
                            </span>
                        </td>
                        <td class="text-end text-muted">Rp <?= number_format($p['price'], 0, ',', '.') ?></td>
                        <td class="text-center">
                            <span class="badge <?=$p['stock'] > 0 ? 'bg-success' : 'bg-danger' ?> rounded-pill px-2">
                                <?= $p['stock'] ?> <?= htmlspecialchars($p['unit']) ?>
                            </span>
                        </td>
                        <td class="pe-4 fw-bold text-dark text-end">Rp <?= number_format($itemValue, 0, ',', '.') ?></td>
                    </tr>
                    <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
                <tfoot class="table-light">
                    <tr>
                        <td colspan="6" class="text-end fw-bold text-dark py-3">TOTAL NILAI KESELURUHAN STOK:</td>
                        <td class="pe-4 fw-bold text-success text-end fs-5 py-3">
                            Rp <?= number_format($totalStockValue, 0, ',', '.') ?>
                        </td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>