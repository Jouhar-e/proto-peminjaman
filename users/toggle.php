<?php
session_start();
require_once "../module.php";
$db = new DB;

$id = $_GET['id'] ?? '';
$to = $_GET['to'] ?? '';

if ($id && ($to == 'aktif' || $to == 'tidak_aktif')) {

    $sql = "UPDATE users SET status = '$to' WHERE id_user = '$id'";
    $db->runQuery($sql);
}

// balik ke halaman user
header("Location: ../admin/index.php?f=users&m=select");
exit;
