<?php
session_start();

if (empty($_SESSION['user'])) {
    header("Location: ../login.php");
    exit;
}

define('BASE_URL', '..');

require_once __DIR__ . '/../models/ProductModel.php';

$productModel = new ProductModel();
$products = $productModel->getAllWithCategory();

$title = "Restock Barang";

require_once __DIR__ . '/../views/layouts/header.php';
?>

<div class="container-fluid">

<div class="row">

<div class="col-lg-7">

<div class="card shadow-sm border-0">

<div class="card-header bg-success text-white">

<h5 class="mb-0">
<i class="fas fa-boxes"></i>
Restock Barang
</h5>

</div>

<div class="card-body">

<form action="store.php" method="POST">

<div class="mb-3">

<label class="form-label">
Produk
</label>

<select
class="form-select"
name="product_id"
required>

<option value="">
-- Pilih Produk --
</option>

<?php foreach($products as $p): ?>

<option value="<?= $p['id'] ?>">

<?= htmlspecialchars($p['code']) ?>

-

<?= htmlspecialchars($p['name']) ?>

(Stock :
<?= $p['stock'] ?>)

</option>

<?php endforeach; ?>

</select>

</div>

<div class="mb-3">

<label class="form-label">
Jumlah Restock
</label>

<input
type="number"
class="form-control"
name="quantity"
min="1"
required>

</div>

<div class="mb-3">

<label class="form-label">
Supplier / Referensi
</label>

<input
type="text"
class="form-control"
name="reference"
placeholder="Misal : RESTOCK-001">

</div>

<button
class="btn btn-success">

<i class="fas fa-save"></i>

Simpan Restock

</button>

<a
href="index.php"
class="btn btn-secondary">

Kembali

</a>

</form>

</div>

</div>

</div>

</div>

</div>

<?php require_once __DIR__ . '/../views/layouts/footer.php'; ?>