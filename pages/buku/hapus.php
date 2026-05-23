<?php
// pages/buku/hapus.php
require_once '../../config/db.php';

$id = (int)($_GET['id'] ?? 0);
if ($id) {
    // Cek apakah buku masih dipinjam
    $cek = $conn->prepare("SELECT COUNT(*) FROM peminjaman WHERE id_buku=? AND status='dipinjam'");
    $cek->bind_param("i", $id);
    $cek->execute();
    $masih_pinjam = $cek->get_result()->fetch_row()[0];

    if ($masih_pinjam > 0) {
        header('Location: index.php?msg=gagal_hapus');
    } else {
        $conn->prepare("DELETE FROM buku WHERE id_buku=?")->bind_param("i", $id) && true;
        $del = $conn->prepare("DELETE FROM buku WHERE id_buku=?");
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