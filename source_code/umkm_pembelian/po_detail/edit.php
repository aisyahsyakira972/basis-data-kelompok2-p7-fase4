<?php
require '../config/db.php';
$judul = 'Edit Barang PO';
$po   = $_GET['po'] ?? '';
$line = (int)($_GET['line'] ?? 0);
$errors = [];

$q = $conn->prepare("SELECT po.status, d.product_id, d.quantity, d.harga_satuan
                     FROM PURCHASE_ORDER po
                     JOIN PURCHASE_ORDER_DETAIL d ON po.po_number = d.po_number
                     WHERE d.po_number = ? AND d.line_no = ?");
$q->bind_param('si', $po, $line);
$q->execute();
$data = $q->get_result()->fetch_assoc();

if ($data) {
    $prod  = $data['product_id'];
    $qty   = (string)$data['quantity'];
    $harga = (string)$data['harga_satuan'];

    if ($data['status'] === 'Draft' && $_SERVER['REQUEST_METHOD'] === 'POST') {
        $prod  = $_POST['product_id'] ?? '';
        $qty   = trim($_POST['quantity'] ?? '');
        $harga = trim($_POST['harga_satuan'] ?? '');

        if ($prod === '' || $qty === '' || $harga === '') {
            $errors[] = 'Semua kolom wajib diisi.';
        }
        if ($qty !== '' && (!ctype_digit($qty) || (int)$qty <= 0)) {
            $errors[] = 'Jumlah harus bilangan bulat lebih dari 0.';
        }
        if ($harga !== '' && (!is_numeric($harga) || (float)$harga <= 0)) {
            $errors[] = 'Harga satuan harus lebih dari 0.';
        }

        if (!$errors) {
            try {
                $qtyInt = (int)$qty;
                $hargaF = (float)$harga;
                $u = $conn->prepare("UPDATE PURCHASE_ORDER_DETAIL
                                     SET product_id = ?, quantity = ?, harga_satuan = ?
                                     WHERE po_number = ? AND line_no = ?");
                $u->bind_param('sidsi', $prod, $qtyInt, $hargaF, $po, $line);
                $u->execute();
                header('Location: ../purchase_order/detail.php?po=' . urlencode($po) . '&pesan=ubah');
                exit;
            } catch (mysqli_sql_exception $ex) {
                if ((int)$ex->getCode() === 1062) {
                    $errors[] = 'Produk ini sudah ada di baris lain pada PO ini.';
                } else {
                    $errors[] = 'Gagal menyimpan: ' . $ex->getMessage();
                }
            }
        }
    }
    $products = $conn->query("SELECT product_id, nama_produk FROM PRODUCT ORDER BY nama_produk");
}

require '../layout/header.php';

if (!$data) {
    echo '<div class="alert alert-warning">Barang tidak ditemukan.</div>';
    echo '<a href="../purchase_order/index.php" class="btn btn-secondary">Kembali</a>';
    require '../layout/footer.php';
    exit;
}
if ($data['status'] !== 'Draft') {
    echo '<div class="alert alert-danger">Barang hanya bisa diubah saat PO berstatus Draft.</div>';
    echo '<a href="../purchase_order/detail.php?po=' . urlencode($po) . '" class="btn btn-secondary">Kembali</a>';
    require '../layout/footer.php';
    exit;
}
?>
<h3 class="mb-3">Edit Barang <?= e($po) ?> (baris <?= (int)$line ?>)</h3>

<?php foreach ($errors as $err): ?>
  <div class="alert alert-danger"><?= e($err) ?></div>
<?php endforeach; ?>

<form method="post" class="row g-3">
  <div class="col-md-6">
    <label class="form-label">Produk</label>
    <select name="product_id" class="form-select" required>
      <?php while ($p = $products->fetch_assoc()): ?>
        <option value="<?= e($p['product_id']) ?>" <?= $prod === $p['product_id'] ? 'selected' : '' ?>>
          <?= e($p['nama_produk']) ?>
        </option>
      <?php endwhile; ?>
    </select>
  </div>
  <div class="col-md-3">
    <label class="form-label">Jumlah</label>
    <input type="number" name="quantity" min="1" class="form-control" value="<?= e($qty) ?>" required>
  </div>
  <div class="col-md-3">
    <label class="form-label">Harga satuan (Rp)</label>
    <input type="number" name="harga_satuan" min="0.01" step="0.01" class="form-control" value="<?= e($harga) ?>" required>
  </div>
  <div class="col-12">
    <button type="submit" class="btn btn-warning">Simpan Perubahan</button>
    <a href="../purchase_order/detail.php?po=<?= urlencode($po) ?>" class="btn btn-secondary">Batal</a>
  </div>
</form>
<?php require '../layout/footer.php'; ?>