<?php
$id = $_GET['id'];
$data = $db->getValue("SELECT * FROM categories WHERE id_category='$id'");
?>

<h4>Edit Kategori</h4>

<form method="POST" action="index.php?f=category&m=update" class="form-control">

    <input type="hidden" name="id" value="<?= $data['id_category']; ?>">

    <div class="mb-3">
        <label class="form-label">Nama Kategori</label>
        <input type="text" class="form-control" name="nama_category"
            value="<?= $data['nama_category']; ?>" required>
    </div>

    <div class="mb-3">
        <label class="form-label">Keterangan</label>
        <textarea class="form-control" name="keterangan"><?= $data['keterangan']; ?></textarea>
    </div>

    <button type="submit" name="update" class="btn btn-primary">Update</button>
    <a href="index.php?f=category&m=select" class="btn btn-secondary">Batal</a>

</form>