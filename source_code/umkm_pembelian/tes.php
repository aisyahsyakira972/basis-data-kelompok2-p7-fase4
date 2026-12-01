<?php
require 'config/db.php';

$r = $conn->query("SELECT COUNT(*) AS jumlah FROM PURCHASE_ORDER")->fetch_assoc();
echo "Koneksi berhasil. Jumlah PO: " . $r['jumlah'];