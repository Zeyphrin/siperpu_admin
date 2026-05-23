<?php
// pages/buku/edit.php
require_once '../../config/db.php';

$id = (int)($_GET['id'] ?? 0);
if (!$id) { header('Location: index.php'); exit; }

$stmt = $conn->prepare("SELECT * FROM buku WHERE id_buku = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$buku = $stmt->get_result()->fetch_assoc();
if (!$buku) { header('Location: index.php'); exit; }

// Mengambil daftar kategori dari database untuk dropdown
$kategori_query = $conn->query("SELECT * FROM kategori ORDER BY nama_kategori ASC");

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $judul       = trim($_POST['judul'] ?? '');
    $pengarang   = trim($_POST['pengarang'] ?? '');
    $penerbit    = trim($_POST['penerbit'] ?? '');
    $tahun_terbit= (int)($_POST['tahun_terbit'] ?? 0);
    $id_kategori = (int)($_POST['id_kategori'] ?? 0); // Diubah menjadi id_kategori
    $stok        = (int)($_POST['stok'] ?? 0);

    if (!$judul)        $errors[] = 'Judul wajib diisi.';
    if (!$pengarang)    $errors[] = 'Pengarang wajib diisi.';
    if (!$penerbit)     $errors[] = 'Penerbit wajib diisi.';
    if (!$tahun_terbit) $errors[] = 'Tahun terbit wajib diisi.';
    if (!$id_kategori)  $errors[] = 'Kategori wajib dipilih.';
    if ($stok < 0)      $errors[] = 'Stok tidak boleh negatif.';

    if (empty($errors)) {
        // Query UPDATE disesuaikan untuk menggunakan id_kategori
        $stmt = $conn->prepare("UPDATE buku SET judul=?, pengarang=?, penerbit=?, tahun_terbit=?, id_kategori=?, stok=? WHERE id_buku=?");
        // ssssiii (4 string, 3 integer)
        $stmt->bind_param("ssssiii", $judul, $pengarang, $penerbit, $tahun_terbit, $id_kategori, $stok, $id);
        $stmt->execute();
        header('Location: index.php?msg=edit');
        exit;
    }
    // Re-populate from POST
    $buku = array_merge($buku, $_POST);
}
$page_title = 'Edit Buku';
require_once '../../includes/header.php';
?>
<?php require_once '../../includes/sidebar.php'; ?>

<div id="topbar">
    <button class="btn btn-sm btn-light me-3 d-md-none" id="sidebarToggle"><i class="bi bi-list fs-5"></i></button>
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item"><a href="index.php">Buku</a></li>
            <li class="breadcrumb-item active">Edit</li>
        </ol>
    </nav>
</div>

<div id="main">
    <div class="card" style="max-width:680px;">
        <div class="card-header bg-white py-3 border-bottom fw-bold">
            <i class="bi bi-pencil me-1 text-warning"></i> Edit Buku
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
                    <input type="text" name="judul" class="form-control" value="<?= htmlspecialchars($buku['judul']) ?>" required>
                </div>
                <div class="row g-3">
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">Pengarang</label>
                        <input type="text" name="pengarang" class="form-control" value="<?= htmlspecialchars($buku['pengarang']) ?>" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">Penerbit</label>
                        <input type="text" name="penerbit" class="form-control" value="<?= htmlspecialchars($buku['penerbit']) ?>" required>
                    </div>
                </div>
                <div class="row g-3">
                    <div class="col-md-4 mb-3">
                        <label class="form-label fw-semibold">Tahun Terbit</label>
                        <input type="number" name="tahun_terbit" class="form-control" min="1900" max="<?= date('Y') ?>"
                               value="<?= $buku['tahun_terbit'] ?>" required>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label fw-semibold">Kategori</label>
                        <select name="id_kategori" class="form-select" required>
                            <option value="">-- Pilih --</option>
                            <?php while ($kat = $kategori_query->fetch_assoc()): ?>
                                <option value="<?= $kat['id_kategori'] ?>" <?= (($buku['id_kategori'] ?? '') == $kat['id_kategori']) ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($kat['nama_kategori']) ?>
                                </option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label fw-semibold">Stok</label>
                        <input type="number" name="stok" class="form-control" min="0" value="<?= $buku['stok'] ?>" required>
                    </div>
                </div>
                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-warning"><i class="bi bi-save me-1"></i> Update</button>
                    <a href="index.php" class="btn btn-outline-secondary">Batal</a>
                </div>
            </form>
        </div>
    </div>
</div>
<?php require_once '../../includes/footer.php'; ?>