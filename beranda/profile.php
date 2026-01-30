<?php
if (!isset($_SESSION['login'])) {
    header("Location: ../login.php");
    exit;
}

$id = (int)$_SESSION['id_user'];
$user = $db->getValue("SELECT * FROM users WHERE id_user='$id'");
?>

<div class="container-fluid">

    <div class="mb-4">
        <h4 class="fw-bold">Profil Saya</h4>
        <p class="text-muted mb-0">Perbarui informasi akun anda</p>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">

            <form method="POST" action="?f=beranda&m=profile_update">

                <input type="hidden" name="id_user" value="<?= $user['id_user'] ?>">

                <!-- USERNAME -->
                <div class="mb-3">
                    <label class="form-label">Username</label>
                    <input type="text"
                        name="username"
                        class="form-control"
                        value="<?= htmlspecialchars($user['username']) ?>"
                        required>
                </div>

                <!-- NAMA -->
                <div class="mb-3">
                    <label class="form-label">Nama Lengkap</label>
                    <input type="text"
                        name="nama"
                        class="form-control"
                        value="<?= htmlspecialchars($user['nama']) ?>"
                        required>
                </div>

                <!-- ROLE -->
                <div class="mb-3">
                    <label class="form-label">Role</label>
                    <select class="form-control" disabled>
                        <option selected><?= ucfirst($user['role']) ?></option>
                    </select>
                </div>

                <!-- STATUS -->
                <div class="mb-3">
                    <label class="form-label">Status Akun</label>
                    <select class="form-control" disabled>
                        <option selected><?= ucfirst($user['status']) ?></option>
                    </select>
                </div>

                <hr>

                <!-- PASSWORD -->
                <div class="mb-3">
                    <label class="form-label">Password Baru</label>

                    <div class="input-group">
                        <input type="password"
                            name="password"
                            id="password"
                            class="form-control"
                            placeholder="Kosongkan jika tidak diganti">

                        <button class="btn btn-outline-secondary"
                            type="button"
                            onclick="togglePassword()">
                            <i class="bi bi-eye" id="icon-eye"></i>
                        </button>
                    </div>

                    <small class="text-muted">
                        Minimal 6 karakter
                    </small>
                </div>

                <!-- BUTTON -->
                <button type="submit"
                    name="update_profile"
                    class="btn btn-primary">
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