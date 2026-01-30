<?php
// ==== PAGINATION AMAN & CEPAT ====
$jumlah  = $db->getCount("SELECT * FROM users");

$banyak  = 10;
$halaman = ceil($jumlah / $banyak);

$p = isset($_GET['p']) && is_numeric($_GET['p']) ? (int)$_GET['p'] : 1;
$p = max(1, min($p, max($halaman, 1)));

$mulai = ($p - 1) * $banyak;

// ambil data user
$sql = "SELECT * FROM users ORDER BY id_user DESC LIMIT $mulai, $banyak";
$users = $db->getData($sql);

$no = $mulai + 1;
?>

<!-- CARD SEARCH + INFO -->
<div class="card mb-4">
    <div class="card-body">
        <div class="row align-items-center g-3">

            <!-- Search -->
            <div class="col-md-5">
                <div class="position-relative">
                    <i class="bi bi-search position-absolute top-50 start-0 translate-middle-y ms-3 text-muted"></i>
                    <input type="text" id="search-user" class="form-control ps-5" placeholder="Cari user...">
                </div>
            </div>

            <!-- Info total -->
            <div class="col-md-5 text-md-end text-start">
                <span class="text-muted">
                    <i class="bi bi-info-circle me-1"></i>
                    Total <?= $jumlah ?> user
                </span>
            </div>

            <!-- Tombol tambah -->
            <div class="col-md-2 text-md-end text-start">
                <a href="?f=users&m=insert" class="btn btn-primary w-100 w-md-auto">
                    <i class="bi bi-plus-circle me-2"></i> Tambah User
                </a>
            </div>

        </div>
    </div>
</div>

<!-- CARD TABEL USER -->
<div class="card">
    <div class="card-body">
        <div class="table-responsive">

            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th width="5%">No</th>
                        <th>Username</th>
                        <th>Nama</th>
                        <th width="12%">Role</th>
                        <th width="12%">Status</th>
                        <th width="15%" class="text-center">Aksi</th>
                    </tr>
                </thead>

                <tbody id="body-user">

                    <?php if (!empty($users)) : ?>
                        <?php foreach ($users as $u): ?>

                            <tr class="search-row"
                                data-search="<?= strtolower(
                                                    $u['username'] . ' ' .
                                                        $u['nama'] . ' ' .
                                                        $u['role'] . ' ' .
                                                        $u['status']
                                                ) ?>">

                                <td><?= $no++ ?></td>

                                <!-- USERNAME -->
                                <td class="fw-medium">
                                    <?= htmlspecialchars($u['username']) ?>
                                </td>

                                <!-- NAMA -->
                                <td>
                                    <?= htmlspecialchars($u['nama']) ?>
                                </td>

                                <!-- ROLE -->
                                <td>
                                    <?php if ($u['role'] == 'admin'): ?>
                                        <span class="badge bg-primary">
                                            <i class="bi bi-shield-lock me-1"></i> Admin
                                        </span>
                                    <?php else: ?>
                                        <span class="badge bg-secondary">
                                            <i class="bi bi-person me-1"></i> User
                                        </span>
                                    <?php endif; ?>
                                </td>

                                <!-- STATUS -->
                                <td>
                                    <?php if ($u['status'] == 'aktif'): ?>
                                        <span class="badge bg-success">
                                            <i class="bi bi-check-circle me-1"></i> Aktif
                                        </span>
                                    <?php else: ?>
                                        <span class="badge bg-danger">
                                            <i class="bi bi-x-circle me-1"></i> Nonaktif
                                        </span>
                                    <?php endif; ?>
                                </td>

                                <!-- AKSI -->
                                <td class="text-center">
                                    <div class="btn-group btn-group-sm">

                                        <!-- EDIT -->
                                        <a href="?f=users&m=update&id=<?= $u['id_user'] ?>"
                                            class="btn btn-outline-warning"
                                            title="Edit User">
                                            <i class="bi bi-pencil-square"></i>
                                        </a>

                                        <!-- AKTIF / NONAKTIF -->
                                        <?php if ($u['status'] == 'aktif'): ?>
                                            <a href="../users/toggle.php?id=<?= $u['id_user'] ?>&to=tidak_aktif"
                                                class="btn btn-outline-secondary"
                                                title="Nonaktifkan User"
                                                onclick="return confirm('Nonaktifkan user ini?')">
                                                <i class="bi bi-person-x"></i>
                                            </a>
                                        <?php else: ?>
                                            <a href="../users/toggle.php?id=<?= $u['id_user'] ?>&to=aktif"
                                                class="btn btn-outline-success"
                                                title="Aktifkan User"
                                                onclick="return confirm('Aktifkan user ini?')">
                                                <i class="bi bi-person-check"></i>
                                            </a>
                                        <?php endif; ?>

                                        <!-- HAPUS -->
                                        <a href="../users/delete.php?id=<?= $u['id_user'] ?>"
                                            class="btn btn-outline-danger"
                                            title="Hapus User"
                                            onclick="return confirm('Yakin ingin menghapus user ini?')">
                                            <i class="bi bi-trash"></i>
                                        </a>

                                    </div>
                                </td>
                            </tr>

                        <?php endforeach ?>
                    <?php else: ?>

                        <tr>
                            <td colspan="6" class="text-center py-4">
                                <i class="bi bi-people display-6 text-muted"></i>
                                <h5 class="text-muted">Tidak ada data user</h5>
                            </td>
                        </tr>

                    <?php endif; ?>

                </tbody>
            </table>
        </div>

        <!-- PAGINATION -->
        <?php if ($halaman > 1): ?>
            <nav class="mt-4">
                <ul class="pagination justify-content-center">

                    <li class="page-item <?= ($p == 1) ? 'disabled' : '' ?>">
                        <a class="page-link" href="?f=users&m=select&p=<?= $p - 1 ?>">&laquo;</a>
                    </li>

                    <?php
                    $start = max(1, $p - 2);
                    $end   = min($halaman, $start + 4);
                    for ($i = $start; $i <= $end; $i++):
                    ?>
                        <li class="page-item <?= ($p == $i) ? 'active' : '' ?>">
                            <a class="page-link" href="?f=users&m=select&p=<?= $i ?>"><?= $i ?></a>
                        </li>
                    <?php endfor; ?>

                    <li class="page-item <?= ($p == $halaman) ? 'disabled' : '' ?>">
                        <a class="page-link" href="?f=users&m=select&p=<?= $p + 1 ?>">&raquo;</a>
                    </li>

                </ul>

                <div class="text-center text-muted small">
                    Halaman <?= $p ?> dari <?= $halaman ?> • Total <?= $jumlah ?> user
                </div>
            </nav>
        <?php endif; ?>

    </div>
</div>

<!-- INIT SEARCH USER -->
<script>
    document.addEventListener("DOMContentLoaded", function() {
        initTableSearch({
            input: "search-user",
            body: "body-user",
            colspan: 6
        });
    });
</script>