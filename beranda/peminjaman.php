<?php
// =======================
// SETUP
// =======================
$id_user = (int)$_SESSION['id_user'];

$status = $_GET['status'] ?? '';
$p      = isset($_GET['p']) && is_numeric($_GET['p']) ? (int)$_GET['p'] : 1;
$p      = max(1, $p);

$limit  = 10;
$offset = ($p - 1) * $limit;

// =======================
// WHERE
// =======================
$where = "WHERE id_user='$id_user'";
if ($status !== '') {
    $where .= " AND status='$status'";
}

// =======================
// TOTAL DATA
// =======================
$total = $db->getCount("
    SELECT id_transaction
    FROM vdetail_transactions
    $where
");

$total_page = max(1, ceil($total / $limit));

// =======================
// DATA
// =======================
$data = $db->getData("
    SELECT *
    FROM vdetail_transactions
    $where
    ORDER BY tanggal_pengajuan DESC
    LIMIT $offset, $limit
");
?>

<!-- =======================
     JUDUL
======================= -->
<div class="mb-4">
    <h4 class="fw-bold">Peminjaman Saya</h4>
    <p class="text-muted mb-0">
        Riwayat pengajuan, peminjaman, dan pengembalian barang
    </p>
</div>

<!-- =======================
     FILTER STATUS
======================= -->
<div class="mb-3">
    <?php
    $statuses = [
        '' => 'Semua',
        'pengajuan' => 'Pengajuan',
        'dipinjam' => 'Dipinjam',
        'dikembalikan' => 'Dikembalikan',
        'selesai' => 'Selesai',
        'ditolak' => 'Ditolak'
    ];
    ?>

    <?php foreach ($statuses as $key => $label): ?>
        <a href="?f=beranda&m=peminjaman<?= $key ? "&status=$key" : '' ?>"
            class="btn btn-sm <?= ($status === $key) ? 'btn-primary' : 'btn-outline-secondary' ?>">
            <?= $label ?>
        </a>
    <?php endforeach; ?>
</div>

<!-- =======================
     SEARCH
======================= -->
<div class="card mb-3">
    <div class="card-body">
        <div class="position-relative">
            <i class="bi bi-search position-absolute top-50 start-0 translate-middle-y ms-3 text-muted"></i>
            <input type="text"
                id="search-loan"
                class="form-control ps-5"
                placeholder="Cari item / kode / status...">
        </div>
    </div>
</div>

<!-- =======================
     TABEL
======================= -->
<div class="card">
    <div class="card-body">
        <div class="table-responsive">

            <table class="table align-middle">
                <thead>
                    <tr>
                        <th>Item</th>
                        <th width="90">Jumlah</th>
                        <th width="120">Tgl Pinjam</th>
                        <th width="130">Jatuh Tempo</th>
                        <th width="120">Status</th>
                        <th width="160">Aksi</th>
                    </tr>
                </thead>

                <tbody id="body-loan">

                    <?php if (!empty($data)): ?>
                        <?php foreach ($data as $row): ?>
                            <tr class="search-row"
                                data-search="<?= strtolower(
                                                    $row['nama_item'] . ' ' .
                                                        $row['kode_item'] . ' ' .
                                                        $row['status']
                                                ) ?>">

                                <!-- ITEM -->
                                <td>
                                    <div class="fw-medium">
                                        <?= htmlspecialchars($row['nama_item']) ?>
                                    </div>
                                    <small class="text-muted">
                                        <?= htmlspecialchars($row['kode_item']) ?>
                                    </small>
                                </td>

                                <!-- JUMLAH -->
                                <td><?= $row['jumlah'] ?></td>

                                <!-- TANGGAL -->
                                <td><?= $row['tanggal_pinjam'] ?? '-' ?></td>
                                <td><?= $row['tanggal_jatuh_tempo'] ?? '-' ?></td>

                                <!-- STATUS -->
                                <td>
                                    <span class="badge bg-<?=
                                                            match ($row['status']) {
                                                                'pengajuan' => 'warning',
                                                                'dipinjam' => 'primary',
                                                                'pengajuan_kembali' => 'danger',
                                                                'dikembalikan' => 'info',
                                                                'selesai' => 'success',
                                                                'ditolak' => 'dark',
                                                                default => 'secondary'
                                                            }
                                                            ?>">
                                        <?= ucfirst(str_replace('_', ' ', $row['status'])) ?>
                                    </span>
                                </td>

                                <!-- AKSI -->
                                <td>
                                    <?php if ($row['status'] === 'dipinjam'): ?>
                                        <a href="beranda/kembalikan.php?id=<?= $row['id_transaction'] ?>"
                                            class="btn btn-outline-danger btn-sm"
                                            onclick="return confirm('Ajukan pengembalian barang ini?')">
                                            Ajukan Kembali
                                        </a>

                                    <?php elseif ($row['status'] === 'pengajuan'): ?>
                                        <span class="text-muted">Menunggu persetujuan</span>

                                    <?php elseif ($row['status'] === 'pengajuan_kembali'): ?>
                                        <span class="text-muted">Menunggu konfirmasi</span>

                                    <?php elseif ($row['status'] === 'ditolak'): ?>
                                        <span class="text-danger">Ditolak Admin</span>

                                    <?php else: ?>
                                        <span class="text-muted">-</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="6" class="text-center text-muted py-4">
                                Tidak ada data peminjaman
                            </td>
                        </tr>
                    <?php endif; ?>

                </tbody>
            </table>

        </div>

        <!-- =======================
             PAGINATION
        ======================= -->
        <?php if ($total_page > 1): ?>
            <nav class="mt-3">
                <ul class="pagination justify-content-center">
                    <?php for ($i = 1; $i <= $total_page; $i++): ?>
                        <li class="page-item <?= ($i === $p) ? 'active' : '' ?>">
                            <a class="page-link"
                                href="?f=beranda&m=peminjaman<?= $status ? "&status=$status" : '' ?>&p=<?= $i ?>">
                                <?= $i ?>
                            </a>
                        </li>
                    <?php endfor; ?>
                </ul>
            </nav>
        <?php endif; ?>

    </div>
</div>

<!-- =======================
     INIT SEARCH (JS)
======================= -->
<script>
    document.addEventListener("DOMContentLoaded", function() {
        initTableSearch({
            input: "search-loan",
            body: "body-loan",
            colspan: 6
        });
    });
</script>