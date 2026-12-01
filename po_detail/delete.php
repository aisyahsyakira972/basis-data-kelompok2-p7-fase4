<?php
require '../config/db.php';
$po   = $_GET['po'] ?? '';
$line = (int)($_GET['line'] ?? 0);
$balik = '../purchase_order/detail.php?po=' . urlencode($po);

$c = $conn->prepare("SELECT status FROM PURCHASE_ORDER WHERE po_number = ?");
$c->bind_param('s', $po);
$c->execute();
$head = $c->get_result()->fetch_assoc();

if (!$head) {
    header('Location: ../purchase_order/index.php');
    exit;
}
if ($head['status'] !== 'Draft') {
    header('Location: ' . $balik . '&pesan=terkunci');
    exit;
}

$n = $conn->prepare("SELECT COUNT(*) AS jml FROM PURCHASE_ORDER_DETAIL WHERE po_number = ?");
$n->bind_param('s', $po);
$n->execute();
if ((int)$n->get_result()->fetch_assoc()['jml'] <= 1) {
    header('Location: ' . $balik . '&pesan=minimal');
    exit;
}

$d = $conn->prepare("DELETE FROM PURCHASE_ORDER_DETAIL WHERE po_number = ? AND line_no = ?");
$d->bind_param('si', $po, $line);
$d->execute();
header('Location: ' . $balik . '&pesan=hapus');
exit;