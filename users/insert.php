<h4>Tambah User</h4>

<form method="POST"
    action="index.php?f=users&m=insert"
    class="form-control">

    <!-- USERNAME -->
    <div class="mb-3">
        <label class="form-label">Username *</label>
        <input type="text" class="form-control" name="username" required>
        <small class="text-muted">Username harus unik</small>
    </div>

    <!-- NAMA -->
    <div class="mb-3">
        <label class="form-label">Nama Lengkap *</label>
        <input type="text" class="form-control" name="nama" required>
    </div>

    <!-- PASSWORD -->
    <div class="mb-3">
        <label class="form-label">Password *</label>

        <div class="input-group">
            <input type="password"
                class="form-control"
                name="password"
                id="password"
                required>

            <button class="btn btn-outline-secondary"
                type="button"
                onclick="togglePassword()">
                <i class="bi bi-eye" id="icon-eye"></i>
            </button>
        </div>

    </div>


    <!-- ROLE -->
    <div class="mb-3">
        <label class="form-label">Role</label>
        <select name="role" class="form-control">
            <option value="admin">Admin</option>
            <option value="user">User</option>
        </select>
    </div>

    <!-- STATUS -->
    <div class="mb-3">
        <label class="form-label">Status</label>
        <select name="status" class="form-control">
            <option value="aktif">Aktif</option>
            <option value="tidak_aktif">Tidak Aktif</option>
        </select>
    </div>

    <!-- BUTTON -->
    <button type="submit" name="simpan" class="btn btn-primary">
        <i class="bi bi-save me-1"></i> Simpan
    </button>

    <a href="index.php?f=users&m=select" class="btn btn-secondary">
        Batal
    </a>

</form>

<script>
    function togglePassword() {
        const input = document.getElementById("password");
        const icon = document.getElementById("icon-eye");

        if (input.type === "password") {
            input.type = "text";
            icon.classList.remove("bi-eye");
            icon.classList.add("bi-eye-slash");
        } else {
            input.type = "password";
            icon.classList.remove("bi-eye-slash");
            icon.classList.add("bi-eye");
        }
    }
</script>