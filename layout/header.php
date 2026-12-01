<?php
$base = '/umkm_pembelian';
function e($teks) { return htmlspecialchars((string)$teks, ENT_QUOTES, 'UTF-8'); }
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($judul ?? 'Pembelian UMKM XYZ') ?></title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-dark bg-dark mb-4">
  <div class="container">
    <a class="navbar-brand" href="<?= $base ?>/index.php">UMKM XYZ - Pembelian</a>
    <a class="btn btn-outline-light btn-sm" href="<?= $base ?>/purchase_order/index.php">Purchase Order</a>
  </div>
</nav>
<div class="container">