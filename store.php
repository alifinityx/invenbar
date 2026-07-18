<?php
session_start();

if (empty($_SESSION['user'])) {
    header('Location: ../login.php');
    exit;
}

require_once __DIR__ . '/../core/Database.php';

$db = Database::getInstance()->getConnection();

$productId = (int)($_POST['product_id'] ?? 0);
$quantity  = (int)($_POST['quantity'] ?? 0);
$reference = trim($_POST['reference'] ?? '');
$userId    = $_SESSION['user']['id'] ?? 1;

if ($productId <= 0 || $quantity <= 0) {
    $_SESSION['error'] = 'Data tidak valid.';
    header('Location: restock.php');
    exit;
}

try {

    $db->begin_transaction();

    /*
     * Tambah stok produk
     */
    $stmt = $db->prepare("
        UPDATE products
        SET stock = stock + ?
        WHERE id = ?
    ");

    $stmt->bind_param(
        "ii",
        $quantity,
        $productId
    );

    $stmt->execute();

    $stmt->close();


    /*
     * Simpan histori stock movement
     */
    $stmt = $db->prepare("
        INSERT INTO stock_movements
        (
            product_id,
            type,
            quantity,
            reference,
            user_id
        )
        VALUES
        (?, 'in', ?, ?, ?)
    ");

    $stmt->bind_param(
        "iisi",
        $productId,
        $quantity,
        $reference,
        $userId
    );

    $stmt->execute();

    $stmt->close();

    $db->commit();

    $_SESSION['success'] = 'Restock berhasil.';

} catch (Exception $e) {

    $db->rollback();

    $_SESSION['error'] = $e->getMessage();

}

header("Location: index.php");
exit;