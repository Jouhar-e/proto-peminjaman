<?php
$id = $_GET['id'];

$user = $db->getData("SELECT * FROM users WHERE id_user = '$id'");
$user = $user[0];
?>

<h4>Edit User</h4>

<form method="POST"
    action="index.php?f=users&m=update"
    class="form-control">

    <input type="hidden" name="id_user" value="<?= $user['id_user'] ?>">

    <!-- USERNAME (READONLY) -->
    <div class="mb-3">
        <label class="form-label">Username</label>
        <input type="text" class="form-control"
            value="<?= htmlspecialchars($user['username']) ?>"
            readonly>
        <small class="text-muted">Username tidak bisa diubah</small>
    </div>

    <!-- NAMA -->
    <div class="mb-3">
        <label class="form-label">Nama Lengkap *</label>
        <input type="text" class="form-control"
            name="nama"
            value="<?= htmlspecialchars($user['nama']) ?>"
            required>
    </div>

    <!-- PASSWORD BARU -->
    <div class="mb-3">
        <label class="form-label">Password Baru</label>
        <input type="password" class="form-control" name="password">
        <small class="text-muted">
            Kosongkan jika tidak ingin mengganti password
        </small>
    </div>

    <!-- ROLE -->
    <div class="mb-3">
        <label class="form-label">Role</label>
        <select name="role" class="form-control">
            <option value="admin" <?= ($user['role'] == 'admin') ? 'selected' : '' ?>>Admin</option>
            <option value="user" <?= ($user['role'] == 'user') ? 'selected' : '' ?>>User</option>
        </select>
    </div>

    <!-- STATUS -->
    <div class="mb-3">
        <label class="form-label">Status</label>
        <select name="status" class="form-control">
            <option value="aktif" <?= ($user['status'] == 'aktif') ? 'selected' : '' ?>>Aktif</option>
            <option value="tidak_aktif" <?= ($user['status'] == 'tidak_aktif') ? 'selected' : '' ?>>Tidak Aktif</option>
        </select>
    </div>

    <!-- BUTTON -->
    <button type="submit" name="update" class="btn btn-primary">
        <i class="bi bi-save me-1"></i> Simpan Perubahan
    </button>

    <a href="index.php?f=users&m=select" class="btn btn-secondary">
        Batal
    </a>

</form>