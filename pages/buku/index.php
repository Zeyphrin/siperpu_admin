<?php
// pages/buku/index.php
$page_title = 'Data Buku';
require_once '../../includes/header.php';
require_once '../../config/db.php';

$msg = $_GET['msg'] ?? '';

$buku = $conn->query("
    SELECT buku.*, kategori.nama_kategori AS kategori 
    FROM buku 
    LEFT JOIN kategori ON buku.id_kategori = kategori.id_kategori 
    ORDER BY buku.judul ASC
");
?>
<?php require_once '../../includes/sidebar.php'; ?>

<div id="topbar">
    <button class="btn btn-sm btn-light me-3 d-md-none" id="sidebarToggle"><i class="bi bi-list fs-5"></i></button>
    <span class="page-title">Data Buku</span>
    <a href="tambah.php" class="btn btn-primary btn-sm ms-auto">
        <i class="bi bi-plus-lg me-1"></i> Tambah Buku
    </a>
</div>

<div id="main">
    <?php if ($msg === 'tambah'): ?>
        <div class="alert alert-success alert-dismissible fade show"><i class="bi bi-check-circle me-1"></i> Buku berhasil ditambahkan! <button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
    <?php elseif ($msg === 'edit'): ?>
        <div class="alert alert-info alert-dismissible fade show"><i class="bi bi-check-circle me-1"></i> Buku berhasil diperbarui! <button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
    <?php elseif ($msg === 'hapus'): ?>
        <div class="alert alert-warning alert-dismissible fade show"><i class="bi bi-trash me-1"></i> Buku berhasil dihapus! <button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
    <?php endif; ?>

    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover datatable">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Judul</th>
                            <th>Pengarang</th>
                            <th>Penerbit</th>
                            <th>Tahun</th>
                            <th>Kategori</th>
                            <th>Stok</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $no = 1; while ($b = $buku->fetch_assoc()): ?>
                        <tr>
                            <td><?= $no++ ?></td>
                            <td><?= htmlspecialchars($b['judul']) ?></td>
                            <td><?= htmlspecialchars($b['pengarang']) ?></td>
                            <td><?= htmlspecialchars($b['penerbit']) ?></td>
                            <td><?= $b['tahun_terbit'] ?></td>
                            <td><span class="badge bg-secondary"><?= htmlspecialchars($b['kategori']) ?></span></td>
                            <td>
                                <span class="badge <?= $b['stok'] <= 2 ? 'bg-danger' : ($b['stok'] <= 5 ? 'bg-warning text-dark' : 'bg-success') ?>">
                                    <?= $b['stok'] ?>
                                </span>
                            </td>
                            <td>
                                <a href="edit.php?id=<?= $b['id_buku'] ?>" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i></a>
                                <a href="hapus.php?id=<?= $b['id_buku'] ?>"
                                   class="btn btn-sm btn-outline-danger"
                                   onclick="return confirm('Yakin hapus buku ini?')">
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