<?php
// pages/anggota/edit.php

require_once '../../config/db.php';

$id = (int)($_GET['id'] ?? 0);
if (!$id) { header('Location: index.php'); exit; }

$stmt = $conn->prepare("SELECT * FROM anggota WHERE id_anggota=?");
$stmt->bind_param("i", $id);
$stmt->execute();
$anggota = $stmt->get_result()->fetch_assoc();
if (!$anggota) { header('Location: index.php'); exit; }

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama        = trim($_POST['nama'] ?? '');
    $no_identitas= trim($_POST['no_identitas'] ?? '');
    $no_hp       = trim($_POST['no_hp'] ?? '');
    $alamat      = trim($_POST['alamat'] ?? '');
    $status_akun = $_POST['status_akun'] ?? 'Aktif'; // Tambahan penangkap data status

    if (!$nama)         $errors[] = 'Nama wajib diisi.';
    if (!$no_identitas) $errors[] = 'No. identitas wajib diisi.';

    // Cek duplikat kecuali diri sendiri
    $cek = $conn->prepare("SELECT id_anggota FROM anggota WHERE no_identitas=? AND id_anggota!=?");
    $cek->bind_param("si", $no_identitas, $id);
    $cek->execute();
    if ($cek->get_result()->num_rows > 0) $errors[] = 'No. identitas sudah digunakan anggota lain.';

    if (empty($errors)) {
        // PERBAIKAN: Menambahkan status_akun ke dalam query UPDATE
        $stmt = $conn->prepare("UPDATE anggota SET nama=?, no_identitas=?, no_hp=?, alamat=?, status_akun=? WHERE id_anggota=?");
        // sssssi = 5 string (nama, identitas, hp, alamat, status) + 1 integer (id)
        $stmt->bind_param("sssssi", $nama, $no_identitas, $no_hp, $alamat, $status_akun, $id);
        $stmt->execute();
        header('Location: index.php?msg=edit');
        exit;
    }
    $anggota = array_merge($anggota, $_POST);
}
$page_title = 'Edit Anggota';
require_once '../../includes/header.php';
?>
<?php require_once '../../includes/sidebar.php'; ?>

<div id="topbar">
    <button class="btn btn-sm btn-light me-3 d-md-none" id="sidebarToggle"><i class="bi bi-list fs-5"></i></button>
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item"><a href="index.php">Anggota</a></li>
            <li class="breadcrumb-item active">Edit</li>
        </ol>
    </nav>
</div>

<div id="main">
    <div class="card" style="max-width:600px;">
        <div class="card-header bg-white py-3 border-bottom fw-bold">
            <i class="bi bi-pencil me-1 text-warning"></i> Edit Data Anggota
        </div>
        <div class="card-body">
            <?php if ($errors): ?>
                <div class="alert alert-danger"><ul class="mb-0"><?php foreach ($errors as $e) echo "<li>$e</li>"; ?></ul></div>
            <?php endif; ?>
            <form method="POST">
                <div class="mb-3">
                    <label class="form-label fw-semibold">Nama Lengkap <span class="text-danger">*</span></label>
                    <input type="text" name="nama" class="form-control" value="<?= htmlspecialchars($anggota['nama']) ?>" required>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold">No. Identitas <span class="text-danger">*</span></label>
                    <input type="text" name="no_identitas" class="form-control" maxlength="20"
                           value="<?= htmlspecialchars($anggota['no_identitas']) ?>" required>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold">No. HP</label>
                    <input type="text" name="no_hp" class="form-control" value="<?= htmlspecialchars($anggota['no_hp']) ?>">
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold">Alamat</label>
                    <textarea name="alamat" class="form-control" rows="3"><?= htmlspecialchars($anggota['alamat']) ?></textarea>
                </div>
                
                <div class="mb-4">
                    <label class="form-label fw-semibold">Status Keanggotaan</label>
                    <select name="status_akun" class="form-select">
                        <option value="Aktif" <?= $anggota['status_akun'] === 'Aktif' ? 'selected' : '' ?>>Aktif</option>
                        <option value="Diblokir" <?= $anggota['status_akun'] === 'Diblokir' ? 'selected' : '' ?>>Nonaktif (Diblokir)</option>
                    </select>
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