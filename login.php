<?php
session_start();
// Jika sudah login, langsung ke dashboard
if (!empty($_SESSION['user'])) {
    header('Location: dashboard.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login — InvenBar</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="d-flex align-items-center py-4 bg-light" style="min-height: 100vh;">

<main class="w-100 m-auto" style="max-width: 400px;">
    <div class="card shadow-sm border-0 rounded-3">
        <div class="card-body p-4">
            <h1 class="h4 text-center mb-4 fw-bold">InvenBar — Login</h1>

            <?php if (!empty($_SESSION['error'])): ?>
                <div class="alert alert-danger">
                    <?= htmlspecialchars($_SESSION['error']) ?>
                </div>
                <?php unset($_SESSION['error']); ?>
            <?php endif; ?>

            <!-- Form POST ke controllers/login_action.php -->
            <form action="controllers/login_action.php" method="POST">
                <div class="mb-3">
                    <label for="email" class="form-label">Email</label>
                    <input type="email" class="form-control" id="email" name="email" required>
                </div>
                <div class="mb-4">
                    <label for="password" class="form-label">Password</label>
                    <input type="password" class="form-control" id="password" name="password" required>
                </div>
                <button class="w-100 btn btn-primary" type="submit">Sign In</button>
            </form>

            <div class="text-center mt-3 text-muted small">
                Demo: <code>admin@invenbar.com</code> / <code>password123</code>
            </div>
        </div>
    </div>
</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>