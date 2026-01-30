<?php
session_start();
require_once "../module.php";

$db = new DB;

if (!isset($_SESSION['login'])) {
    header("Location: ../login.php");
    exit;
}

$id  = (int)($_POST['id_item'] ?? 0);
$qty = (int)($_POST['qty'] ?? 1);

if ($id <= 0) {
    header("Location: ../index.php?f=beranda&m=cart");
    exit;
}

// ambil stok item
$data = $db->getData("SELECT stok FROM vitems WHERE id_item='$id' LIMIT 1");
if (empty($data)) {
    header("Location: ../index.php?f=beranda&m=cart");
    exit;
}

$stok = (int)$data[0]['stok'];

if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// qty saat ini
$currentQty = $_SESSION['cart'][$id]['jumlah'] ?? 0;

/* TAMBAH (+) */
if (isset($_POST['add'])) {
    if ($currentQty + 1 <= $stok) {
        $_SESSION['cart'][$id] = [
            'id_item' => $id,
            'jumlah'  => $currentQty + 1
        ];
    } else {
        $_SESSION['error_cart'] = "Jumlah melebihi stok tersedia";
    }
}

/* KURANG (-) */
if (isset($_POST['minus'])) {
    if ($currentQty > 1) {
        $_SESSION['cart'][$id]['jumlah'] = $currentQty - 1;
    } else {
        unset($_SESSION['cart'][$id]);
    }
}

/* UPDATE MANUAL */
if (isset($_POST['update'])) {
    if ($qty <= 0) {
        unset($_SESSION['cart'][$id]);
    } elseif ($qty <= $stok) {
        $_SESSION['cart'][$id] = [
            'id_item' => $id,
            'jumlah'  => $qty
        ];
    } else {
        $_SESSION['error_cart'] = "Jumlah melebihi stok tersedia";
    }
}

/* HAPUS */
if (isset($_POST['remove'])) {
    unset($_SESSION['cart'][$id]);
}

header("Location: ../index.php?f=beranda&m=cart");
exit;
