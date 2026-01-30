<?php
// pastikan sudah login
if (!isset($_SESSION['login'])) {
    header("Location: ../login.php");
    exit;
}

$id = $_SESSION['id_user'];

// ambil data user dari database
$user = $db->getData("SELECT * FROM users WHERE id_user='$id' LIMIT 1");
$user = $user[0];
?>

<div class="container-fluid">

    <div class="mb-4">
        <h3 class="fw-bold">Profil Saya</h3>
        <p class="text-muted mb-0">Kelola informasi akun anda</p>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-body">

            <form method="POST" action="index.php?f=users&m=profile_update">

                <input type="hidden" name="id_user" value="<?= $user['id_user'] ?>">

                <!-- USERNAME -->
                <div class="mb-3">
                    <label class="form-label">Username</label>
                    <input type="text"
                        class="form-control"
                        name="username"
                        value="<?= htmlspecialchars($user['username']) ?>"
                        required>
                </div>

                <!-- NAMA -->
                <div class="mb-3">
                    <label class="form-label">Nama Lengkap</label>
                    <input type="text"
                        class="form-control"
                        name="nama"
                        value="<?= htmlspecialchars($user['nama']) ?>"
                        required>
                </div>

                <!-- ROLE -->
                <div class="mb-3">
                    <label class="form-label">Role</label>
                    <select class="form-control">
                        <option value="admin" <?= ($user['role'] == 'admin') ? 'selected' : '' ?>>Admin</option>
                        <option value="user" <?= ($user['role'] == 'user')  ? 'selected' : '' ?>>User</option>
                    </select>
                </div>

                <hr>

                <!-- PASSWORD BARU -->
                <div class="mb-3">
                    <label class="form-label">Password Baru</label>

                    <div class="input-group">
                        <input type="password"
                            class="form-control"
                            name="password"
                            id="password"
                            placeholder="Kosongkan jika tidak ingin mengganti">

                        <button class="btn btn-outline-secondary"
                            type="button"
                            onclick="togglePassword()">
                            <i class="bi bi-eye" id="icon-eye"></i>
                        </button>
                    </div>

                    <small class="text-muted">
                        Kosongkan jika tidak ingin mengganti password
                    </small>
                </div>

                <!-- BUTTON -->
                <button type="submit" name="update_profile" class="btn btn-primary">
                    <i class="bi bi-save me-1"></i> Simpan Perubahan
                </button>

            </form>

        </div>
    </div>

</div>

<script>
    function togglePassword() {
        const input = document.getElementById("password");
        const icon = document.getElementById("icon-eye");

        if (input.type === "password") {
            input.type = "text";
            icon.classList.replace("bi-eye", "bi-eye-slash");
        } else {
            input.type = "password";
            icon.classList.replace("bi-eye-slash", "bi-eye");
        }
    }
</script>