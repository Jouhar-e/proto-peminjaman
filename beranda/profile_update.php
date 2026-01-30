<?php
session_start();

if (!isset($_POST['update_profile'])) {
    header("Location: ./");
    exit;
}

$id_user  = (int)$_POST['id_user'];
$username = trim($_POST['username']);
$nama     = trim($_POST['nama']);
$password = $_POST['password'] ?? '';

// validasi dasar
if ($username === '' || $nama === '') {
    $_SESSION['error'] = "Username dan nama wajib diisi";
    header("Location: index.php?f=beranda&m=profile");
    exit;
}

// update tanpa password
if ($password === '') {

    $db->runQuery("
        UPDATE users SET
            username='$username',
            nama='$nama'
        WHERE id_user='$id_user'
    ");
} else {

    if (strlen($password) < 6) {
        $_SESSION['error'] = "Password minimal 6 karakter";
        header("Location: index.php?f=beranda&m=profile");
        exit;
    }

    $hash = password_hash($password, PASSWORD_DEFAULT);

    $db->runQuery("
        UPDATE users SET
            username='$username',
            nama='$nama',
            password='$hash'
        WHERE id_user='$id_user'
    ");
}

// update session
$_SESSION['username'] = $username;
$_SESSION['nama']     = $nama;

$_SESSION['success'] = "Profil berhasil diperbarui";

header("Location: index.php?f=beranda&m=profile");
exit;
