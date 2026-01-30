<?php
session_start();
require_once "../module.php";

$db = new DB;

// pastikan admin
if (!isset($_SESSION['login']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit;
}

$id = (int)($_GET['id'] ?? 0);
if ($id <= 0) {
    header("Location: ../admin/index.php?f=loads&m=select");
    exit;
}

// update status transaksi
$db->runQuery("
    UPDATE transactions
    SET 
        status = 'dipinjam',
        tanggal_pinjam = CURDATE(),
        tanggal_jatuh_tempo = DATE_ADD(CURDATE(), INTERVAL 7 DAY)
    WHERE id_transaction = '$id'
");

// feedback
$_SESSION['success'] = "Peminjaman berhasil disetujui";

header("Location: ../admin/index.php?f=loads&m=select&status=dipinjam");
exit;
