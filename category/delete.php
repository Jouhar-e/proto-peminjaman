<?php
session_start();
require_once "../module.php";
$db = new DB;

// validasi id
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: ../admin/?f=category&m=select");
    exit;
}

$id = (int) $_GET['id'];

// hapus data
$sql = "DELETE FROM categories WHERE id_category = '$id'";
$db->runQuery($sql);

// redirect kembali
header("Location: ../admin/?f=category&m=select");
exit;
