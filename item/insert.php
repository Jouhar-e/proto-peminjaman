<h4>Tambah Item</h4>

<form method="POST"
    action="index.php?f=item&m=insert"
    class="form-control"
    enctype="multipart/form-data">

    <!-- NAMA ITEM -->
    <div class="mb-3">
        <label class="form-label">Nama Item *</label>
        <input type="text" class="form-control" name="nama_item" required>
    </div>

    <!-- KATEGORI -->
    <div class="mb-3">
        <label class="form-label">Kategori *</label>
        <select name="id_category" class="form-control" required>
            <option value="">-- Pilih Kategori --</option>
            <?php
            $cat = $db->getData("SELECT * FROM categories ORDER BY nama_category ASC");
            foreach ($cat as $c):
            ?>
                <option value="<?= $c['id_category'] ?>">
                    <?= htmlspecialchars($c['nama_category']) ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>

    <!-- STOK -->
    <div class="mb-3">
        <label class="form-label">Stok *</label>
        <input type="number" class="form-control" name="stok" min="0" required>
    </div>

    <!-- GAMBAR -->
    <div class="mb-3">
        <label class="form-label">Gambar Item</label>
        <input type="file" class="form-control" name="gambar" accept="image/*">
        <small class="text-muted">Format: JPG, PNG. Maks 2MB.</small>
    </div>

    <!-- BUTTON -->
    <button type="submit" name="simpan" class="btn btn-primary">
        <i class="bi bi-save me-1"></i> Simpan
    </button>

    <a href="index.php?f=item&m=select" class="btn btn-secondary">
        Batal
    </a>

</form>