<?php

error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();

if(empty($_SESSION['user'])){
    header("Location: ../login.php");
    exit;
}


define('BASE_URL', '..');


require_once __DIR__ . '/../models/ProductModel.php';
require_once __DIR__ . '/../models/StockMovementModel.php';



$productId = (int)($_GET['product_id'] ?? 0);



$productModel = new ProductModel();
$movementModel = new StockMovementModel();



$product = $productModel->getById($productId);


if(!$product){

    die("Produk tidak ditemukan");

}



$movements = $movementModel->getByProduct($productId);



$title = "History Stock Movement";


// AKTIFKAN HEADER
require_once __DIR__ . '/../views/layouts/header.php';

?>

<div class="container mt-4">


<div class="d-flex justify-content-between align-items-center mb-4">

<div>

<h2 class="h3 mb-1">
History <span class="text-primary">Stock Movement</span>
</h2>

<p class="text-muted">
Riwayat stok <?= htmlspecialchars($product['name']) ?>
</p>

</div>


<a href="index.php" class="btn btn-secondary">
<i class="fas fa-arrow-left"></i>
Kembali
</a>


</div>




<div class="card shadow-sm mb-4">

<div class="card-body">


<h5>
<?= htmlspecialchars($product['name']) ?>
</h5>


<table class="table table-borderless">


<tr>
<th>Kode</th>
<td><?= htmlspecialchars($product['code']) ?></td>
</tr>


<tr>
<th>Unit</th>
<td><?= htmlspecialchars($product['unit']) ?></td>
</tr>


<tr>
<th>Stok</th>
<td><?= $product['stock'] ?></td>
</tr>


</table>


</div>

</div>




<div class="card shadow-sm">


<div class="card-header">

<strong>
Riwayat Pergerakan
</strong>

</div>



<div class="card-body p-0">


<table class="table table-hover mb-0">


<thead class="table-light">

<tr>

<th>No</th>
<th>Tanggal</th>
<th>Tipe</th>
<th>Jumlah</th>
<th>Reference</th>
<th>User</th>

</tr>

</thead>



<tbody>


<?php $no=1; ?>


<?php foreach($movements as $row): ?>


<tr>

<td>
<?= $no++ ?>
</td>


<td>
<?= date('d M Y H:i', strtotime($row['created_at'])) ?>
</td>


<td>

<?php if($row['type']=="in"): ?>

<span class="badge bg-success">
Stock In
</span>

<?php else: ?>

<span class="badge bg-danger">
Stock Out
</span>

<?php endif; ?>

</td>


<td>
<?= $row['quantity'] ?>
</td>


<td>
<?= htmlspecialchars($row['reference'] ?: '-') ?>
</td>


<td>
<?= htmlspecialchars($row['user_name']) ?>
</td>


</tr>


<?php endforeach; ?>


</tbody>


</table>


</div>


</div>


</div>


<?php

require_once __DIR__ . '/../views/layouts/footer.php';

?>