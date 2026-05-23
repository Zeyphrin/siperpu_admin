<?php
// pages/peminjaman/konfirmasi.php
session_start();
require_once '../../config/db.php';

$id_peminjaman = (int)($_GET['id'] ?? 0);
$id_admin      = $_SESSION['admin_id'] ?? 0;
$errors        = [];

// Ambil data reservasi
$stmt = $conn->prepare("
    SELECT p.*, b.judul, b.stok, a.nama AS nama_anggota 
    FROM peminjaman p
    JOIN buku b ON p.id_buku = b.id_buku
    JOIN anggota a ON p.id_anggota = a.id_anggota
    WHERE p.id_peminjaman = ? AND p.status = 'Reservasi'
");
$stmt->bind_param("i", $id_peminjaman);
$stmt->execute();
$reservasi = $stmt->get_result()->fetch_assoc();

if (!$reservasi) {
    header('Location: index.php?msg=tidak_ditemukan');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $tgl_pinjam    = $_POST['tanggal_pinjam'];
    $batas_kembali = $_POST['batas_kembali'];

    if ($reservasi['stok'] < 1) {
        $errors[] = 'Stok buku ini sedang kosong!';
    }
    if ($batas_kembali <= $tgl_pinjam) {
        $errors[] = 'Batas kembali harus lebih dari tanggal pinjam.';
    }

    if (empty($errors)) {
        $conn->begin_transaction();
        try {
            // Update status menjadi dipinjam dan set tanggal & admin
            $upd = $conn->prepare("UPDATE peminjaman SET id_admin=?, tanggal_pinjam=?, batas_kembali=?, status='Dipinjam' WHERE id_peminjaman=?");
            $upd->bind_param("issi", $id_admin, $tgl_pinjam, $batas_kembali, $id_peminjaman);
            $upd->execute();

            // Kurangi stok buku
            $upd_stok = $conn->prepare("UPDATE buku SET stok = stok - 1 WHERE id_buku = ?");
            $upd_stok->bind_param("i", $reservasi['id_buku']);
            $upd_stok->execute();

            $conn->commit();
            header('Location: index.php?msg=status_updated');
            exit;
        } catch (Exception $e) {
            $conn->rollback();
            $errors[] = 'Terjadi kesalahan sistem: ' . $e->getMessage();
        }
    }
}

$page_title = 'Konfirmasi Reservasi';
require_once '../../includes/header.php';
require_once '../../includes/sidebar.php';
?>

<div id="main" class="p-4">
    <div class="card" style="max-width:600px;">
        <div class="card-header bg-primary text-white py-3 fw-bold">
            <i class="bi bi-check-circle me-1"></i> Konfirmasi Pengambilan Buku
        </div>
        <div class="card-body">
            <?php if ($errors): ?>
                <div class="alert alert-danger"><ul class="mb-0"><?php foreach ($errors as $e) echo "<li>$e</li>"; ?></ul></div>
            <?php endif; ?>

            <div class="alert alert-secondary mb-4">
                <strong>Detail Reservasi:</strong><br>
                Anggota: <?= htmlspecialchars($reservasi['nama_anggota']) ?><br>
                Buku: <?= htmlspecialchars($reservasi['judul']) ?> <br>
                Sisa Stok Saat Ini: <span class="badge bg-dark"><?= $reservasi['stok'] ?></span>
            </div>

            <form method="POST">
                <div class="row g-3 mb-4">
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Tanggal Pinjam (Diambil)</label>
                        <input type="date" name="tanggal_pinjam" class="form-control" value="<?= date('Y-m-d') ?>" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Batas Kembali</label>
                        <input type="date" name="batas_kembali" class="form-control" value="<?= date('Y-m-d', strtotime('+7 days')) ?>" required>
                    </div>
                </div>
                
                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-success"><i class="bi bi-check-lg me-1"></i> Setujui & Berikan Buku</button>
                    <a href="index.php" class="btn btn-outline-secondary">Batal</a>
                </div>
            </form>
        </div>
    </div>
</div>

<?php require_once '../../includes/footer.php'; ?>