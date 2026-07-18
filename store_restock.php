<?php

session_start();

require_once "../models/StockMovementModel.php";

$model = new StockMovementModel();

$model->restock(
    (int)$_POST['product_id'],
    (int)$_POST['quantity'],
    $_POST['reference'],
    $_SESSION['user']['id']
);

$_SESSION['success']="Restock berhasil";

header("Location:index.php");