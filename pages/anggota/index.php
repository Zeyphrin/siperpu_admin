<?php
// pages/anggota/index.php
$page_title = 'Data Anggota';
require_once '../../includes/header.php';
require_once '../../config/db.php';

$msg = $_GET['msg'] ?? '';
$anggota = $conn->query("SELECT * FROM anggota ORDER BY nama ASC");
?>
<?php require_once '../../includes/sidebar.php'; ?>

<div id="topbar">
    <button class="btn btn-sm btn-light me-3 d-md-none" id="sidebarToggle"><i class="bi bi-list fs-5"></i></button>
    <span class="page-title">Data Anggota</span>
    <a href="tambah.php" class="btn btn-primary btn-sm ms-auto">
        <i class="bi bi-person-plus me-1"></i> Tambah Anggota
    </a>
</div>

<div id="main">
    <?php if ($msg === 'tambah'): ?>
        <div class="alert alert-success alert-dismissible fade show"><i class="bi bi-check-circle me-1"></i> Anggota berhasil ditambahkan! <button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
    <?php elseif ($msg === 'edit'): ?>
        <div class="alert alert-info alert-dismissible fade show"><i class="bi bi-check-circle me-1"></i> Data anggota berhasil diperbarui! <button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
    <?php elseif ($msg === 'hapus'): ?>
        <div class="alert alert-warning alert-dismissible fade show"><i class="bi bi-trash me-1"></i> Anggota berhasil dihapus! <button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
    <?php endif; ?>

    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover datatable">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Nama</th>
                            <th>No. Identitas</th>
                            <th>No. HP</th>
                            <th>Email</th>
                            <th>Alamat</th>
                            <th>Status Akun</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $no = 1; while ($a = $anggota->fetch_assoc()): ?>
                        <tr>
                            <td><?= $no++ ?></td>
                            <td><?= htmlspecialchars($a['nama']) ?></td>
                            <td><code><?= htmlspecialchars($a['no_identitas']) ?></code></td>
                            <td><?= htmlspecialchars($a['no_hp']) ?></td>
                            <td><?= htmlspecialchars($a['email']) ?></td>
                            <td class="small text-muted"><?= htmlspecialchars($a['alamat']) ?></td>
                            <td class="small"><?= htmlspecialchars($a['status_akun']) ?></td>
                            <td>
                                <a href="edit.php?id=<?= $a['id_anggota'] ?>" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i></a>
                                <a href="hapus.php?id=<?= $a['id_anggota'] ?>"
                                   class="btn btn-sm btn-outline-danger"
                                   onclick="return confirm('Yakin hapus anggota ini?')">
                                    <i class="bi bi-trash"></i>
                                </a>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<?php require_once '../../includes/footer.php'; ?>