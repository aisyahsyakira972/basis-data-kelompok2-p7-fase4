<?php
require '../config/db.php';
$judul = 'Daftar Purchase Order';

$sql = "SELECT po.po_number, po.tanggal_order, po.status,
               sp.nama AS supplier, st.nama AS dibuat_oleh,
               COALESCE(SUM(d.quantity * d.harga_satuan), 0) AS total
        FROM PURCHASE_ORDER po
        JOIN SUPPLIER sp ON po.supplier_id = sp.supplier_id
        JOIN STAFF st ON po.staff_id = st.staff_id
        LEFT JOIN PURCHASE_ORDER_DETAIL d ON po.po_number = d.po_number
        GROUP BY po.po_number, po.tanggal_order, po.status, sp.nama, st.nama
        ORDER BY po.po_number";
$result = $conn->query($sql);

require '../layout/header.php';
?>
<?php $pesan = $_GET['pesan'] ?? ''; ?>
<?php if ($pesan === 'tambah'): ?>
  <div class="alert alert-success">PO baru berhasil ditambahkan.</div>
<?php elseif ($pesan === 'ubah'): ?>
  <div class="alert alert-success">PO berhasil diubah.</div>
<?php elseif ($pesan === 'hapus'): ?>
  <div class="alert alert-success">PO berhasil dihapus.</div>
<?php elseif ($pesan === 'gagal'): ?>
  <div class="alert alert-danger">PO gagal dihapus.</div>
<?php endif; ?>
<div class="d-flex justify-content-between align-items-center mb-3">
  <h3 class="mb-0">Daftar Purchase Order</h3>
  <a class="btn btn-success" href="create.php">+ Tambah PO</a>
</div>

<div class="table-responsive">
<table class="table table-bordered table-striped align-middle">
  <thead class="table-dark">
    <tr>
      <th>No. PO</th><th>Tanggal</th><th>Supplier</th>
      <th>Dibuat oleh</th><th>Status</th><th class="text-end">Total (Rp)</th><th>Aksi</th>
    </tr>
  </thead>
  <tbody>
  <?php while ($r = $result->fetch_assoc()): ?>
    <tr>
      <td><?= e($r['po_number']) ?></td>
      <td><?= e($r['tanggal_order']) ?></td>
      <td><?= e($r['supplier']) ?></td>
      <td><?= e($r['dibuat_oleh']) ?></td>
      <td><span class="badge text-bg-secondary"><?= e($r['status']) ?></span></td>
      <td class="text-end"><?= number_format($r['total'], 0, ',', '.') ?></td>
      <td>
        <a class="btn btn-sm btn-info" href="detail.php?po=<?= urlencode($r['po_number']) ?>">Detail</a>
        <a class="btn btn-sm btn-warning" href="edit.php?po=<?= urlencode($r['po_number']) ?>">Edit</a>
        <a class="btn btn-sm btn-danger" href="delete.php?po=<?= urlencode($r['po_number']) ?>"
           onclick="return confirm('Hapus PO ini beserta semua detailnya?')">Hapus</a>
      </td>
    </tr>
  <?php endwhile; ?>
  </tbody>
</table>
</div>
<?php require '../layout/footer.php'; ?>