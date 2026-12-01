<?php
$judul = 'Beranda';
require 'layout/header.php';
?>
<div class="p-5 mb-4 bg-light rounded-3">
  <h1>Sistem Pembelian UMKM XYZ</h1>
  <p class="lead">Mengelola pesanan pembelian (purchase order) ke supplier beserta rincian barangnya.</p>
  <a class="btn btn-primary" href="<?= $base ?>/purchase_order/index.php">Lihat Daftar Purchase Order</a>
</div>
<?php require 'layout/footer.php'; ?>