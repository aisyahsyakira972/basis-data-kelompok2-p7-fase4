<?php
require '../config/db.php';
$judul = 'Tambah Purchase Order';
$errors = [];
$tgl = date('Y-m-d');
$sup = $stf = $prod = $qty = $harga = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $tgl   = trim($_POST['tanggal_order'] ?? '');
    $sup   = $_POST['supplier_id'] ?? '';
    $stf   = $_POST['staff_id'] ?? '';
    $prod  = $_POST['product_id'] ?? '';
    $qty   = trim($_POST['quantity'] ?? '');
    $harga = trim($_POST['harga_satuan'] ?? '');

    // Validasi
    if ($tgl === '' || $sup === '' || $stf === '' || $prod === '' || $qty === '' || $harga === '') {
        $errors[] = 'Semua kolom wajib diisi.';
    }
    if ($qty !== '' && (!ctype_digit($qty) || (int)$qty <= 0)) {
        $errors[] = 'Jumlah harus bilangan bulat lebih dari 0.';
    }
    if ($harga !== '' && (!is_numeric($harga) || (float)$harga <= 0)) {
        $errors[] = 'Harga satuan harus lebih dari 0.';
    }
    if ($tgl !== '' && !DateTime::createFromFormat('Y-m-d', $tgl)) {
        $errors[] = 'Format tanggal tidak valid.';
    }

    if (!$errors) {
        $conn->begin_transaction();
        try {
            // Nomor PO otomatis: PO-007, PO-008, ...
            $n  = $conn->query("SELECT COALESCE(MAX(CAST(SUBSTRING(po_number,4) AS UNSIGNED)),0)+1 AS n
                                FROM PURCHASE_ORDER")->fetch_assoc()['n'];
            $po = sprintf('PO-%03d', $n);

            $a = $conn->prepare("INSERT INTO PURCHASE_ORDER (po_number, tanggal_order, status, supplier_id, staff_id)
                                 VALUES (?, ?, 'Draft', ?, ?)");
            $a->bind_param('ssss', $po, $tgl, $sup, $stf);
            $a->execute();

            $qtyInt = (int)$qty;
            $hargaF = (float)$harga;
            $b = $conn->prepare("INSERT INTO PURCHASE_ORDER_DETAIL (po_number, line_no, product_id, quantity, harga_satuan)
                                 VALUES (?, 1, ?, ?, ?)");
            $b->bind_param('ssid', $po, $prod, $qtyInt, $hargaF);
            $b->execute();

            $conn->commit();
            header('Location: index.php?pesan=tambah');
            exit;
        } catch (mysqli_sql_exception $ex) {
            $conn->rollback();
            $errors[] = 'Gagal menyimpan: ' . $ex->getMessage();
        }
    }
}

$suppliers = $conn->query("SELECT supplier_id, nama FROM SUPPLIER ORDER BY nama");
$staffs    = $conn->query("SELECT staff_id, nama FROM STAFF ORDER BY nama");
$products  = $conn->query("SELECT product_id, nama_produk FROM PRODUCT ORDER BY nama_produk");

require '../layout/header.php';
?>
<h3 class="mb-3">Tambah Purchase Order</h3>

<?php foreach ($errors as $err): ?>
  <div class="alert alert-danger"><?= e($err) ?></div>
<?php endforeach; ?>

<form method="post" class="row g-3">
  <div class="col-md-4">
    <label class="form-label">Tanggal Order</label>
    <input type="date" name="tanggal_order" class="form-control" value="<?= e($tgl) ?>" required>
  </div>

  <div class="col-md-4">
    <label class="form-label">Supplier</label>
    <select name="supplier_id" class="form-select" required>
      <option value="">-- Pilih supplier --</option>
      <?php while ($s = $suppliers->fetch_assoc()): ?>
        <option value="<?= e($s['supplier_id']) ?>" <?= $sup === $s['supplier_id'] ? 'selected' : '' ?>>
          <?= e($s['nama']) ?>
        </option>
      <?php endwhile; ?>
    </select>
  </div>

  <div class="col-md-4">
    <label class="form-label">Dibuat oleh (staf)</label>
    <select name="staff_id" class="form-select" required>
      <option value="">-- Pilih staf --</option>
      <?php while ($s = $staffs->fetch_assoc()): ?>
        <option value="<?= e($s['staff_id']) ?>" <?= $stf === $s['staff_id'] ? 'selected' : '' ?>>
          <?= e($s['nama']) ?>
        </option>
      <?php endwhile; ?>
    </select>
  </div>

  <div class="col-12"><hr><h5>Barang pertama</h5></div>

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
    <p class="text-muted mb-2">Status awal PO otomatis <strong>Draft</strong>. Nomor PO dibuat otomatis.</p>
    <button type="submit" class="btn btn-success">Simpan</button>
    <a href="index.php" class="btn btn-secondary">Batal</a>
  </div>
</form>
<?php require '../layout/footer.php'; ?>