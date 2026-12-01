<?php
require '../config/db.php';
$judul = 'Detail Purchase Order';
$po = $_GET['po'] ?? '';

$h = $conn->prepare("SELECT po.po_number, po.tanggal_order, po.status,
                            sp.nama AS supplier, st.nama AS dibuat_oleh
                     FROM PURCHASE_ORDER po
                     JOIN SUPPLIER sp ON po.supplier_id = sp.supplier_id
                     JOIN STAFF st ON po.staff_id = st.staff_id
                     WHERE po.po_number = ?");
$h->bind_param('s', $po);
$h->execute();
$head = $h->get_result()->fetch_assoc();

require '../layout/header.php';

if (!$head) {
    echo '<div class="alert alert-warning">PO tidak ditemukan.</div>';
    echo '<a href="index.php" class="btn btn-secondary">Kembali</a>';
    require '../layout/footer.php';
    exit;
}

$d = $conn->prepare("SELECT d.line_no, p.nama_produk, d.quantity, d.harga_satuan,
                            d.quantity * d.harga_satuan AS subtotal
                     FROM PURCHASE_ORDER_DETAIL d
                     JOIN PRODUCT p ON d.product_id = p.product_id
                     WHERE d.po_number = ?
                     ORDER BY d.line_no");
$d->bind_param('s', $po);
$d->execute();
$rows = $d->get_result();
$total = 0;
$draft = ($head['status'] === 'Draft');
$pesan = $_GET['pesan'] ?? '';
?>
<?php if ($pesan === 'tambah'): ?>
  <div class="alert alert-success">Barang berhasil ditambahkan.</div>
<?php elseif ($pesan === 'ubah'): ?>
  <div class="alert alert-success">Barang berhasil diubah.</div>
<?php elseif ($pesan === 'hapus'): ?>
  <div class="alert alert-success">Barang berhasil dihapus.</div>
<?php elseif ($pesan === 'minimal'): ?>
  <div class="alert alert-danger">Barang terakhir tidak bisa dihapus. Setiap PO minimal punya 1 barang.</div>
<?php elseif ($pesan === 'terkunci'): ?>
  <div class="alert alert-danger">Barang hanya bisa diubah saat PO berstatus Draft.</div>
<?php endif; ?>

<h3 class="mb-3">Detail <?= e($head['po_number']) ?></h3>

<table class="table table-sm w-auto">
  <tr><th>Tanggal</th><td><?= e($head['tanggal_order']) ?></td></tr>
  <tr><th>Supplier</th><td><?= e($head['supplier']) ?></td></tr>
  <tr><th>Dibuat oleh</th><td><?= e($head['dibuat_oleh']) ?></td></tr>
  <tr><th>Status</th><td><span class="badge text-bg-secondary"><?= e($head['status']) ?></span></td></tr>
</table>

<div class="d-flex justify-content-between align-items-center mb-2">
  <h5 class="mb-0">Rincian barang</h5>
  <?php if ($draft): ?>
    <a class="btn btn-success btn-sm" href="../po_detail/create.php?po=<?= urlencode($po) ?>">+ Tambah Barang</a>
  <?php endif; ?>
</div>

<div class="table-responsive">
<table class="table table-bordered table-striped align-middle">
  <thead class="table-dark">
    <tr>
      <th>No</th><th>Produk</th><th class="text-end">Jumlah</th>
      <th class="text-end">Harga satuan (Rp)</th><th class="text-end">Subtotal (Rp)</th>
      <?php if ($draft): ?><th>Aksi</th><?php endif; ?>
    </tr>
  </thead>
  <tbody>
  <?php while ($r = $rows->fetch_assoc()): $total += $r['subtotal']; ?>
    <tr>
      <td><?= e($r['line_no']) ?></td>
      <td><?= e($r['nama_produk']) ?></td>
      <td class="text-end"><?= number_format($r['quantity'], 0, ',', '.') ?></td>
      <td class="text-end"><?= number_format($r['harga_satuan'], 0, ',', '.') ?></td>
      <td class="text-end"><?= number_format($r['subtotal'], 0, ',', '.') ?></td>
      <?php if ($draft): ?>
      <td>
        <a class="btn btn-sm btn-warning"
           href="../po_detail/edit.php?po=<?= urlencode($po) ?>&line=<?= (int)$r['line_no'] ?>">Edit</a>
        <a class="btn btn-sm btn-danger"
           href="../po_detail/delete.php?po=<?= urlencode($po) ?>&line=<?= (int)$r['line_no'] ?>"
           onclick="return confirm('Hapus barang ini dari PO?')">Hapus</a>
      </td>
      <?php endif; ?>
    </tr>
  <?php endwhile; ?>
  </tbody>
  <tfoot>
    <tr class="table-light">
      <th colspan="4" class="text-end">Total</th>
      <th class="text-end"><?= number_format($total, 0, ',', '.') ?></th>
      <?php if ($draft): ?><th></th><?php endif; ?>
    </tr>
  </tfoot>
</table>
</div>

<?php if (!$draft): ?>
  <p class="text-muted">PO berstatus <?= e($head['status']) ?>, jadi rincian barang dikunci.</p>
<?php endif; ?>
<a href="index.php" class="btn btn-secondary">Kembali</a>
<?php require '../layout/footer.php'; ?>