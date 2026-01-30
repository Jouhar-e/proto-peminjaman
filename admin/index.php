<?php
session_start();

require_once "../module.php";
$db = new DB;

if (!isset($_SESSION['login']) || $_SESSION['role'] != 'admin') {
    header("Location: ../login.php");
    exit;
}

/* =========================
   CONFIG ROUTER & HALAMAN
   ========================= */

$pages = [

    'dashboard' => [
        'file'  => 'admin/dashboard.php',
        'title' => 'Dashboard'
    ],

    'users' => [
        'select' => ['file' => 'users/select.php', 'title' => 'Data User'],
        'insert' => ['file' => 'users/insert.php', 'title' => 'Tambah User'],
        'update' => ['file' => 'users/update.php', 'title' => 'Edit User'],
    ],

    'category' => [
        'select' => ['file' => 'category/select.php', 'title' => 'Data Kategori'],
        'insert' => ['file' => 'category/insert.php', 'title' => 'Tambah Kategori'],
        'update' => ['file' => 'category/update.php', 'title' => 'Edit Kategori'],
    ],

    'item' => [
        'select' => ['file' => 'item/select.php', 'title' => 'Data Item'],
        'insert' => ['file' => 'item/insert.php', 'title' => 'Tambah Item'],
        'update' => ['file' => 'item/update.php', 'title' => 'Edit Item'],
    ],

    'admin' => [
        'profile' => ['file' => 'admin/profile.php', 'title' => 'Profil Admin'],
    ],

    'loads' => [
        'select' => ['file' => 'loads/select.php', 'title' => 'Data Peminjam']
    ]
];

function generateKodeItem($nama)
{

    $nama = trim($nama);

    $first = strtoupper(substr($nama, 0, 1));
    $last  = strtoupper(substr($nama, -1, 1));

    $time = date("His"); // jam menit detik

    return $first . $last . "-" . $time;
}

/* =========================
   ROUTER POST (INSERT / UPDATE)
   ========================= */

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $f = $_GET['f'] ?? '';
    $m = $_GET['m'] ?? '';

    // ===== KATEGORI =====
    if ($f == 'category') {

        // INSERT
        if (isset($_POST['simpan'])) {
            $nama = trim($_POST['nama_category']);
            $ket  = trim($_POST['keterangan']);

            if ($nama != '') {
                $sql = "INSERT INTO categories (nama_category, keterangan)
                        VALUES ('$nama', '$ket')";
                $db->runQuery($sql);

                header("Location: index.php?f=category&m=select");
                exit;
            }
        }

        // UPDATE
        if (isset($_POST['update'])) {
            $id   = $_POST['id'];
            $nama = trim($_POST['nama_category']);
            $ket  = trim($_POST['keterangan']);

            $sql = "UPDATE categories 
                    SET nama_category='$nama', keterangan='$ket'
                    WHERE id_category='$id'";
            $db->runQuery($sql);

            header("Location: index.php?f=category&m=select");
            exit;
        }
    }

    // ===== ITEM =====
    if ($f == 'item') {

        // ==== INSERT ITEM ====
        if ($f == 'item' && isset($_POST['simpan'])) {

            $nama    = trim($_POST['nama_item']);
            $kode    = generateKodeItem($nama); // AUTO KODE
            $cat     = $_POST['id_category'];
            $stok    = $_POST['stok'];

            // upload gambar
            $img_name = '';
            if (!empty($_FILES['gambar']['name'])) {

                $ext = pathinfo($_FILES['gambar']['name'], PATHINFO_EXTENSION);
                $img_name = 'item_' . time() . '.' . $ext;

                move_uploaded_file(
                    $_FILES['gambar']['tmp_name'],
                    '../uploads/' . $img_name
                );
            }

            $sql = "INSERT INTO items 
            (nama_item, kode_item, id_category, stok, img_path)
            VALUES 
            ('$nama', '$kode', '$cat', '$stok', '$img_name')";

            $db->runQuery($sql);

            header("Location: index.php?f=item&m=select");
            exit;
        }


        // ==== UPDATE ITEM ====
        if (isset($_POST['update'])) {

            $id      = $_POST['id_item'];
            $nama    = trim($_POST['nama_item']);
            $kode    = trim($_POST['kode_item']);
            $cat     = $_POST['id_category'];
            $stok    = $_POST['stok'];

            $gambar_lama = $_POST['gambar_lama'];
            $img_name = $gambar_lama; // default pakai gambar lama

            // kalau upload gambar baru
            if (!empty($_FILES['gambar']['name'])) {

                $ext = pathinfo($_FILES['gambar']['name'], PATHINFO_EXTENSION);
                $img_name = 'item_' . time() . '.' . $ext;

                move_uploaded_file(
                    $_FILES['gambar']['tmp_name'],
                    '../uploads/' . $img_name
                );

                // hapus gambar lama biar folder bersih
                if (!empty($gambar_lama) && file_exists("../uploads/" . $gambar_lama)) {
                    unlink("../uploads/" . $gambar_lama);
                }
            }

            // update database
            $sql = "UPDATE items SET
                    nama_item   = '$nama',
                    kode_item   = '$kode',
                    id_category = '$cat',
                    stok        = '$stok',
                    img_path    = '$img_name'
                WHERE id_item = '$id'";

            $db->runQuery($sql);

            header("Location: index.php?f=item&m=select");
            exit;
        }
    }

    // ===== USERS =====
    if ($f == 'users') {

        // ================= INSERT USER =================
        if (isset($_POST['simpan'])) {

            $username = trim($_POST['username']);
            $nama     = trim($_POST['nama']);
            $password = $_POST['password'];
            $role     = $_POST['role'];
            $status   = $_POST['status'];

            // cek username unik
            $cek = $db->getCount("SELECT * FROM users WHERE username = '$username'");
            if ($cek > 0) {
                echo "<script>alert('Username sudah digunakan');history.back();</script>";
                exit;
            }

            // hash password
            $hash = password_hash($password, PASSWORD_DEFAULT);

            $sql = "INSERT INTO users 
                (username, password, nama, role, status)
                VALUES
                ('$username','$hash','$nama','$role','$status')";

            $db->runQuery($sql);

            header("Location: index.php?f=users&m=select");
            exit;
        }

        // ================= UPDATE USER =================
        if (isset($_POST['update'])) {

            $id     = $_POST['id_user'];
            $nama   = trim($_POST['nama']);
            $role   = $_POST['role'];
            $status = $_POST['status'];
            $pass   = $_POST['password'];

            // kalau password diisi → update password
            if (!empty($pass)) {

                $hash = password_hash($pass, PASSWORD_DEFAULT);

                $sql = "UPDATE users SET
                        nama   = '$nama',
                        password = '$hash',
                        role   = '$role',
                        status = '$status'
                    WHERE id_user = '$id'";
            } else {

                // tanpa ganti password
                $sql = "UPDATE users SET
                        nama   = '$nama',
                        role   = '$role',
                        status = '$status'
                    WHERE id_user = '$id'";
            }

            $db->runQuery($sql);

            header("Location: index.php?f=users&m=select");
            exit;
        }
    }

    // ===== UPDATE PROFILE USER LOGIN =====
    if ($f == 'users' && $m == 'profile_update') {

        if (isset($_POST['update_profile'])) {

            $id       = $_POST['id_user'];
            $username = trim($_POST['username']);
            $nama     = trim($_POST['nama']);
            $password = trim($_POST['password']);

            // validasi dasar
            if ($username == '' || $nama == '') {
                echo "<script>alert('Username dan nama wajib diisi');history.back();</script>";
                exit;
            }

            // cek username sudah dipakai user lain atau belum
            $cek = $db->getData("SELECT * FROM users 
                             WHERE username='$username' 
                             AND id_user!='$id'");

            if (!empty($cek)) {
                echo "<script>alert('Username sudah digunakan user lain');history.back();</script>";
                exit;
            }

            // TANPA GANTI PASSWORD
            if ($password == '') {

                $sql = "UPDATE users 
                    SET username='$username',
                        nama='$nama'
                    WHERE id_user='$id'";
            }
            // DENGAN GANTI PASSWORD
            else {

                // minimal 6 karakter (biar tidak bodoh)
                if (strlen($password) < 6) {
                    echo "<script>alert('Password minimal 6 karakter');history.back();</script>";
                    exit;
                }

                $hash = password_hash($password, PASSWORD_DEFAULT);

                $sql = "UPDATE users 
                    SET username='$username',
                        nama='$nama',
                        password='$hash'
                    WHERE id_user='$id'";
            }

            // eksekusi update
            $db->runQuery($sql);

            // UPDATE SESSION SUPAYA LANGSUNG SINKRON
            $_SESSION['username'] = $username;
            $_SESSION['nama']     = $nama;

            // redirect balik ke profile
            header("Location: index.php?f=admin&m=profile");
            exit;
        }
    }
}


/* =========================
   ROUTER GET + JUDUL
   ========================= */

$f = $_GET['f'] ?? 'dashboard';
$m = $_GET['m'] ?? 'select';

// default
$file  = 'dashboard.php';
$judul = 'Dashboard';

if (isset($pages[$f])) {

    // halaman tanpa method (dashboard)
    if (isset($pages[$f]['file'])) {
        $file  = $pages[$f]['file'];
        $judul = $pages[$f]['title'];
    }

    // halaman dengan method
    if (isset($pages[$f][$m])) {
        $file  = $pages[$f][$m]['file'];
        $judul = $pages[$f][$m]['title'];
    }
}

// halaman aktif sidebar
$page = $f;

// buka master menu otomatis
$masterPages = ['category', 'item', 'users', 'profile'];
$openMaster  = in_array($page, $masterPages);
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title><?= $judul ?> - Gurita</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.8.1/font/bootstrap-icons.css">
    <link rel="stylesheet" href="../config/style.css">
</head>

<body>
    <div class="overlay"></div>

    <div class="container-fluid">
        <div class="row">

            <?php require_once '../components/sidebar.php'; ?>

            <div class="col-lg-10 col-md-9 ms-auto main-content d-flex flex-column min-vh-100">

                <?php require_once '../components/header.php'; ?>

                <div class="p-3 flex-grow-1">
                    <?php
                    $path = "../" . $file;
                    if (file_exists($path)) {
                        require_once $path;
                    } else {
                        echo "<div class='alert alert-danger'>Halaman tidak ditemukan</div>";
                    }
                    ?>
                </div>

                <?php require_once '../components/footer.php'; ?>

            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
    <script src="../config/main.js"></script>
</body>

</html>