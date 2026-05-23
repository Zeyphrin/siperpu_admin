<?php
// pages/anggota/hapus.php

require_once '../../config/db.php';

$id = (int)($_GET['id'] ?? 0);
if ($id) {
    $cek = $conn->prepare("SELECT COUNT(*) FROM peminjaman WHERE id_anggota=? AND status='dipinjam'");
    $cek->bind_param("i", $id);
    $cek->execute();
    $masih_pinjam = $cek->get_result()->fetch_row()[0];

    if ($masih_pinjam > 0) {
        header('Location: index.php?msg=gagal_hapus');
    } else {
        $del = $conn->prepare("DELETE FROM anggota WHERE id_anggota=?");
        $del->bind_param("i", $id);
        $del->execute();
        header('Location: index.php?msg=hapus');
    }
} else {
    header('Location: index.php');
}
require_once '../../includes/header.php';
exit;

?>