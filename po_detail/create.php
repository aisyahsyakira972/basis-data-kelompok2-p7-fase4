<?php
require '../config/db.php';
$judul = 'Tambah Barang ke PO';
$po = $_GET['po'] ?? '';
$errors = [];
$prod = $qty = $harga = '';

$c = $conn->prepare("SELECT status FROM PURCHASE_ORDER WHERE po_number = ?");
$c->bind_param('s', $po);
$c->execute();
$head = $c->get_result()->fetch_assoc();

if ($head && $head['status'] === 'Draft' && $_SERVER['REQUEST_METHOD'] === 'POST') {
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
            $m = $conn->prepare("SELECT COALESCE(MAX(line_no),0)+1 AS n
                                 FROM PURCHASE_ORDER_DETAIL WHERE po_number = ?");
            $m->bind_param('s', $po);
            $m->execute();
            $n = (int)$m->get_result()->fetch_assoc()['n'];

            $qtyInt = (int)$qty;
            $hargaF = (float)$harga;
            $i = $conn->prepare("INSERT INTO PURCHASE_ORDER_DETAIL
                                 (po_number, line_no, product_id, quantity, harga_satuan)
                                 VALUES (?, ?, ?, ?, ?)");
            $i->bind_param('sisid', $po, $n, $prod, $qtyInt, $hargaF);
            $i->execute();

            header('Location: ../purchase_order/detail.php?po=' . urlencode($po) . '&pesan=tambah');
            exit;
        } catch (mysqli_sql_exception $ex) {
            if ((int)$ex->getCode() === 1062) {
                $errors[] = 'Produk ini sudah ada di PO. Ubah barisnya lewat tombol Edit.';
            } else {
                $errors[] = 'Gagal menyimpan: ' . $ex->getMessage();
            }
        }
    }
}

$products = $conn->query("SELECT product_id, nama_produk FROM PRODUCT ORDER BY nama_produk");
require '../layout/header.php';

if (!$head) {
    echo '<div class="alert alert-warning">PO tidak ditemukan.</div>';
    echo '<a href="../purchase_order/index.php" class="btn btn-secondary">Kembali</a>';
    require '../layout/footer.php';
    exit;
}
if ($head['status'] !== 'Draft') {
    echo '<div class="alert alert-danger">Barang hanya bisa ditambah saat PO berstatus Draft.</div>';
    echo '<a href="../purchase_order/detail.php?po=' . urlencode($po) . '" class="btn btn-secondary">Kembali</a>';
    require '../layout/footer.php';
    exit;
}
?>
<h3 class="mb-3">Tambah Barang ke <?= e($po) ?></h3>

<?php foreach ($errors as $err): ?>
  <div class="alert alert-danger"><?= e($err) ?></div>
<?php endforeach; ?>

<form method="post" class="row g-3">
  <div class="col-md-6">
    <label class="form-label">Produk</label>
    <select name="product_id" class="form-select" required>
      <option value="">-- Pilih produk --</option>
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
    <button type="submit" class="btn btn-success">Simpan</button>
    <a href="../purchase_order/detail.php?po=<?= urlencode($po) ?>" class="btn btn-secondary">Batal</a>
  </div>
</form>
<?php require '../layout/footer.php'; ?>