<?php
// pages/buku/tambah.php
require_once '../../config/db.php';

$errors = [];

// Mengambil daftar kategori dari database untuk dropdown
$kategori_query = $conn->query("SELECT * FROM kategori ORDER BY nama_kategori ASC");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $judul       = trim($_POST['judul'] ?? '');
    $pengarang   = trim($_POST['pengarang'] ?? '');
    $penerbit    = trim($_POST['penerbit'] ?? '');
    $tahun_terbit= (int)($_POST['tahun_terbit'] ?? 0);
    $id_kategori = (int)($_POST['id_kategori'] ?? 0); // Diubah menjadi id_kategori
    $stok        = (int)($_POST['stok'] ?? 0);

    if (!$judul)       $errors[] = 'Judul wajib diisi.';
    if (!$pengarang)   $errors[] = 'Pengarang wajib diisi.';
    if (!$penerbit)    $errors[] = 'Penerbit wajib diisi.';
    if (!$tahun_terbit)$errors[] = 'Tahun terbit wajib diisi.';
    if (!$id_kategori) $errors[] = 'Kategori wajib dipilih.';
    if ($stok < 0)     $errors[] = 'Stok tidak boleh negatif.';

    if (empty($errors)) {
        // Query diubah untuk memasukkan id_kategori. 
        // bind_param diubah menjadi "ssssii" karena id_kategori dan stok adalah integer
        $stmt = $conn->prepare("INSERT INTO buku (judul, pengarang, penerbit, tahun_terbit, id_kategori, stok) VALUES (?,?,?,?,?,?)");
        $stmt->bind_param("ssssii", $judul, $pengarang, $penerbit, $tahun_terbit, $id_kategori, $stok);
        $stmt->execute();
        header('Location: index.php?msg=tambah');
        exit;
    }
}
$page_title = 'Tambah Buku';
require_once '../../includes/header.php';
?>
<?php require_once '../../includes/sidebar.php'; ?>

<div id="topbar">
    <button class="btn btn-sm btn-light me-3 d-md-none" id="sidebarToggle"><i class="bi bi-list fs-5"></i></button>
    <nav aria-label="breadcrumb" class="ms-0">
        <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item"><a href="index.php">Buku</a></li>
            <li class="breadcrumb-item active">Tambah</li>
        </ol>
    </nav>
</div>

<div id="main">
    <div class="card" style="max-width:680px;">
        <div class="card-header bg-white py-3 border-bottom fw-bold">
            <i class="bi bi-plus-circle me-1 text-primary"></i> Tambah Buku Baru
        </div>
        <div class="card-body">
            <?php if ($errors): ?>
                <div class="alert alert-danger">
                    <ul class="mb-0"><?php foreach ($errors as $e) echo "<li>$e</li>"; ?></ul>
                </div>
            <?php endif; ?>

            <form method="POST">
                <div class="mb-3">
                    <label class="form-label fw-semibold">Judul Buku <span class="text-danger">*</span></label>
                    <input type="text" name="judul" class="form-control" value="<?= htmlspecialchars($_POST['judul'] ?? '') ?>" required>
                </div>
                <div class="row g-3">
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">Pengarang <span class="text-danger">*</span></label>
                        <input type="text" name="pengarang" class="form-control" value="<?= htmlspecialchars($_POST['pengarang'] ?? '') ?>" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">Penerbit <span class="text-danger">*</span></label>
                        <input type="text" name="penerbit" class="form-control" value="<?= htmlspecialchars($_POST['penerbit'] ?? '') ?>" required>
                    </div>
                </div>
                <div class="row g-3">
                    <div class="col-md-4 mb-3">
                        <label class="form-label fw-semibold">Tahun Terbit <span class="text-danger">*</span></label>
                        <input type="number" name="tahun_terbit" class="form-control" min="1900" max="<?= date('Y') ?>"
                               value="<?= htmlspecialchars($_POST['tahun_terbit'] ?? date('Y')) ?>" required>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label fw-semibold">Kategori <span class="text-danger">*</span></label>
                        <select name="id_kategori" class="form-select" required>
                            <option value="">-- Pilih --</option>
                            <?php while ($kat = $kategori_query->fetch_assoc()): ?>
                                <option value="<?= $kat['id_kategori'] ?>" <?= (($_POST['id_kategori'] ?? '') == $kat['id_kategori']) ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($kat['nama_kategori']) ?>
                                </option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label fw-semibold">Stok <span class="text-danger">*</span></label>
                        <input type="number" name="stok" class="form-control" min="0"
                               value="<?= htmlspecialchars($_POST['stok'] ?? '0') ?>" required>
                    </div>
                </div>
                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary"><i class="bi bi-save me-1"></i> Simpan</button>
                    <a href="index.php" class="btn btn-outline-secondary">Batal</a>
                </div>
            </form>
        </div>
    </div>
</div>
<?php require_once '../../includes/footer.php'; ?>