<?php
// pages/peminjaman/index.php
$page_title = 'Data Peminjaman';
require_once __DIR__ . '/../../includes/header.php';
require_once __DIR__ . '/../../config/db.php';

$msg = $_GET['msg'] ?? '';

// Update status terlambat otomatis
$conn->query("UPDATE peminjaman SET status='terlambat' WHERE status='dipinjam' AND batas_kembali < CURDATE()");

// Menggunakan LEFT JOIN pada admins agar data Reservasi (id_admin = NULL) tetap muncul
$peminjaman = $conn->query("
    SELECT p.*, b.judul, a.nama AS anggota, adm.nama AS admin_nama
    FROM peminjaman p
    JOIN buku b ON p.id_buku = b.id_buku
    JOIN anggota a ON p.id_anggota = a.id_anggota
    LEFT JOIN admins adm ON p.id_admin = adm.id_admin 
    ORDER BY p.id_peminjaman DESC
");
?>
<?php require_once __DIR__ . '/../../includes/sidebar.php'; ?>

<div id="topbar">
    <button class="btn btn-sm btn-light me-3 d-md-none" id="sidebarToggle"><i class="bi bi-list fs-5"></i></button>
    <span class="page-title">Data Peminjaman</span>
    <a href="tambah.php" class="btn btn-primary btn-sm ms-auto">
        <i class="bi bi-plus-lg me-1"></i> Catat Peminjaman
    </a>
</div>

<div id="main">

    <?php if ($msg === 'tambah'): ?>
        <div class="alert alert-success alert-dismissible fade show"><i class="bi bi-check-circle me-1"></i> Peminjaman berhasil dicatat! <button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
    <?php elseif ($msg === 'status_updated'): ?>
        <div class="alert alert-info alert-dismissible fade show"><i class="bi bi-check-circle me-1"></i> Status peminjaman berhasil diperbarui! <button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
    <?php elseif ($msg === 'sudah_kembali'): ?>
        <div class="alert alert-warning alert-dismissible fade show"><i class="bi bi-exclamation-triangle me-1"></i> Buku ini sudah dikembalikan, status tidak bisa diubah. <button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
    <?php elseif ($msg === 'tidak_ditemukan'): ?>
        <div class="alert alert-danger alert-dismissible fade show"><i class="bi bi-x-circle me-1"></i> Data peminjaman tidak ditemukan! <button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
    <?php elseif ($msg === 'error'): ?>
        <div class="alert alert-danger alert-dismissible fade show"><i class="bi bi-x-circle me-1"></i> Terjadi kesalahan, coba lagi. <button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
    <?php endif; ?>

    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover datatable">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Buku</th>
                            <th>Anggota</th>
                            <th>Tgl Pinjam</th>
                            <th>Batas Kembali</th>
                            <th>Sisa Hari</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $no = 1; while ($p = $peminjaman->fetch_assoc()): ?>
                        <?php
                            $status_lower = strtolower($p['status']);

                            // Mencegah error perhitungan hari jika batas_kembali masih NULL (karena Reservasi)
                            $sisa = 0;
                            if ($p['batas_kembali']) {
                                $sisa = (strtotime($p['batas_kembali']) - strtotime(date('Y-m-d'))) / 86400;
                            }
                            
                            // Penyesuaian warna badge untuk semua status
                            $badge = match($status_lower) {
                                'reservasi'   => 'bg-info text-dark',
                                'dipinjam'    => 'bg-warning text-dark',
                                'terlambat'   => 'bg-danger', 
                                'dikembalikan'=> 'bg-success',
                                'batal'       => 'bg-dark',
                                default       => 'bg-secondary'
                            };

                            // Menambahkan class table-danger aja biar nggak ngerusak padding
                            $row_class = ($status_lower === 'terlambat') ? 'table-danger' : '';
                        ?>
                        <tr class="<?= $row_class ?>">
                            <td><?= $no++ ?></td>
                            <td class="small fw-semibold">
                                <?php if ($status_lower === 'terlambat'): ?>
                                    <span class="text-danger me-1" title="Terlambat"><i class="bi bi-exclamation-triangle-fill"></i></span>
                                <?php endif; ?>
                                <?= htmlspecialchars($p['judul']) ?>
                            </td>
                            <td class="small"><?= htmlspecialchars($p['anggota']) ?></td>
                            <td class="small"><?= $p['tanggal_pinjam'] ? tgl_indo($p['tanggal_pinjam']) : '-' ?></td>
                            <td class="small"><?= $p['batas_kembali'] ? tgl_indo($p['batas_kembali']) : '-' ?></td>
                            <td class="small">
                                <?php if ($status_lower === 'reservasi'): ?>
                                    <span class="text-muted fst-italic">Menunggu Diambil</span>
                                <?php elseif ($status_lower === 'dikembalikan' || $status_lower === 'batal'): ?>
                                    <span class="text-muted">—</span>
                                <?php elseif ($sisa < 0): ?>
                                    <span class="text-danger fw-bold"><?= abs((int)$sisa) ?> hari lewat</span>
                                <?php else: ?>
                                    <span class="text-success"><?= (int)$sisa ?> hari lagi</span>
                                <?php endif; ?>
                            </td>
                            <td><span class="badge <?= $badge ?>"><?= ucfirst($p['status']) ?></span></td>
                            <td>
                                <div class="d-flex gap-1">
                                    <?php if ($status_lower === 'reservasi'): ?>
                                        <a href="konfirmasi.php?id=<?= $p['id_peminjaman'] ?>" class="btn btn-sm btn-primary" title="Konfirmasi Pengambilan">
                                            <i class="bi bi-check2-circle"></i> Konfirmasi
                                        </a>

                                    <?php elseif ($status_lower === 'dikembalikan' || $status_lower === 'batal'): ?>
                                        <span class="text-muted small fw-semibold fst-italic">
                                            <i class="bi bi-lock-fill"></i> Selesai
                                        </span>

                                    <?php else: ?>
                                        <a href="../pengembalian/proses.php?id_pinjam=<?= $p['id_peminjaman'] ?>" class="btn btn-sm btn-outline-success" title="Proses Pengembalian">
                                            <i class="bi bi-arrow-return-left"></i>
                                        </a>
                                        
                                        <div class="dropdown">
                                            <button class="btn btn-sm btn-outline-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown" title="Ubah Status">
                                                <i class="bi bi-pencil-square"></i>
                                            </button>
                                            <ul class="dropdown-menu dropdown-menu-end shadow-sm">
                                                <li><span class="dropdown-header small">Ubah Status</span></li>
                                                <?php if ($status_lower !== 'dipinjam'): ?>
                                                <li><a class="dropdown-item small" href="update_status.php?id=<?= $p['id_peminjaman'] ?>&status=dipinjam"><i class="bi bi-arrow-left-right me-1 text-warning"></i> Dipinjam</a></li>
                                                <?php endif; ?>
                                                <?php if ($status_lower !== 'terlambat'): ?>
                                                <li><a class="dropdown-item small" href="update_status.php?id=<?= $p['id_peminjaman'] ?>&status=terlambat"><i class="bi bi-exclamation-triangle me-1 text-danger"></i> Terlambat</a></li>
                                                <?php endif; ?>
                                            </ul>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<?php require_once __DIR__ . '/../../includes/footer.php'; ?>