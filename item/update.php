<?php
$id = $_GET['id'];

// ambil data item lama
$item = $db->getData("SELECT * FROM items WHERE id_item = '$id'");
$item = $item[0];

// ambil kategori
$cat = $db->getData("SELECT * FROM categories ORDER BY nama_category ASC");
?>

<h4>Edit Item</h4>

<form method="POST"
    action="index.php?f=item&m=update"
    class="form-control"
    enctype="multipart/form-data">

    <input type="hidden" name="id_item" value="<?= $item['id_item'] ?>">
    <input type="hidden" name="gambar_lama" value="<?= $item['img_path'] ?>">

    <!-- NAMA ITEM -->
    <div class="mb-3">
        <label class="form-label">Nama Item *</label>
        <input type="text" class="form-control" name="nama_item"
            value="<?= htmlspecialchars($item['nama_item']) ?>" required>
    </div>

    <!-- KODE ITEM -->
    <div class="mb-3">
        <label class="form-label">Kode Item *</label>
        <input type="text" disabled class="form-control" name="kode_item"
            value="<?= htmlspecialchars($item['kode_item']) ?>" required>
    </div>

    <!-- KATEGORI -->
    <div class="mb-3">
        <label class="form-label">Kategori *</label>
        <select name="id_category" class="form-control" required>
            <option value="">-- Pilih Kategori --</option>
            <?php foreach ($cat as $c): ?>
                <option value="<?= $c['id_category'] ?>"
                    <?= ($c['id_category'] == $item['id_category']) ? 'selected' : '' ?>>
                    <?= htmlspecialchars($c['nama_category']) ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>

    <!-- STOK -->
    <div class="mb-3">
        <label class="form-label">Stok *</label>
        <input type="number" class="form-control" name="stok"
            value="<?= htmlspecialchars($item['stok']) ?>" min="0" required>
    </div>

    <!-- GAMBAR LAMA -->
    <div class="mb-3">
        <label class="form-label">Gambar Saat Ini</label><br>
        <?php if (!empty($item['img_path']) && file_exists("../uploads/" . $item['img_path'])): ?>
            <img src="../uploads/<?= htmlspecialchars($item['img_path']) ?>"
                class="img-thumbnail mb-2"
                style="width:100px; height:100px; object-fit:cover;">
        <?php else: ?>
            <span class="text-muted">Tidak ada gambar</span>
        <?php endif; ?>
    </div>

    <!-- GAMBAR BARU -->
    <div class="mb-3">
        <label class="form-label">Ganti Gambar (opsional)</label>
        <input type="file" class="form-control" name="gambar" accept="image/*">
        <small class="text-muted">Kosongkan jika tidak ingin mengganti gambar</small>
    </div>

    <!-- BUTTON -->
    <button type="submit" name="update" class="btn btn-primary">
        <i class="bi bi-save me-1"></i> Simpan Perubahan
    </button>

    <a href="index.php?f=item&m=select" class="btn btn-secondary">
        Batal
    </a>

</form>