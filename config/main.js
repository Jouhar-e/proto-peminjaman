// Sidebar toggle untuk responsif
document.addEventListener("DOMContentLoaded", function () {
  const sidebar = document.getElementById("sidebar");
  const openSidebarBtn = document.getElementById("openSidebar");
  const closeSidebarBtn = document.getElementById("closeSidebar");
  const overlay = document.querySelector(".overlay");

  // Buka sidebar di mobile
  if (openSidebarBtn) {
    openSidebarBtn.addEventListener("click", function () {
      sidebar.classList.add("show");
      overlay.classList.add("show");
    });
  }

  // Tutup sidebar di mobile
  if (closeSidebarBtn) {
    closeSidebarBtn.addEventListener("click", function () {
      sidebar.classList.remove("show");
      overlay.classList.remove("show");
    });
  }

  // Tutup sidebar ketika overlay diklik
  if (overlay) {
    overlay.addEventListener("click", function () {
      sidebar.classList.remove("show");
      overlay.classList.remove("show");
    });
  }
});

// Fungsi untuk inisialisasi dashboard
function initDashboard() {
  // Update tanggal pada form modal jika ada
  const loanDateInput = document.getElementById("loanDate");
  const dueDateInput = document.getElementById("dueDate");

  if (loanDateInput && dueDateInput) {
    const today = new Date();
    const nextWeek = new Date(today);
    nextWeek.setDate(nextWeek.getDate() + 7);

    loanDateInput.value = today.toISOString().split("T")[0];
    dueDateInput.value = nextWeek.toISOString().split("T")[0];
  }

  // Simulasi notifikasi baru (dapat dihapus jika tidak perlu)
  setTimeout(function () {
    const notificationBadge = document.querySelector(".navbar-custom .badge");
    if (notificationBadge) {
      notificationBadge.textContent = "9";
    }

    // Tambah peminjaman aktif
    const activeLoansCount = document.querySelector(
      ".stat-card.active-loans h3",
    );
    if (activeLoansCount) {
      let currentCount = parseInt(activeLoansCount.textContent);
      activeLoansCount.textContent = currentCount + 1;
    }

    // Update progress bar
    const progressBar = document.querySelector(".loan-progress-bar");
    if (progressBar) {
      progressBar.style.width = "68%";
    }

    // Update badge keterlambatan
    const overdueCount = document.querySelector(".stat-card.overdue-loans h3");
    if (overdueCount) {
      overdueCount.textContent = "8";
    }
  }, 5000);

  // Fungsi untuk menangani aksi cepat
  document.querySelectorAll(".quick-actions .btn").forEach((button) => {
    button.addEventListener("click", function () {
      const actionText = this.querySelector("span").textContent;
      alert(`Aksi "${actionText}" akan diproses.`);
    });
  });

  // Fungsi untuk tombol aksi pada tabel
  document.querySelectorAll(".table .btn-outline-success").forEach((button) => {
    button.addEventListener("click", function () {
      const itemName =
        this.closest("tr").querySelector(".fw-medium").textContent;
      alert(`Proses pengembalian untuk "${itemName}" akan dilakukan.`);
    });
  });

  document.querySelectorAll(".table .btn-outline-primary").forEach((button) => {
    button.addEventListener("click", function () {
      const itemName =
        this.closest("tr").querySelector(".fw-medium").textContent;
      alert(`Perpanjangan peminjaman untuk "${itemName}" akan diproses.`);
    });
  });

  document.querySelectorAll(".table .btn-outline-danger").forEach((button) => {
    button.addEventListener("click", function () {
      const itemName =
        this.closest("tr").querySelector(".fw-medium").textContent;
      alert(`Pengingat untuk "${itemName}" akan dikirim ke peminjam.`);
    });
  });
}

// Panggil initDashboard ketika halaman siap
if (document.readyState === "loading") {
  document.addEventListener("DOMContentLoaded", initDashboard);
} else {
  initDashboard();
}

// Fungsi untuk search
function initTableSearch(config) {
  const input = document.getElementById(config.input);
  const body = document.getElementById(config.body);
  const colspan = config.colspan || 5;

  if (!input || !body) return;

  const rows = Array.from(body.querySelectorAll(".search-row"));

  input.addEventListener("input", function () {
    const keyword = this.value.toLowerCase().trim();
    let visibleCount = 0;

    rows.forEach((row) => {
      const text = (row.dataset.search || "").toLowerCase();

      const match = keyword === "" || text.includes(keyword);

      row.style.display = match ? "" : "none";
      if (match) visibleCount++;
    });

    // hapus pesan lama
    const old = document.getElementById("noResultRow");
    if (old) old.remove();

    // tampilkan pesan jika tidak ada hasil
    if (visibleCount === 0 && keyword !== "") {
      const tr = document.createElement("tr");
      tr.id = "noResultRow";
      tr.innerHTML = `
        <td colspan="${colspan}" class="text-center py-4 text-muted">
          <i class="bi bi-search me-2"></i>
          Tidak ditemukan data dengan kata kunci: <strong>"${keyword}"</strong>
        </td>
      `;
      body.appendChild(tr);
    }
  });
}

// Fungsi konfirmasi hapus
function confirmDelete() {
  return confirm("Apakah Anda yakin ingin menghapus kategori ini?");
}
