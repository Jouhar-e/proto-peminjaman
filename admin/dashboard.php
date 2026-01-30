<?php
// =======================
// STATISTIK DASHBOARD
// =======================

// Peminjaman aktif
$aktif = $db->getCount("
    SELECT DISTINCT id_transaction
    FROM vdetail_transactions
    WHERE status = 'dipinjam'
");

// Menunggu persetujuan
$pengajuan = $db->getCount("
    SELECT DISTINCT id_transaction
    FROM vdetail_transactions
    WHERE status = 'pengajuan'
");

// Terlambat (dipinjam & lewat jatuh tempo)
$terlambat = $db->getCount("
    SELECT DISTINCT id_transaction
    FROM vdetail_transactions
    WHERE status='dipinjam'
      AND tanggal_jatuh_tempo < CURDATE()
");

// Barang tersedia
$stok = $db->getValue("
    SELECT SUM(stok) AS total
    FROM items
");
$barang_tersedia = (int)($stok['total'] ?? 0);

// =======================
// PEMINJAMAN AKTIF (LIMIT 5)
// =======================
$peminjamanAktif = $db->getData("
    SELECT *
    FROM vdetail_transactions
    WHERE status='dipinjam'
    ORDER BY tanggal_jatuh_tempo ASC
    LIMIT 5
");
?>

<!-- =======================
     STATISTIK
======================= -->
<div class="row mb-4">

    <div class="col-md-3">
        <div class="card shadow-sm">
            <div class="card-body">
                <h6 class="text-muted">Peminjaman Aktif</h6>
                <h3><?= $aktif ?></h3>
                <a href="?f=loads&m=select&status=dipinjam"
                    class="btn btn-sm btn-outline-primary w-100">
                    Lihat Detail
                </a>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card shadow-sm">
            <div class="card-body">
                <h6 class="text-muted">Menunggu Persetujuan</h6>
                <h3><?= $pengajuan ?></h3>
                <a href="?f=loads&m=select&status=pengajuan"
                    class="btn btn-sm btn-warning w-100">
                    Tinjau
                </a>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card shadow-sm">
            <div class="card-body">
                <h6 class="text-muted">Terlambat</h6>
                <h3 class="text-danger"><?= $terlambat ?></h3>
                <a href="?f=loads&m=select&status=dipinjam"
                    class="btn btn-sm btn-danger w-100">
                    Periksa
                </a>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card shadow-sm">
            <div class="card-body">
                <h6 class="text-muted">Barang Tersedia</h6>
                <h3><?= $barang_tersedia ?></h3>
                <a href="?f=item&m=select"
                    class="btn btn-sm btn-outline-success w-100">
                    Kelola Barang
                </a>
            </div>
        </div>
    </div>

</div>

<!-- =======================
     PEMINJAMAN AKTIF
======================= -->
<div class="card">
    <div class="card-body">

        <div class="d-flex justify-content-between align-items-center mb-3">
            <h5 class="mb-0">Peminjaman Aktif</h5>
            <a href="?f=loads&m=select&status=dipinjam"
                class="btn btn-sm btn-outline-primary">
                Lihat Semua
            </a>
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th>Barang</th>
                        <th>Peminjam</th>
                        <th>Tgl Pinjam</th>
                        <th>Jatuh Tempo</th>
                        <th>Status</th>
                        <th width="120">Aksi</th>
                    </tr>
                </thead>
                <tbody>

                    <?php if (!empty($peminjamanAktif)): ?>
                        <?php foreach ($peminjamanAktif as $row): ?>
                            <tr>

                                <!-- ITEM -->
                                <td>
                                    <div class="fw-medium">
                                        <?= htmlspecialchars($row['nama_item']) ?>
                                    </div>
                                    <small class="text-muted">
                                        <?= $row['kode_item'] ?>
                                    </small>
                                </td>

                                <!-- USER -->
                                <td>
                                    <div class="fw-medium">
                                        <?= htmlspecialchars($row['nama_user']) ?>
                                    </div>
                                    <small class="text-muted">
                                        <?= $row['username'] ?>
                                    </small>
                                </td>

                                <!-- TANGGAL -->
                                <td><?= $row['tanggal_pinjam'] ?></td>

                                <td>
                                    <span class="<?=
                                                    ($row['tanggal_jatuh_tempo'] < date('Y-m-d'))
                                                        ? 'text-danger fw-bold'
                                                        : '' ?>">
                                        <?= $row['tanggal_jatuh_tempo'] ?>
                                    </span>
                                </td>

                                <!-- STATUS -->
                                <td>
                                    <span class="badge bg-primary">
                                        Dipinjam
                                    </span>
                                </td>

                                <!-- AKSI -->
                                <td>
                                    <a href="?f=loads&m=select&status=dipinjam"
                                        class="btn btn-sm btn-outline-secondary">
                                        Detail
                                    </a>
                                </td>

                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="6"
                                class="text-center text-muted py-4">
                                Tidak ada peminjaman aktif
                            </td>
                        </tr>
                    <?php endif; ?>

                </tbody>
            </table>
        </div>

    </div>
</div>