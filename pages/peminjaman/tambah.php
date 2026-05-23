<?php
// pages/peminjaman/tambah.php

// 1. Pastikan session dimulai paling atas agar $_SESSION['admin_id'] bisa terbaca saat POST
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once '../../config/db.php';

$errors = [];

$buku_list    = $conn->query("SELECT id_buku, judul, stok FROM buku WHERE stok > 0 ORDER BY judul");
$anggota_list = $conn->query("SELECT id_anggota, nama, no_identitas FROM anggota ORDER BY nama");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_buku       = (int)($_POST['id_buku'] ?? 0);
    $id_anggota    = (int)($_POST['id_anggota'] ?? 0);
    $tgl_pinjam    = $_POST['tanggal_pinjam'] ?? '';
    $batas_kembali = $_POST['batas_kembali'] ?? '';
    $id_admin      = $_SESSION['admin_id'] ?? 0; // Mengambil ID dari session login

    if (!$id_admin)      $errors[] = 'Sesi login admin tidak valid. Silakan login ulang.';
    if (!$id_buku)       $errors[] = 'Pilih buku.';
    if (!$id_anggota)    $errors[] = 'Pilih anggota.';
    if (!$tgl_pinjam)    $errors[] = 'Tanggal pinjam wajib diisi.';
    if (!$batas_kembali) $errors[] = 'Batas kembali wajib diisi.';
    if ($batas_kembali <= $tgl_pinjam) $errors[] = 'Batas kembali harus lebih dari tanggal pinjam.';

    // Cek apakah anggota sudah pinjam buku ini
    if ($id_buku && $id_anggota) {
        $cek = $conn->prepare("SELECT id_peminjaman FROM peminjaman WHERE id_buku=? AND id_anggota=? AND status IN ('dipinjam','terlambat')");
        $cek->bind_param("ii", $id_buku, $id_anggota);
        $cek->execute();
        if ($cek->get_result()->num_rows > 0) {
            $errors[] = 'Anggota ini sudah meminjam buku yang sama dan belum dikembalikan.';
        }
    }

    if (empty($errors)) {
        $conn->begin_transaction();
        try {
            $stmt = $conn->prepare("INSERT INTO peminjaman (id_buku, id_anggota, id_admin, tanggal_pinjam, batas_kembali, status) VALUES (?,?,?,?,?,'dipinjam')");
            $stmt->bind_param("iiiss", $id_buku, $id_anggota, $id_admin, $tgl_pinjam, $batas_kembali);
            $stmt->execute();

            // PERBAIKAN 2: Pembersihan kode pengurangan stok yang ganda/error
            $upd = $conn->prepare("UPDATE buku SET stok = stok - 1 WHERE id_buku = ?");
            $upd->bind_param("i", $id_buku);
            $upd->execute();

            $conn->commit();
            header('Location: index.php?msg=tambah');
            exit;
        } catch (Exception $e) {
            $conn->rollback();
            $errors[] = 'Terjadi kesalahan: ' . $e->getMessage();
        }
    }
}

$page_title = 'Catat Peminjaman';
require_once '../../includes/header.php';
?>
<?php require_once '../../includes/sidebar.php'; // PERBAIKAN 1: Mengubah jalur folder dari ../../../ menjadi ../../ ?>

<div id="topbar">
    <button class="btn btn-sm btn-light me-3 d-md-none" id="sidebarToggle"><i class="bi bi-list fs-5"></i></button>
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item"><a href="index.php">Peminjaman</a></li>
            <li class="breadcrumb-item active">Catat Baru</li>
        </ol>
    </nav>
</div>

<div id="main">
    <div class="card" style="max-width:620px;">
        <div class="card-header bg-white py-3 border-bottom fw-bold">
            <i class="bi bi-arrow-left-right me-1 text-primary"></i> Catat Peminjaman Baru
        </div>
        <div class="card-body">
            <?php if ($errors): ?>
                <div class="alert alert-danger"><ul class="mb-0"><?php foreach ($errors as $e) echo "<li>$e</li>"; ?></ul></div>
            <?php endif; ?>
            <form method="POST">
                <div class="mb-3">
                    <label class="form-label fw-semibold">Buku <span class="text-danger">*</span></label>
                    <select name="id_buku" class="form-select" required>
                        <option value="">-- Pilih Buku --</option>
                        <?php
                        $buku_list->data_seek(0);
                        while ($b = $buku_list->fetch_assoc()): ?>
                            <option value="<?= $b['id_buku'] ?>"
                                <?= (($_POST['id_buku'] ?? '') == $b['id_buku']) ? 'selected' : '' ?>>
                                <?= htmlspecialchars($b['judul']) ?> (Stok: <?= $b['stok'] ?>)
                            </option>
                        <?php endwhile; ?>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold">Anggota <span class="text-danger">*</span></label>
                    <select name="id_anggota" class="form-select" required>
                        <option value="">-- Pilih Anggota --</option>
                        <?php while ($a = $anggota_list->fetch_assoc()): ?>
                            <option value="<?= $a['id_anggota'] ?>"
                                <?= (($_POST['id_anggota'] ?? '') == $a['id_anggota']) ? 'selected' : '' ?>>
                                <?= htmlspecialchars($a['nama']) ?> — <?= $a['no_identitas'] ?>
                            </option>
                        <?php endwhile; ?>
                    </select>
                </div>
                <div class="row g-3">
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">Tanggal Pinjam <span class="text-danger">*</span></label>
                        <input type="date" name="tanggal_pinjam" class="form-control"
                               value="<?= $_POST['tanggal_pinjam'] ?? date('Y-m-d') ?>" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">Batas Kembali <span class="text-danger">*</span></label>
                        <input type="date" name="batas_kembali" class="form-control"
                               value="<?= $_POST['batas_kembali'] ?? date('Y-m-d', strtotime('+7 days')) ?>" required>
                    </div>
                </div>
                <div class="alert alert-info small">
                    <i class="bi bi-info-circle me-1"></i>
                    Denda keterlambatan: <strong><?= rupiah(DENDA_PER_HARI) ?>/hari</strong>
                </div>
                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary"><i class="bi bi-save me-1"></i> Simpan</button>
                    <a href="index.php" class="btn btn-outline-secondary">Batal</a>
                </div>
            </form>
        </div>
    </div>
</div>
<?php require_once '../../includes/footer.php'; // PERBAIKAN 1: Mengubah jalur folder dari ../../../ menjadi ../../ ?>