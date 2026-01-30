<?php
session_start();
require_once "../module.php";
$db = new DB;

$id = (int)($_GET['id'] ?? 0);
if ($id <= 0) {
    header("Location: ../admin/?f=loads&m=select");
    exit;
}

$db->runQuery("
UPDATE transactions
SET status='ditolak'
WHERE id_transaction='$id'
");

header("Location: ../admin/?f=loads&m=select&status=pengajuan");
exit;
