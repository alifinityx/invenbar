<?php require_once __DIR__ . '/../layouts/header.php'; ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="h3 mb-0 text-gray-800">
        <?= isset($user) ? 'Edit' : 'Tambah' ?> <span class="text-primary fw-bold">User</span>
    </h2>
    <a href="index.php" class="btn btn-outline-secondary">
        <i class="fas fa-arrow-left me-1"></i> Kembali
    </a>
</div>

<div class="row">
    <div class="col-md-8 col-lg-6">
        <div class="card shadow-sm border-0">
            <div class="card-body p-4">
                <form method="POST" action="<?= isset($user) ? 'edit.php?id=' .$user['id'] : 'create.php' ?>">

                    <div class="mb-3">
                        <label for="name" class="form-label fw-semibold text-secondary">Full Name</label>
                        <input type="text" id="name" name="name" class="form-control"
                               placeholder="Nama lengkap pengguna"
                               value="<?= htmlspecialchars($user['name'] ?? '') ?>" required>
                    </div>

                    <div class="mb-3">
                        <label for="email" class="form-label fw-semibold text-secondary">Email Address</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light text-muted"><i class="fas fa-envelope"></i></span>
                            <input type="email" id="email" name="email" class="form-control"
                                   placeholder="email@domain.com"
                                   value="<?= htmlspecialchars($user['email'] ?? '') ?>" required>
                        </div>
                    </div>

                    <?php if (!isset($user)): ?>
                    <div class="mb-3">
                        <label for="password" class="form-label fw-semibold text-secondary">Password</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light text-muted"><i class="fas fa-lock"></i></span>
                            <input type="password" id="password" name="password" class="form-control"
                                   placeholder="Minimal 6 karakter" required minlength="6">
                        </div>
                    </div>
                    <?php endif; ?>

                    <div class="mb-4">
                        <label for="role" class="form-label fw-semibold text-secondary">Role / Hak Akses</label>
                        <select id="role" name="role" class="form-select">
                            <option value="cashier" <?= ($user['role'] ?? '') === 'cashier' ? 'selected' : '' ?>>Cashier (Kasir)</option>
                            <option value="admin"   <?= ($user['role'] ?? '') === 'admin'   ? 'selected' : '' ?>>Admin (Administrator)</option>
                        </select>
                    </div>

                    <hr class="text-secondary opacity-25 mb-4">

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary px-4">
                            <i class="fas fa-floppy-disk me-1"></i>
                            <?= isset($user) ? 'Save Changes' : 'Add User' ?>
                        </button>
                        <a href="index.php" class="btn btn-light px-4">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>