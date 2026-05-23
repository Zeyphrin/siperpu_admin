<?php
// pages/pengembalian/proses.php

// 1. Pastikan session dimulai untuk mengambil id_admin
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once '../../config/db.php';

// Ambil ID Admin dari session
$id_admin = $_SESSION['admin_id'] ?? 0;

$id_pinjam = (int)($_GET['id_pinjam'] ?? $_POST['id_pinjam'] ?? 0);
if (!$id_pinjam) { header('Location: index.php'); exit; }

// Ambil data peminjaman
$stmt = $conn->prepare("
    SELECT p.*, b.judul, b.id_buku, a.nama AS anggota
    FROM peminjaman p
    JOIN buku b ON p.id_buku = b.id_buku
    JOIN anggota a ON p.id_anggota = a.id_anggota
    WHERE p.id_peminjaman = ? AND p.status != 'dikembalikan'
");
$stmt->bind_param("i", $id_pinjam);
$stmt->execute();
$pinjam = $stmt->get_result()->fetch_assoc();

if (!$pinjam) {
    header('Location: index.php?msg=tidak_ditemukan');
    exit;
}

$errors  = [];
$tgl_hari_ini = date('Y-m-d');
$denda_preview = hitungDenda($pinjam['batas_kembali'], $tgl_hari_ini);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!$id_admin) {
        $errors[] = 'Sesi admin tidak valid. Silakan login ulang.';
    }

    $tgl_kembali  = $_POST['tanggal_kembali'] ?? $tgl_hari_ini;
    $kondisi_buku = $_POST['kondisi_buku'] ?? 'baik';
    $denda        = hitungDenda($pinjam['batas_kembali'], $tgl_kembali);

    // Denda tambahan jika buku rusak/hilang
    if ($kondisi_buku === 'rusak_ringan') $denda += 25000;
    if ($kondisi_buku === 'rusak_berat')  $denda += 75000;
    if ($kondisi_buku === 'hilang')       $denda += 150000;

    if (!$tgl_kembali) $errors[] = 'Tanggal kembali wajib diisi.';

    if (empty($errors)) {
        $conn->begin_transaction();
        try {
            // --- LOGIKA PERBAIKAN: Tentukan status_denda sebelum di-insert ---
            if ($denda > 0) {
                $status_denda = 'Belum Dibayar';
            } else {
                $status_denda = 'Tidak Ada Denda';
            }
            // ---------------------------------------------------------------

            // 2. Insert pengembalian: Menambahkan status_denda ke dalam query
            $ins = $conn->prepare("INSERT INTO pengembalian (id_peminjaman, id_admin, tanggal_kembali, denda, status_denda, kondisi_buku) VALUES (?,?,?,?,?,?)");
            // iisdss = integer, integer, string, double, string, string
            $ins->bind_param("iisdss", $id_pinjam, $id_admin, $tgl_kembali, $denda, $status_denda, $kondisi_buku);
            $ins->execute();

            // Update status peminjaman
            $upd = $conn->prepare("UPDATE peminjaman SET status='dikembalikan' WHERE id_peminjaman=?");
            $upd->bind_param("i", $id_pinjam);
            $upd->execute();

            // Tambah stok buku jika kondisi bukan hilang
            if ($kondisi_buku !== 'hilang') {
                $stok = $conn->prepare("UPDATE buku SET stok = stok + 1 WHERE id_buku=?");
                $stok->bind_param("i", $pinjam['id_buku']);
                $stok->execute();
            }

            $conn->commit();
            header('Location: index.php?msg=sukses');
            exit;
        } catch (Exception $e) {
            $conn->rollback();
            $errors[] = 'Gagal memproses: ' . $e->getMessage();
        }
    }
}
$page_title = 'Proses Pengembalian';
require_once '../../includes/header.php';
?>
<?php require_once '../../includes/sidebar.php'; ?>

<div id="topbar">
    <button class="btn btn-sm btn-light me-3 d-md-none" id="sidebarToggle"><i class="bi bi-list fs-5"></i></button>
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item"><a href="index.php">Pengembalian</a></li>
            <li class="breadcrumb-item active">Proses</li>
        </ol>
    </nav>
</div>

<div id="main">
    <div class="card" style="max-width:620px;">
        <div class="card-header bg-white py-3 border-bottom fw-bold">
            <i class="bi bi-arrow-return-left me-1 text-success"></i> Proses Pengembalian Buku
        </div>
        <div class="card-body">
            <div class="alert alert-light border mb-4">
                <div class="row g-2 small">
                    <div class="col-6"><strong>Buku:</strong><br><?= htmlspecialchars($pinjam['judul']) ?></div>
                    <div class="col-6"><strong>Anggota:</strong><br><?= htmlspecialchars($pinjam['anggota']) ?></div>
                    <div class="col-6"><strong>Tgl Pinjam:</strong><br><?= tgl_indo($pinjam['tanggal_pinjam']) ?></div>
                    <div class="col-6"><strong>Batas Kembali:</strong><br>
                        <span class="<?= $pinjam['batas_kembali'] < $tgl_hari_ini ? 'text-danger fw-bold' : '' ?>">
                            <?= tgl_indo($pinjam['batas_kembali']) ?>
                        </span>
                    </div>
                </div>
                <?php if ($denda_preview > 0): ?>
                <div class="mt-2 pt-2 border-top text-danger small">
                    <i class="bi bi-exclamation-triangle me-1"></i>
                    <strong>Terlambat!</strong> Denda saat ini: <strong><?= rupiah($denda_preview) ?></strong>
                </div>
                <?php endif; ?>
            </div>

            <?php if ($errors): ?>
                <div class="alert alert-danger"><ul class="mb-0"><?php foreach ($errors as $e) echo "<li>$e</li>"; ?></ul></div>
            <?php endif; ?>

            <form method="POST">
                <input type="hidden" name="id_pinjam" value="<?= $id_pinjam ?>">
                <div class="mb-3">
                    <label class="form-label fw-semibold">Tanggal Kembali <span class="text-danger">*</span></label>
                    <input type="date" name="tanggal_kembali" id="tgl_kembali" class="form-control"
                           value="<?= $_POST['tanggal_kembali'] ?? $tgl_hari_ini ?>"
                           max="<?= $tgl_hari_ini ?>" required>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold">Kondisi Buku <span class="text-danger">*</span></label>
                    <select name="kondisi_buku" id="kondisi_buku" class="form-select" required>
                        <option value="baik"        <?= (($_POST['kondisi_buku'] ?? '') === 'baik')         ? 'selected' : '' ?>>Baik</option>
                        <option value="rusak_ringan" <?= (($_POST['kondisi_buku'] ?? '') === 'rusak_ringan') ? 'selected' : '' ?>>Rusak Ringan (+Rp 25.000)</option>
                        <option value="rusak_berat"  <?= (($_POST['kondisi_buku'] ?? '') === 'rusak_berat')  ? 'selected' : '' ?>>Rusak Berat (+Rp 75.000)</option>
                        <option value="hilang"       <?= (($_POST['kondisi_buku'] ?? '') === 'hilang')       ? 'selected' : '' ?>>Hilang (+Rp 150.000)</option>
                    </select>
                </div>

                <div class="card bg-light border-0 mb-4 p-3" id="denda_info">
                    <div class="d-flex justify-content-between align-items-center">
                        <span class="fw-semibold">Total Denda</span>
                        <span class="fs-5 fw-bold text-danger" id="denda_total"><?= rupiah($denda_preview) ?></span>
                    </div>
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-success">
                        <i class="bi bi-check-lg me-1"></i> Konfirmasi Pengembalian
                    </button>
                    <a href="../peminjaman/index.php" class="btn btn-outline-secondary">Batal</a>
                </div>
            </form>
        </div>
    </div>
</div>

<?php
$batas = $pinjam['batas_kembali'];
$denda_per_hari = DENDA_PER_HARI;
$extra_js = <<<JS
<script>
const batas = '$batas';
const dendaHari = $denda_per_hari;
const kondisiDenda = { baik: 0, rusak_ringan: 25000, rusak_berat: 75000, hilang: 150000 };

function hitungDenda() {
    const tglKembali = document.getElementById('tgl_kembali').value;
    const kondisi    = document.getElementById('kondisi_buku').value;
    if (!tglKembali) return;

    const batasMs   = new Date(batas).getTime();
    const kembaliMs = new Date(tglKembali).getTime();
    const selisih   = Math.max(0, Math.ceil((kembaliMs - batasMs) / 86400000));
    const total     = (selisih * dendaHari) + (kondisiDenda[kondisi] || 0);

    document.getElementById('denda_total').textContent = 'Rp ' + total.toLocaleString('id-ID');
}

document.getElementById('tgl_kembali').addEventListener('change', hitungDenda);
document.getElementById('kondisi_buku').addEventListener('change', hitungDenda);
hitungDenda();
</script>
JS;
?>
<?php require_once '../../includes/footer.php'; ?>