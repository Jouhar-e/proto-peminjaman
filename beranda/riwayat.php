<?php
$id_user = (int)$_SESSION['id_user'];

$p = isset($_GET['p']) && is_numeric($_GET['p']) ? (int)$_GET['p'] : 1;
$p = max(1, $p);

$limit  = 10;
$offset = ($p - 1) * $limit;

// hanya riwayat
$where = "
    WHERE id_user='$id_user'
    AND status IN ('selesai','ditolak')
";

// total
$total = $db->getCount("
    SELECT id_transaction
    FROM vdetail_transactions
    $where
");

$total_page = max(1, ceil($total / $limit));

// data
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
    <h4 class="fw-bold">Riwayat Peminjaman</h4>
    <p class="text-muted mb-0">
        Daftar peminjaman yang telah selesai atau ditolak
    </p>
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
                        <th width="130">Tgl Kembali</th>
                        <th width="120">Status</th>
                        <th width="180">Keterangan</th>
                    </tr>
                </thead>
                <tbody>

                    <?php if (!empty($data)): ?>
                        <?php foreach ($data as $row): ?>
                            <tr>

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
                                <td><?= $row['tanggal_kembali'] ?? '-' ?></td>

                                <!-- STATUS -->
                                <td>
                                    <span class="badge bg-<?=
                                                            $row['status'] === 'selesai'
                                                                ? 'success'
                                                                : 'dark'
                                                            ?>">
                                        <?= ucfirst($row['status']) ?>
                                    </span>
                                </td>

                                <!-- KETERANGAN -->
                                <td>
                                    <?php if ($row['status'] === 'ditolak'): ?>
                                        <span class="text-danger">
                                            <?= $row['keterangan'] ?? 'Ditolak oleh admin' ?>
                                        </span>
                                    <?php else: ?>
                                        <span class="text-muted">
                                            Peminjaman selesai
                                        </span>
                                    <?php endif; ?>
                                </td>

                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="6" class="text-center text-muted py-4">
                                Belum ada riwayat peminjaman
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
                                href="?f=beranda&m=riwayat&p=<?= $i ?>">
                                <?= $i ?>
                            </a>
                        </li>
                    <?php endfor; ?>

                </ul>
            </nav>
        <?php endif; ?>

    </div>
</div>