<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-custom mb-4">
    <div class="container-fluid">
        <button class="sidebar-toggle me-3 d-lg-none" id="openSidebar">
            <i class="bi bi-list"></i>
        </button>

        <div class="d-flex align-items-center w-100">
            <div class="d-flex flex-column">
                <h2 class="mb-0 navbar-title"><?= $judul ?></h2>
                <p class="text-muted mb-0 navbar-subtitle">Kelola peminjaman barang dan inventaris dengan mudah.</p>
            </div>

            <div class="ms-auto d-flex align-items-center">
                <div class="dropdown">
                    <button class="btn btn-light d-flex align-items-center" type="button" data-bs-toggle="dropdown">
                        <div class="d-none d-md-block">
                            <span class="fw-medium"><?= $_SESSION['nama'] ?></span>
                            <br>
                            <small class="text-muted">Admin</small>
                        </div>
                        <i class="bi bi-chevron-down ms-1"></i>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li><a class="dropdown-item" href="?f=admin&m=profile"><i class="bi bi-person me-2"></i> Profil</a></li>
                        <li>
                            <hr class="dropdown-divider">
                        </li>
                        <li>
                            <a class="dropdown-item" href="../logout.php"
                                onclick="return confirm('Yakin ingin keluar?')">
                                <i class="bi bi-box-arrow-right me-2"></i> Keluar
                            </a>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</nav>