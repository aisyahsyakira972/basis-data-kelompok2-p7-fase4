<?php
require '../config/db.php';
$judul = 'Edit Purchase Order';
$po = $_GET['po'] ?? '';
$urutan = ['Draft', 'Dipesan', 'Diterima', 'Selesai'];
$errors = [];

$q = $conn->prepare("SELECT po_number, tanggal_order, status, supplier_id, staff_id
                     FROM PURCHASE_ORDER WHERE po_number = ?");
$q->bind_param('s', $po);
$q->execute();
$data = $q->get_result()->fetch_assoc();

if ($data) {
    // Status yang boleh dipilih: status sekarang + satu status berikutnya
    $idx   = array_search($data['status'], $urutan, true);
    $boleh = array_slice($urutan, $idx, 2);

    $tgl    = $data['tanggal_order'];
    $sup    = $data['supplier_id'];
    $stf    = $data['staff_id'];
    $status = $data['status'];

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $tgl    = trim($_POST['tanggal_order'] ?? '');
        $sup    = $_POST['supplier_id'] ?? '';
        $stf    = $_POST['staff_id'] ?? '';
        $status = $_POST['status'] ?? '';

        if ($tgl === '' || $sup === '' || $stf === '' || $status === '') {
            $errors[] = 'Semua kolom wajib diisi.';
        }
        if ($tgl !== '' && !DateTime::createFromFormat('Y-m-d', $tgl)) {
            $errors[] = 'Format tanggal tidak valid.';
        }
        if (!in_array($status, $boleh, true)) {
            $errors[] = 'Status tidak boleh melompat. Urutan: Draft, Dipesan, Diterima, Selesai.';
        }

        if (!$errors) {
            try {
                $u = $conn->prepare("UPDATE PURCHASE_ORDER
                                     SET tanggal_order = ?, status = ?, supplier_id = ?, staff_id = ?
                                     WHERE po_number = ?");
                $u->bind_param('sssss', $tgl, $status, $sup, $stf, $po);
                $u->execute();
                header('Location: index.php?pesan=ubah');
                exit;
            } catch (mysqli_sql_exception $ex) {
                $errors[] = 'Gagal menyimpan: ' . $ex->getMessage();
            }
        }
    }

    $suppliers = $conn->query("SELECT supplier_id, nama FROM SUPPLIER ORDER BY nama");
    $staffs    = $conn->query("SELECT staff_id, nama FROM STAFF ORDER BY nama");
}

require '../layout/header.php';

if (!$data) {
    echo '<div class="alert alert-warning">PO tidak ditemukan.</div>';
    echo '<a href="index.php" class="btn btn-secondary">Kembali</a>';
    require '../layout/footer.php';
    exit;
}
?>
<h3 class="mb-3">Edit <?= e($data['po_number']) ?></h3>

<?php foreach ($errors as $err): ?>
  <div class="alert alert-danger"><?= e($err) ?></div>
<?php endforeach; ?>

<form method="post" class="row g-3">
  <div class="col-md-3">
    <label class="form-label">No. PO</label>
    <input type="text" class="form-control" value="<?= e($data['po_number']) ?>" disabled>
  </div>

  <div class="col-md-3">
    <label class="form-label">Tanggal Order</label>
    <input type="date" name="tanggal_order" class="form-control" value="<?= e($tgl) ?>" required>
  </div>

  <div class="col-md-3">
    <label class="form-label">Supplier</label>
    <select name="supplier_id" class="form-select" required>
      <?php while ($s = $suppliers->fetch_assoc()): ?>
        <option value="<?= e($s['supplier_id']) ?>" <?= $sup === $s['supplier_id'] ? 'selected' : '' ?>>
          <?= e($s['nama']) ?>
        </option>
      <?php endwhile; ?>
    </select>
  </div>

  <div class="col-md-3">
    <label class="form-label">Dibuat oleh (staf)</label>
    <select name="staff_id" class="form-select" required>
      <?php while ($s = $staffs->fetch_assoc()): ?>
        <option value="<?= e($s['staff_id']) ?>" <?= $stf === $s['staff_id'] ? 'selected' : '' ?>>
          <?= e($s['nama']) ?>
        </option>
      <?php endwhile; ?>
    </select>
  </div>

  <div class="col-md-3">
    <label class="form-label">Status</label>
    <select name="status" class="form-select" required>
      <?php foreach ($boleh as $st): ?>
        <option value="<?= e($st) ?>" <?= $status === $st ? 'selected' : '' ?>><?= e($st) ?></option>
      <?php endforeach; ?>
    </select>
    <div class="form-text">Status hanya bisa tetap atau maju satu tahap.</div>
  </div>

  <div class="col-12">
    <button type="submit" class="btn btn-warning">Simpan Perubahan</button>
    <a href="index.php" class="btn btn-secondary">Batal</a>
  </div>
</form>
<?php require '../layout/footer.php'; ?>