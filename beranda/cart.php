<?php
$cart = $_SESSION['cart'] ?? [];

if (empty($cart)) {
    echo "<div class='alert alert-info'>Keranjang masih kosong</div>";
    return;
}

$ids = implode(",", array_keys($cart));
$items = $db->getData("SELECT * FROM vitems WHERE id_item IN ($ids)");
?>

<?php if (!empty($_SESSION['error_cart'])): ?>
    <div class="alert alert-danger">
        <?= $_SESSION['error_cart'] ?>
    </div>
    <?php unset($_SESSION['error_cart']); ?>
<?php endif; ?>

<h4 class="mb-4">Keranjang Saya</h4>

<div class="card">
    <div class="card-body">

        <table class="table align-middle">
            <thead>
                <tr>
                    <th>Item</th>
                    <th width="160">Jumlah</th>
                    <th width="80" class="text-center">Hapus</th>
                </tr>
            </thead>
            <tbody>

                <?php foreach ($items as $item): ?>
                    <?php
                    $id  = $item['id_item'];
                    $qty = $cart[$id]['jumlah'];
                    ?>

                    <tr>
                        <td>
                            <div class="fw-medium"><?= htmlspecialchars($item['nama_item']) ?></div>
                            <small class="text-muted"><?= htmlspecialchars($item['kode_item']) ?></small>
                        </td>

                        <!-- JUMLAH -->
                        <td>
                            <div class="d-flex align-items-center gap-1">

                                <!-- MINUS -->
                                <form method="POST" action="beranda/cart_action.php">
                                    <input type="hidden" name="id_item" value="<?= $id ?>">
                                    <button type="submit" name="minus"
                                        class="btn btn-outline-secondary btn-sm">−</button>
                                </form>

                                <!-- JUMLAH -->
                                <input type="text"
                                    class="form-control form-control-sm text-center"
                                    value="<?= $qty ?>"
                                    readonly
                                    style="width:60px">

                                <!-- PLUS -->
                                <form method="POST" action="beranda/cart_action.php">
                                    <input type="hidden" name="id_item" value="<?= $id ?>">
                                    <button type="submit" name="add"
                                        class="btn btn-outline-secondary btn-sm">+</button>
                                </form>

                            </div>
                        </td>

                        <!-- HAPUS -->
                        <td class="text-center">
                            <form method="POST" action="beranda/cart_action.php">
                                <input type="hidden" name="id_item" value="<?= $id ?>">
                                <button type="submit" name="remove"
                                    class="btn btn-outline-danger btn-sm">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>

                <?php endforeach; ?>

            </tbody>
        </table>

        <div class="text-end">
            <form method="POST" action="beranda/submit_peminjaman.php">
                <button type="submit" class="btn btn-success">
                    <i class="bi bi-check2-circle me-1"></i>
                    Ajukan Peminjaman
                </button>
            </form>
        </div>

    </div>
</div>