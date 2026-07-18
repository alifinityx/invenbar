<?php
session_start();
if (empty($_SESSION['user'])) { header('Location: ../login.php'); exit; }
define('BASE_URL', '..');
require_once __DIR__ . '/../controllers/UserController.php';
$id = (int) ($_GET['id'] ?? 0);
(new UserController())->destroy($id);