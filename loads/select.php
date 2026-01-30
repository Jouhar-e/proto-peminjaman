<?php
// =======================
// SETUP
// =======================
$status = $_GET['status'] ?? 'pengajuan';

$p = isset($_GET['p']) && is_numeric($_GET['p']) ? (int)$_GET['p'] : 1;
$p = max(1, $p);

$limit  = 10;
$offset = ($p - 1) * $limit;

// =======================
// WHERE
// =======================
$where = "";
if ($status !== '') {
    $where = "WHERE status='$status'";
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
    <h4 class="fw-bold">Data Peminjaman</h4>
    <p class="text-muted mb-0">
        Kelola pengajuan, peminjaman, dan pengembalian barang
    </p>
</div>

<!-- =======================
     FILTER STATUS
======================= -->
<div class="mb-3">
    <?php
    $statuses = [
        'pengajuan',
        'dipinjam',
        'dikembalikan',
        'selesai',
        'ditolak'
    ];
    ?>
    <?php foreach ($statuses as $s): ?>
        <a href="?f=loads&m=select&status=<?= $s ?>"
            class="btn btn-sm <?= ($status === $s) ? 'btn-primary' : 'btn-outline-secondary' ?>">
            <?= ucfirst($s) ?>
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
                placeholder="Cari peminjam / item / status...">
        </div>
    </div>
</div>

<!-- =======================
     TABEL
======================= -->
<div class="card">
    <div class="card-body">
        <div class="table-responsive">

            <table class="table align-middle table-hover">
                <thead>
                    <tr>
                        <th>Peminjam</th>
                        <th>Item</th>
                        <th width="80">Jumlah</th>
                        <th width="140">Tgl Pengajuan</th>
                        <th width="120">Status</th>
                        <th width="220" class="text-center">Aksi</th>
                    </tr>
                </thead>

                <tbody id="body-loan">

                    <?php if (!empty($data)): ?>
                        <?php foreach ($data as $row): ?>
                            <tr class="search-row"
                                data-search="<?= strtolower(
                                                    $row['nama_user'] . ' ' .
                                                        $row['username'] . ' ' .
                                                        $row['nama_item'] . ' ' .
                                                        $row['nama_category'] . ' ' .
                                                        $row['status']
                                                ) ?>">

                                <!-- PEMINJAM -->
                                <td>
                                    <div class="fw-medium"><?= htmlspecialchars($row['nama_user']) ?></div>
                                    <small class="text-muted"><?= htmlspecialchars($row['username']) ?></small>
                                </td>

                                <!-- ITEM -->
                                <td>
                                    <div class="fw-medium"><?= htmlspecialchars($row['nama_item']) ?></div>
                                    <small class="text-muted"><?= htmlspecialchars($row['nama_category']) ?></small>
                                </td>

                                <!-- JUMLAH -->
                                <td><?= $row['jumlah'] ?></td>

                                <!-- TANGGAL -->
                                <td><?= $row['tanggal_pengajuan'] ?></td>

                                <!-- STATUS -->
                                <td>
                                    <span class="badge bg-<?=
                                                            match ($row['status']) {
                                                                'pengajuan'    => 'warning',
                                                                'dipinjam'     => 'primary',
                                                                'dikembalikan' => 'info',
                                                                'selesai'      => 'success',
                                                                'ditolak'      => 'danger',
                                                                default        => 'secondary'
                                                            }
                                                            ?>">
                                        <?= ucfirst(str_replace('_', ' ', $row['status'])) ?>
                                    </span>
                                </td>

                                <!-- AKSI -->
                                <td class="text-center">

                                    <?php if ($row['status'] === 'pengajuan'): ?>

                                        <a href="../loads/approve.php?id=<?= $row['id_transaction'] ?>"
                                            class="btn btn-success btn-sm"
                                            onclick="return confirm('Setujui peminjaman ini?')">
                                            <i class="bi bi-check-circle"></i> Setujui
                                        </a>

                                        <a href="../loads/reject.php?id=<?= $row['id_transaction'] ?>"
                                            class="btn btn-danger btn-sm"
                                            onclick="return confirm('Tolak peminjaman ini?')">
                                            <i class="bi bi-x-circle"></i> Tolak
                                        </a>

                                    <?php elseif ($row['status'] === 'dikembalikan'): ?>

                                        <a href="../loads/finish.php?id=<?= $row['id_transaction'] ?>"
                                            class="btn btn-primary btn-sm"
                                            onclick="return confirm('Tandai transaksi ini selesai?')">
                                            <i class="bi bi-check2-all"></i> Selesai
                                        </a>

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
                                href="?f=loads&m=select&status=<?= $status ?>&p=<?= $i ?>">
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
     INIT SEARCH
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