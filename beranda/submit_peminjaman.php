<?php
session_start();
require_once "../module.php";
$db = new DB;

$id_user = $_SESSION['id_user'];
$tanggal = date('Y-m-d');

// 1. INSERT TRANSACTION (HEADER)
$db->runQuery("
INSERT INTO transactions (id_user, tanggal_pengajuan, status)
VALUES ('$id_user', '$tanggal', 'pengajuan')
");

$id_transaction = $db->lastInsertId();

// 2. INSERT DETAIL
foreach ($_SESSION['cart'] as $item) {

    $id_item = $item['id_item'];
    $jumlah = $item['jumlah'];

    $db->runQuery("
INSERT INTO transaction_details (id_transaction, id_item, jumlah)
VALUES ('$id_transaction', '$id_item', '$jumlah')
");

    // kurangi stok
    $db->runQuery("
UPDATE items
SET stok = stok - $jumlah
WHERE id_item = '$id_item'
");
}

// 3. KOSONGKAN CART
unset($_SESSION['cart']);

header("Location: ../index.php?f=beranda&m=peminjaman");
exit;
