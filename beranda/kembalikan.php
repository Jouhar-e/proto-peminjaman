<?php
session_start();
require_once "../module.php";
$db = new DB;

$id = (int)($_GET['id'] ?? 0);
$id_user = $_SESSION['id_user'];

$db->runQuery("
    UPDATE transactions 
    SET status='dikembalikan',
        tanggal_kembali=CURDATE()
    WHERE id_transaction='$id'
    AND id_user='$id_user'
    AND status='dipinjam'
");

header("Location: ../index.php?f=beranda&m=peminjaman");
exit;
