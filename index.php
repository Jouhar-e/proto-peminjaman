<?php
session_start();

require_once "module.php";
$db = new DB;

if (!isset($_SESSION['login']) || $_SESSION['role'] !== 'user') {
    header("Location: login.php");
    exit;
}

$f = $_GET['f'] ?? 'beranda';
$m = $_GET['m'] ?? 'dashboard';
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>User Panel</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
</head>

<body class="d-flex flex-column min-vh-100">

    <?php require_once 'components/header_user.php'; ?>

    <?php
    $flashTypes = [
        'success' => ['class' => 'success', 'icon' => 'check-circle-fill'],
        'error'   => ['class' => 'danger',  'icon' => 'exclamation-triangle-fill'],
        'warning' => ['class' => 'warning', 'icon' => 'exclamation-circle-fill'],
        'info'    => ['class' => 'info',    'icon' => 'info-circle-fill'],
    ];

    foreach ($flashTypes as $key => $cfg):
        if (!empty($_SESSION[$key])):
    ?>
            <div class="container mt-2 alert alert-<?= $cfg['class'] ?> alert-dismissible fade show d-flex align-items-center mb-4"
                role="alert">
                <i class="bi bi-<?= $cfg['icon'] ?> me-2 fs-5"></i>
                <div><?= htmlspecialchars($_SESSION[$key]) ?></div>
                <button type="button"
                    class="btn-close"
                    data-bs-dismiss="alert"
                    aria-label="Close"></button>
            </div>
    <?php
            unset($_SESSION[$key]);
        endif;
    endforeach;
    ?>


    <main class="flex-grow-1">
        <div class="container py-4">
            <?php
            $file = "$f/$m.php";
            if (file_exists($file)) {
                require_once $file;
            } else {
                echo "<div class='alert alert-danger'>Halaman tidak ditemukan</div>";
            }
            ?>
        </div>
    </main>


    <?php require_once 'components/footer.php'; ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="config/main.js"></script>
</body>

</html>