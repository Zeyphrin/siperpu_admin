<?php
// pages/anggota/tambah.php

require_once '../../config/db.php';

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama        = trim($_POST['nama'] ?? '');
    $no_identitas= trim($_POST['no_identitas'] ?? '');
    $email       = trim($_POST['email'] ?? ''); // 1. Menangkap input email
    $no_hp       = trim($_POST['no_hp'] ?? '');
    $alamat      = trim($_POST['alamat'] ?? '');

    if (!$nama)         $errors[] = 'Nama wajib diisi.';
    if (!$no_identitas) $errors[] = 'No. identitas wajib diisi.';
    
    // (Opsional) Validasi format email jika user mengisi kolomnya
    if ($email && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Format email tidak valid.';
    }

    // Cek duplikat identitas
    $cek = $conn->prepare("SELECT id_anggota FROM anggota WHERE no_identitas=?");
    $cek->bind_param("s", $no_identitas);
    $cek->execute();
    if ($cek->get_result()->num_rows > 0) $errors[] = 'No. identitas sudah terdaftar.';

    if (empty($errors)) {
        // 2. Menambahkan email ke query INSERT dan bind_param ("sssss" karena ada 5 string)
        $stmt = $conn->prepare("INSERT INTO anggota (nama, no_identitas, email, no_hp, alamat) VALUES (?,?,?,?,?)");
        $stmt->bind_param("sssss", $nama, $no_identitas, $email, $no_hp, $alamat);
        $stmt->execute();
        header('Location: index.php?msg=tambah');
        exit;
    }
}
$page_title = 'Tambah Anggota';
require_once '../../includes/header.php';
?>
<?php require_once '../../includes/sidebar.php'; ?>

<div id="topbar">
    <button class="btn btn-sm btn-light me-3 d-md-none" id="sidebarToggle"><i class="bi bi-list fs-5"></i></button>
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item"><a href="index.php">Anggota</a></li>
            <li class="breadcrumb-item active">Tambah</li>
        </ol>
    </nav>
</div>

<div id="main">
    <div class="card" style="max-width:600px;">
        <div class="card-header bg-white py-3 border-bottom fw-bold">
            <i class="bi bi-person-plus me-1 text-success"></i> Tambah Anggota Baru
        </div>
        <div class="card-body">
            <?php if ($errors): ?>
                <div class="alert alert-danger"><ul class="mb-0"><?php foreach ($errors as $e) echo "<li>$e</li>"; ?></ul></div>
            <?php endif; ?>
            <form method="POST">
                <div class="mb-3">
                    <label class="form-label fw-semibold">Nama Lengkap <span class="text-danger">*</span></label>
                    <input type="text" name="nama" class="form-control" value="<?= htmlspecialchars($_POST['nama'] ?? '') ?>" required>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold">No. KTP / Identitas <span class="text-danger">*</span></label>
                    <input type="text" name="no_identitas" class="form-control" maxlength="20"
                           value="<?= htmlspecialchars($_POST['no_identitas'] ?? '') ?>" required>
                </div>
                
                <div class="mb-3">
                    <label class="form-label fw-semibold">Email</label>
                    <input type="email" name="email" class="form-control" value="<?= htmlspecialchars($_POST['email'] ?? '') ?>">
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">No. HP</label>
                    <input type="text" name="no_hp" class="form-control" value="<?= htmlspecialchars($_POST['no_hp'] ?? '') ?>">
                </div>
                <div class="mb-4">
                    <label class="form-label fw-semibold">Alamat</label>
                    <textarea name="alamat" class="form-control" rows="3"><?= htmlspecialchars($_POST['alamat'] ?? '') ?></textarea>
                </div>
                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-success"><i class="bi bi-save me-1"></i> Simpan</button>
                    <a href="index.php" class="btn btn-outline-secondary">Batal</a>
                </div>
            </form>
        </div>
    </div>
</div>
<?php require_once '../../includes/footer.php'; ?>

