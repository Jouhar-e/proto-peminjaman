<?php
session_start();
require_once "module.php";
$db = new DB;

$error   = '';
$success = '';

/* =======================
   REGISTER USER
======================= */
if (isset($_POST['register'])) {

    $nama     = trim($_POST['nama']);
    $username = trim($_POST['username']);
    $password = $_POST['password'];

    if ($nama == '' || $username == '' || $password == '') {
        $error = "Semua field wajib diisi";
    } elseif (strlen($password) < 6) {
        $error = "Password minimal 6 karakter";
    } else {

        // cek username unik
        $cek = $db->getCount("SELECT * FROM users WHERE username='$username'");
        if ($cek > 0) {
            $error = "Username sudah digunakan";
        } else {

            $hash = password_hash($password, PASSWORD_DEFAULT);

            $db->runQuery("
                INSERT INTO users (username, password, nama, role, status)
                VALUES ('$username', '$hash', '$nama', 'user', 'aktif')
            ");

            $success = "Registrasi berhasil. Silakan login.";
        }
    }
}

/* =======================
   LOGIN
======================= */
if (isset($_POST['login'])) {

    $username = trim($_POST['username']);
    $password = $_POST['password'];

    $user = $db->getData("SELECT * FROM users WHERE username='$username' LIMIT 1");

    if (!$user) {
        $error = "Username tidak ditemukan";
    } else {

        $user = $user[0];

        if ($user['status'] !== 'aktif') {
            $error = "Akun tidak aktif";
        } elseif (!password_verify($password, $user['password'])) {
            $error = "Password salah";
        } else {

            // SIMPAN SESSION
            $_SESSION['login']    = true;
            $_SESSION['id_user']  = $user['id_user'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['nama']     = $user['nama'];
            $_SESSION['role']     = $user['role'];

            // REDIRECT
            if ($user['role'] === 'admin') {
                header("Location: admin/");
            } else {
                header("Location: ./");
            }
            exit;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Login | Sistem Peminjaman</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
</head>

<body class="bg-light">

    <div class="container">
        <div class="row justify-content-center align-items-center vh-100">

            <div class="col-md-4">

                <div class="card shadow">
                    <div class="card-body">

                        <h4 class="text-center mb-3">Sistem Peminjaman</h4>

                        <!-- ALERT -->
                        <?php if ($error): ?>
                            <div class="alert alert-danger"><?= $error ?></div>
                        <?php endif; ?>

                        <?php if ($success): ?>
                            <div class="alert alert-success"><?= $success ?></div>
                        <?php endif; ?>

                        <!-- TABS -->
                        <ul class="nav nav-tabs mb-3">
                            <li class="nav-item">
                                <button class="nav-link active" data-bs-toggle="tab" data-bs-target="#loginTab">
                                    Login
                                </button>
                            </li>
                            <li class="nav-item">
                                <button class="nav-link" data-bs-toggle="tab" data-bs-target="#registerTab">
                                    Registrasi
                                </button>
                            </li>
                        </ul>

                        <div class="tab-content">

                            <!-- ================= LOGIN ================= -->
                            <div class="tab-pane fade show active" id="loginTab">
                                <form method="POST">

                                    <div class="mb-3">
                                        <label class="form-label">Username</label>
                                        <input type="text" name="username" class="form-control" required>
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label">Password</label>
                                        <div class="input-group">
                                            <input type="password" name="password" id="password" class="form-control" required>
                                            <button type="button" class="btn btn-outline-secondary" onclick="togglePassword()">
                                                <i class="bi bi-eye" id="icon-eye"></i>
                                            </button>
                                        </div>
                                    </div>

                                    <button type="submit" name="login" class="btn btn-primary w-100">
                                        Login
                                    </button>

                                </form>
                            </div>

                            <!-- ================= REGISTER ================= -->
                            <div class="tab-pane fade" id="registerTab">
                                <form method="POST">

                                    <div class="mb-3">
                                        <label class="form-label">Nama Lengkap</label>
                                        <input type="text" name="nama" class="form-control" required>
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label">Username</label>
                                        <input type="text" name="username" class="form-control" required>
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label">Password</label>
                                        <input type="password" name="password" class="form-control" required>
                                        <small class="text-muted">Minimal 6 karakter</small>
                                    </div>

                                    <button type="submit" name="register" class="btn btn-success w-100">
                                        Daftar
                                    </button>

                                </form>
                            </div>

                        </div>

                    </div>
                </div>

            </div>

        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        function togglePassword() {
            const input = document.getElementById("password");
            const icon = document.getElementById("icon-eye");

            if (input.type === "password") {
                input.type = "text";
                icon.classList.replace("bi-eye", "bi-eye-slash");
            } else {
                input.type = "password";
                icon.classList.replace("bi-eye-slash", "bi-eye");
            }
        }
    </script>

</body>

</html>