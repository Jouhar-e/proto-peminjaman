<?php

// ==== PAGINATION AMAN & CEPAT ====
$jumlah  = $db->getCount("SELECT * FROM vitems");

$banyak  = 10;
$halaman = ceil($jumlah / $banyak);

$p = isset($_GET['p']) && is_numeric($_GET['p']) ? (int)$_GET['p'] : 1;
$p = max(1, min($p, max($halaman, 1)));

$mulai = ($p - 1) * $banyak;

// ambil data
$sql = "SELECT * FROM vitems ORDER BY nama_item ASC LIMIT $mulai, $banyak";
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
                    <input type="text" id="search-item" class="form-control ps-5" placeholder="Cari item...">
                </div>
            </div>

            <!-- Info total -->
            <div class="col-md-5 text-md-end text-start">
                <span class="text-muted">
                    <i class="bi bi-info-circle me-1"></i>
                    Total <?= $jumlah ?> item
                </span>
            </div>

            <!-- Tombol tambah -->
            <div class="col-md-2 text-md-end text-start">
                <a href="?f=item&m=insert" class="btn btn-primary w-100 w-md-auto">
                    <i class="bi bi-plus-circle me-2"></i> Tambah Item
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
                        <th>Item</th>
                        <th width="12%">Gambar</th>
                        <th>Stok</th>
                        <th>Kategori</th>
                        <th width="12%" class="text-center">Aksi</th>
                    </tr>
                </thead>

                <tbody id="body-item">

                    <?php if (!empty($row)) : ?>
                        <?php foreach ($row as $key): ?>

                            <tr class="search-row"
                                data-search="<?= strtolower(
                                                    $key['nama_item'] . ' ' .
                                                        $key['kode_item'] . ' ' .
                                                        $key['nama_category']
                                                ) ?>">

                                <td><?= $no++ ?></td>

                                <!-- ITEM -->
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="me-3"><i class="bi bi-box fs-4 text-primary"></i></div>
                                        <div>
                                            <div class="fw-medium"><?= htmlspecialchars($key['nama_item']) ?></div>
                                            <small class="text-muted">Kode: <?= htmlspecialchars($key['kode_item']) ?></small>
                                        </div>
                                    </div>
                                </td>

                                <!-- GAMBAR -->
                                <td class="text-center">
                                    <?php if (!empty($key['img_path']) && file_exists("../uploads/" . $key['img_path'])): ?>
                                        <img src="../uploads/<?= htmlspecialchars($key['img_path']) ?>" class="img-thumbnail" style="width:60px; height:60px; object-fit:cover;">
                                    <?php else: ?>
                                        <span class="text-muted">-</span>
                                    <?php endif; ?>
                                </td>


                                <!-- STOK -->
                                <td>
                                    <?= htmlspecialchars($key['stok']) ?>
                                </td>

                                <!-- KATEGORI -->
                                <td>
                                    <?= htmlspecialchars($key['nama_category']) ?>
                                </td>

                                <!-- AKSI -->
                                <td class="text-center">
                                    <div class="btn-group btn-group-sm">

                                        <a href="?f=item&m=update&id=<?= $key['id_item'] ?>"
                                            class="btn btn-outline-warning">
                                            <i class="bi bi-pencil-square"></i>
                                        </a>

                                        <a href="../item/delete.php?id=<?= $key['id_item'] ?>"
                                            class="btn btn-outline-danger"
                                            onclick="return confirm('Yakin ingin menghapus item ini?')">
                                            <i class="bi bi-trash"></i>
                                        </a>

                                    </div>
                                </td>
                            </tr>

                        <?php endforeach ?>
                    <?php else: ?>

                        <tr>
                            <td colspan="7" class="text-center py-4">
                                <i class="bi bi-inbox display-6 text-muted"></i>
                                <h5 class="text-muted">Tidak ada data item</h5>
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
                        <a class="page-link" href="?f=item&m=select&p=<?= $p - 1 ?>">&laquo;</a>
                    </li>

                    <?php
                    $start = max(1, $p - 2);
                    $end   = min($halaman, $start + 4);
                    for ($i = $start; $i <= $end; $i++):
                    ?>
                        <li class="page-item <?= ($p == $i) ? 'active' : '' ?>">
                            <a class="page-link" href="?f=item&m=select&p=<?= $i ?>"><?= $i ?></a>
                        </li>
                    <?php endfor; ?>

                    <li class="page-item <?= ($p == $halaman) ? 'disabled' : '' ?>">
                        <a class="page-link" href="?f=item&m=select&p=<?= $p + 1 ?>">&raquo;</a>
                    </li>

                </ul>

                <div class="text-center text-muted small">
                    Halaman <?= $p ?> dari <?= $halaman ?> • Total <?= $jumlah ?> item
                </div>
            </nav>
        <?php endif; ?>

    </div>
</div>

<!-- INIT SEARCH ITEM -->
<script>
    document.addEventListener("DOMContentLoaded", function() {
        initTableSearch({
            input: "search-item",
            body: "body-item",
            colspan: 7
        });
    });
</script>