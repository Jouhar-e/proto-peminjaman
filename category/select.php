<?php
// ==== PAGINATION AMAN & CEPAT ====

// JANGAN pakai SELECT * untuk count - PERBAIKAN
$jumlah  = $db->getCount("SELECT COUNT(*) as total FROM categories");

$banyak  = 10;
$halaman = ceil($jumlah / $banyak);

$p = isset($_GET['p']) && is_numeric($_GET['p']) ? (int)$_GET['p'] : 1;
$p = max(1, min($p, max($halaman, 1)));

$mulai = ($p - 1) * $banyak;

// ambil data halaman aktif
$sql = "SELECT * FROM categories ORDER BY nama_category ASC LIMIT $mulai, $banyak";
$row = $db->getData($sql);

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
                    <input type="text" id="search-category" class="form-control ps-5" placeholder="Cari kategori...">
                </div>
            </div>

            <!-- Info total -->
            <div class="col-md-5 text-md-end text-start">
                <span class="text-muted">
                    <i class="bi bi-info-circle me-1"></i>
                    Total <?= $jumlah ?> kategori
                </span>
            </div>

            <!-- Tombol tambah -->
            <div class="col-md-2 text-md-end text-start">
                <a href="?f=category&m=insert" class="btn btn-primary w-100 w-md-auto">
                    <i class="bi bi-plus-circle me-2"></i> Tambah Kategori
                </a>
            </div>

        </div>
    </div>
</div>

<!-- CARD TABEL -->
<div class="card">
    <div class="card-body">
        <div class="table-responsive">

            <table class="table table-hover">
                <thead>
                    <tr>
                        <th width="5%">No</th>
                        <th>Kategori</th>
                        <th>Keterangan</th>
                        <th width="20%" class="text-center">Aksi</th>
                    </tr>
                </thead>

                <tbody id="body-category">

                    <?php if (!empty($row)) : ?>
                        <?php foreach ($row as $key):
                            // Buat string search yang lebih lengkap
                            $searchData = strtolower(
                                trim($key['nama_category'] . ' ' .
                                    ($key['keterangan'] ?? '') . ' ' .
                                    'cat' . str_pad($key['id_category'], 4, '0', STR_PAD_LEFT))
                            );
                        ?>
                            <tr class="search-row" data-search="<?= htmlspecialchars($searchData) ?>">
                                <td><?= $no++ ?></td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="category-icon me-3"><i class="bi bi-tag"></i></div>
                                        <div>
                                            <div class="fw-medium"><?= htmlspecialchars($key['nama_category']) ?></div>
                                            <small class="text-muted">
                                                ID: CAT-<?= str_pad($key['id_category'], 4, '0', STR_PAD_LEFT) ?>
                                            </small>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <?= !empty($key['keterangan'])
                                        ? htmlspecialchars($key['keterangan'])
                                        : '<span class="text-muted">-</span>' ?>
                                </td>
                                <td class="text-center">
                                    <div class="btn-group btn-group-sm">
                                        <a href="?f=category&m=update&id=<?= $key['id_category'] ?>"
                                            class="btn btn-outline-warning">
                                            <i class="bi bi-pencil-square"></i>
                                        </a>
                                        <a href="../category/delete.php?id=<?= $key['id_category'] ?>"
                                            class="btn btn-outline-danger"
                                            onclick="return confirm('Yakin ingin menghapus kategori ini?')">
                                            <i class="bi bi-trash"></i>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="4" class="text-center py-4">
                                <i class="bi bi-inbox display-6 text-muted"></i>
                                <h5 class="text-muted">Tidak ada data kategori</h5>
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
                        <a class="page-link" href="?f=category&m=select&p=<?= $p - 1 ?>">&laquo;</a>
                    </li>
                    <?php
                    $start = max(1, $p - 2);
                    $end   = min($halaman, $start + 4);
                    for ($i = $start; $i <= $end; $i++):
                    ?>
                        <li class="page-item <?= ($p == $i) ? 'active' : '' ?>">
                            <a class="page-link" href="?f=category&m=select&p=<?= $i ?>"><?= $i ?></a>
                        </li>
                    <?php endfor; ?>
                    <li class="page-item <?= ($p == $halaman) ? 'disabled' : '' ?>">
                        <a class="page-link" href="?f=category&m=select&p=<?= $p + 1 ?>">&raquo;</a>
                    </li>
                </ul>
                <div class="text-center text-muted small">
                    Halaman <?= $p ?> dari <?= $halaman ?> • Total <?= $jumlah ?> kategori
                </div>
            </nav>
        <?php endif; ?>
    </div>
</div>

<!-- INIT SEARCH UNIVERSAL -->
<script>
    document.addEventListener("DOMContentLoaded", function() {
        initTableSearch({
            input: "search-category",
            body: "body-category",
            colspan: 4
        });
    });
</script>