<?php
// ==== PAGINATION ====
$banyak  = 20;

// hitung total item
$jumlah  = $db->getCount("SELECT * FROM vitems");
$halaman = ceil($jumlah / $banyak);

// halaman aktif
$p = isset($_GET['p']) && is_numeric($_GET['p']) ? (int)$_GET['p'] : 1;
$p = max(1, min($p, max($halaman, 1)));

$mulai = ($p - 1) * $banyak;

// ambil data per halaman
$sql = "SELECT * FROM vitems ORDER BY nama_item ASC LIMIT $mulai, $banyak";
$items = $db->getData($sql);
?>


<div class="mb-4">
    <h3>Halo, <?= htmlspecialchars($_SESSION['nama']) ?> 👋</h3>
    <p class="text-muted">Selamat datang di Sistem Peminjaman Barang</p>
</div>



<div class="mb-4">
    <h4 class="fw-bold">Daftar Barang</h4>
    <p class="text-muted mb-0">Barang yang tersedia untuk dipinjam</p>
</div>

<!-- SEARCH -->
<div class="card mb-4">
    <div class="card-body">
        <div class="position-relative">
            <i class="bi bi-search position-absolute top-50 start-0 translate-middle-y ms-3 text-muted"></i>
            <input type="text"
                id="search-item"
                class="form-control ps-5"
                placeholder="Cari barang...">
        </div>
    </div>
</div>

<div class="row g-4" id="body-item">

    <?php if (!empty($items)): ?>
        <?php foreach ($items as $item): ?>

            <div class="col-md-3 col-sm-6 search-row"
                data-search="<?= strtolower(
                                    $item['nama_item'] . ' ' .
                                        $item['kode_item'] . ' ' .
                                        $item['nama_category']
                                ) ?>">

                <div class="card h-100 shadow-sm">

                    <!-- GAMBAR -->
                    <div class="ratio ratio-4x3 rounded-top overflow-hidden bg-light">
                        <?php if (!empty($item['img_path']) && file_exists("uploads/" . $item['img_path'])): ?>
                            <img src="uploads/<?= htmlspecialchars($item['img_path']) ?>"
                                class="w-100 h-100 object-fit-cover"
                                alt="<?= htmlspecialchars($item['nama_item']) ?>">
                        <?php else: ?>
                            <div class="d-flex align-items-center justify-content-center text-muted fs-1">
                                <i class="bi bi-image"></i>
                            </div>
                        <?php endif; ?>
                    </div>


                    <div class="card-body d-flex flex-column">

                        <!-- NAMA ITEM -->
                        <h6 class="fw-bold mb-1">
                            <?= htmlspecialchars($item['nama_item']) ?>
                        </h6>

                        <small class="text-muted mb-2">
                            <?= htmlspecialchars($item['kode_item']) ?>
                        </small>

                        <!-- INFO -->
                        <div class="mb-2">
                            <span class="badge bg-secondary">
                                <?= htmlspecialchars($item['nama_category']) ?>
                            </span>
                        </div>

                        <!-- STOK -->
                        <div class="mb-3">
                            <?php if ($item['stok'] > 0): ?>
                                <span class="badge bg-success">
                                    Stok: <?= $item['stok'] ?>
                                </span>
                            <?php else: ?>
                                <span class="badge bg-danger">
                                    Stok Habis
                                </span>
                            <?php endif; ?>
                        </div>

                        <!-- BUTTON -->
                        <div class="mt-auto">
                            <?php if ($item['stok'] > 0): ?>
                                <form method="POST" action="beranda/cart_action.php">
                                    <input type="hidden" name="id_item" value="<?= $item['id_item'] ?>">
                                    <button type="submit" name="add"
                                        class="btn btn-primary w-100 btn-sm">
                                        <i class="bi bi-cart-plus me-1"></i> Tambah
                                    </button>
                                </form>
                            <?php else: ?>
                                <button class="btn btn-secondary w-100 btn-sm" disabled>
                                    Tidak tersedia
                                </button>
                            <?php endif; ?>
                        </div>

                    </div>
                </div>
            </div>

        <?php endforeach; ?>
    <?php else: ?>

        <div class="col-12 text-center text-muted py-5">
            <i class="bi bi-inbox fs-1 mb-3 d-block"></i>
            Tidak ada barang tersedia
        </div>

    <?php endif; ?>

</div>

<?php if ($halaman > 1): ?>
    <nav class="mt-4">
        <ul class="pagination justify-content-center">

            <!-- PREV -->
            <li class="page-item <?= ($p == 1) ? 'disabled' : '' ?>">
                <a class="page-link" href="?f=beranda&m=items&p=<?= $p - 1 ?>">
                    &laquo;
                </a>
            </li>

            <?php
            $start = max(1, $p - 2);
            $end   = min($halaman, $start + 4);

            for ($i = $start; $i <= $end; $i++):
            ?>
                <li class="page-item <?= ($p == $i) ? 'active' : '' ?>">
                    <a class="page-link" href="?f=beranda&m=items&p=<?= $i ?>">
                        <?= $i ?>
                    </a>
                </li>
            <?php endfor; ?>

            <!-- NEXT -->
            <li class="page-item <?= ($p == $halaman) ? 'disabled' : '' ?>">
                <a class="page-link" href="?f=beranda&m=items&p=<?= $p + 1 ?>">
                    &raquo;
                </a>
            </li>

        </ul>

        <div class="text-center text-muted small">
            Halaman <?= $p ?> dari <?= $halaman ?> • Total <?= $jumlah ?> item
        </div>
    </nav>
<?php endif; ?>

<!-- SEARCH SCRIPT -->
<script>
    document.addEventListener("DOMContentLoaded", function() {
        initTableSearch({
            input: "search-item",
            body: "body-item",
            colspan: 5
        });
    });
</script>