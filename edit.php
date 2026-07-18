<?php
session_start();
if (empty($_SESSION['user'])) { header('Location: ../login.php'); exit; }
define('BASE_URL', '..');
require_once __DIR__ . '/../controllers/UserController.php';
$ctrl = new UserController();
$id   = (int) ($_GET['id'] ?? 0);
$_SERVER['REQUEST_METHOD'] === 'POST' ? $ctrl->update($id) : $ctrl->edit($id);