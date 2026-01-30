<h4>Tambah Kategori</h4>

<form method="POST" action="index.php?f=category&m=insert" class="form-control">

    <div class="mb-3">
        <label class="form-label">Nama Kategori *</label>
        <input type="text" class="form-control" name="nama_category" required>
    </div>

    <div class="mb-3">
        <label class="form-label">Keterangan</label>
        <textarea class="form-control" name="keterangan"></textarea>
    </div>

    <button type="submit" name="simpan" class="btn btn-primary">Simpan</button>
    <a href="index.php?f=category&m=select" class="btn btn-secondary">Batal</a>

</form>