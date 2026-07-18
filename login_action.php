<?php

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

session_start();

try {

    require_once __DIR__ . '/../controllers/UserController.php';

    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        header('Location: ../login.php');
        exit;
    }

    $ctrl = new UserController();
    $ctrl->login();

} catch (Throwable $e) {

    echo "<h1>PHP ERROR</h1>";
    echo "<pre>";
    echo "Message : " . $e->getMessage() . "\n\n";
    echo "File    : " . $e->getFile() . "\n";
    echo "Line    : " . $e->getLine() . "\n\n";
    echo $e->getTraceAsString();
    echo "</pre>";
}