<?php require_once __DIR__ . '/../layouts/header.php'; ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="h3 mb-0 text-gray-800">Manajemen <span class="text-primary fw-bold">User</span></h2>
    <a href="create.php" class="btn btn-primary">
        <i class="fas fa-user-plus me-1"></i> Tambah User
    </a>
</div>

<div class="card shadow-sm border-0">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-4">#</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>Created At</th>
                        <th class="pe-4 text-end">Action</th>
                    </tr>
                </thead>
                <tbody class="border-top-0">
                    <?php if (empty($users)): ?>
                    <tr>
                        <td colspan="6" class="text-center py-5 text-muted">
                            <i class="fas fa-users fs-1 text-light mb-3 d-block"></i>
                            Belum ada data user
                        </td>
                    </tr>
                    <?php else: ?>
                    <?php foreach ($users as $i => $u): ?>
                    <tr>
                        <td class="ps-4 text-muted"><?= $i + 1 ?></td>
                        <td class="fw-semibold text-dark">
                            <div class="d-flex align-items-center">
                                <i class="fas fa-circle-user text-secondary fs-4 me-2"></i>
                                <?= htmlspecialchars($u['name']) ?>
                            </div>
                        </td>
                        <td class="text-muted"><?= htmlspecialchars($u['email']) ?></td>
                        <td>
                            <span class="badge rounded-pill <?=$u['role'] === 'admin' ? 'bg-danger' : 'bg-primary' ?> px-3 py-2">
                                <?= strtoupper(htmlspecialchars($u['role'])) ?>
                            </span>
                        </td>
                        <td class="text-muted small"><?= date('d M Y', strtotime($u['created_at'])) ?></td>
                        <td class="pe-4 text-end">
                            <a href="edit.php?id=<?=$u['id'] ?>" class="btn btn-outline-warning btn-sm" title="Edit">
                                <i class="fas fa-pen"></i>
                            </a>
                            <?php if ($u['id'] != $_SESSION['user_id']): // Cegah hapus diri sendiri?>
                            <a href="delete.php?id=<?=$u['id'] ?>"
                               class="btn btn-outline-danger btn-sm"
                               data-confirm="Yakin hapus user '<?= htmlspecialchars($u['name']) ?>'?" title="Hapus">
                                <i class="fas fa-trash"></i>
                            </a>
                            <?php else: ?>
                            <button class="btn btn-outline-secondary btn-sm disabled" title="Tidak bisa hapus akun sendiri"><i class="fas fa-trash"></i></button>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>