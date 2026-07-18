<?php require_once __DIR__ . '/../layouts/header.php'; ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="h3 mb-0 text-gray-800">Detail <span class="text-primary fw-bold">Transaksi</span></h2>
    <a href="index.php" class="btn btn-outline-secondary">
        <i class="fas fa-arrow-left me-1"></i> Kembali
    </a>
</div>

<div class="row">
    <div class="col-lg-10">
        <div class="card shadow-sm border-0">
            <div class="card-body p-4">

                <!-- INFO HEADER -->
                <div class="row g-4 mb-4">
                    <div class="col-md-6 col-lg-3">
                        <div class="text-uppercase text-muted fw-bold small mb-1">Transaction Code</div>
                        <span class="badge bg-light text-dark border font-monospace fs-6 px-2 py-1">
                            <?= htmlspecialchars($transaction['code']) ?>
                        </span>
                    </div>
                    <div class="col-md-6 col-lg-3">
                        <div class="text-uppercase text-muted fw-bold small mb-1">Cashier</div>
                        <div class="fw-semibold text-dark">
                            <i class="fas fa-user-circle text-secondary me-1"></i>
                            <?= htmlspecialchars($transaction['cashier_name']) ?>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-3">
                        <div class="text-uppercase text-muted fw-bold small mb-1">Total Amount</div>
                        <div class="fs-4 fw-bold text-success">
                            Rp <?= number_format($transaction['total_amount'], 0, ',', '.') ?>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-3">
                        <div class="text-uppercase text-muted fw-bold small mb-1">Created At</div>
                        <div class="fw-semibold text-dark">
                            <i class="far fa-calendar-alt text-secondary me-1"></i>
                            <?= date('d M Y H:i', strtotime($transaction['created_at'])) ?>
                        </div>
                    </div>
                    <?php if ($transaction['notes']): ?>
                    <div class="col-12">
                        <div class="text-uppercase text-muted fw-bold small mb-1">Notes</div>
                        <div class="p-3 bg-light rounded text-dark">
                            <?= nl2br(htmlspecialchars($transaction['notes'])) ?>
                        </div>
                    </div>
                    <?php endif; ?>
                </div>

                <hr class="text-secondary opacity-25 mb-4">

                <!-- ITEMS -->
                <h5 class="text-uppercase text-secondary fw-bold fs-6 mb-3" style="letter-spacing: 0.05em;">
                    <i class="fas fa-box-open me-2"></i> Transaction Items
                </h5>
                <div class="table-responsive border rounded">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="ps-3">Product</th>
                                <th>Code</th>
                                <th>Category</th>
                                <th class="text-end">Unit Price</th>
                                <th class="text-center">Qty</th>
                                <th class="pe-3 text-end">Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($items as $item): ?>
                            <tr>
                                <td class="ps-3 fw-semibold text-dark"><?= htmlspecialchars($item['product_name']) ?></td>
                                <td><span class="badge bg-light text-dark border font-monospace"><?= htmlspecialchars($item['product_code']) ?></span></td>
                                <td>
                                    <span class="badge bg-secondary bg-opacity-10 text-secondary border border-secondary border-opacity-25 rounded-pill px-2">
                                        <?= htmlspecialchars($item['category_name']) ?>
                                    </span>
                                </td>
                                <td class="text-end text-muted">Rp <?= number_format($item['unit_price'], 0, ',', '.') ?></td>
                                <td class="text-center fw-medium">
                                    <span class="badge bg-light text-dark border px-2 py-1">
                                        <?= $item['quantity'] ?> <?= htmlspecialchars($item['unit']) ?>
                                    </span>
                                </td>
                                <td class="pe-3 fw-bold text-success text-end">Rp <?= number_format($item['subtotal'], 0, ',', '.') ?></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                        <tfoot class="table-light">
                            <tr>
                                <td colspan="5" class="text-end fw-bold text-dark py-3">GRAND TOTAL:</td>
                                <td class="pe-3 fw-bold text-success text-end fs-5 py-3">
                                    Rp <?= number_format($transaction['total_amount'], 0, ',', '.') ?>
                                </td>
                            </tr>
                        </tfoot>
                    </table>
                </div>

            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>