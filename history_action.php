<?php

session_start();

if(empty($_SESSION['user'])){
    header("Location: ../login.php");
    exit;
}


require_once __DIR__ . '/../controllers/StockController.php';


$productId = $_GET['product_id'] ?? 0;


$controller = new StockController();


$controller->history((int)$productId);