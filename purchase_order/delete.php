<?php
require '../config/db.php';
$po = $_GET['po'] ?? '';

if ($po !== '') {
    try {
        // Detail ikut terhapus otomatis (ON DELETE CASCADE)
        $s = $conn->prepare("DELETE FROM PURCHASE_ORDER WHERE po_number = ?");
        $s->bind_param('s', $po);
        $s->execute();
        header('Location: index.php?pesan=hapus');
        exit;
    } catch (mysqli_sql_exception $ex) {
        header('Location: index.php?pesan=gagal');
        exit;
    }
}
header('Location: index.php');
exit;