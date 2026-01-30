<?php
$totalCart = array_sum(array_column($_SESSION['cart'] ?? [], 'jumlah'));
?>

<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
    <div class="container container-fluid">

        <a class="navbar-brand fw-bold" href="index.php">
            LoanSys
        </a>

        <ul class="navbar-nav me-auto">
            <li class="nav-item">
                <a class="nav-link" href="?f=beranda&m=cart">
                    <i class="bi bi-cart"></i> Keranjang

                    <?php if ($totalCart > 0): ?>
                        <span class="badge bg-danger">
                            <?= $totalCart ?>
                        </span>
                    <?php endif; ?>
                </a>

            </li>
            <li class="nav-item">
                <a class="nav-link" href="?f=beranda&m=peminjaman">
                    <i class="bi bi-arrow-return-left"></i> peminjaman
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="?f=beranda&m=riwayat">
                    <i class="bi bi-clock-history"></i> Riwayat
                </a>
            </li>
        </ul>

        <div class="dropdown">
            <button class="btn btn-light dropdown-toggle" data-bs-toggle="dropdown">
                <i class="bi bi-person-circle me-1"></i>
                <?= htmlspecialchars($_SESSION['nama']) ?>
            </button>

            <ul class="dropdown-menu dropdown-menu-end">
                <li>
                    <span class="dropdown-item-text text-muted">
                        <?= $_SESSION['username'] ?>
                    </span>
                </li>
                <li><a class="dropdown-item" href="?f=beranda&m=profile"><i class="bi bi-person me-2"></i> Profil</a></li>
                <li>
                    <hr class="dropdown-divider">
                </li>
                <li>
                    <a class="dropdown-item" href="logout.php"
                        onclick="return confirm('Yakin ingin keluar?')">
                        <i class="bi bi-box-arrow-right me-2"></i> Keluar
                    </a>
                </li>
            </ul>
        </div>

    </div>
</nav>