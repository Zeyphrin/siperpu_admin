<?php
// pages/dashboard.php
$page_title = 'Dashboard — Admin Perpustakaan';
require_once '../includes/header.php';
require_once '../config/db.php';

// Statistik
$total_buku     = $conn->query("SELECT COUNT(*) FROM buku")->fetch_row()[0];
$total_anggota  = $conn->query("SELECT COUNT(*) FROM anggota")->fetch_row()[0];
$total_pinjam   = $conn->query("SELECT COUNT(*) FROM peminjaman WHERE status='dipinjam'")->fetch_row()[0];
$total_terlambat= $conn->query("SELECT COUNT(*) FROM peminjaman WHERE status='terlambat' OR (status='dipinjam' AND batas_kembali < CURDATE())")->fetch_row()[0];

// Peminjaman terbaru
$recent = $conn->query("
    SELECT p.id_peminjaman, b.judul, a.nama AS anggota,
           p.tanggal_pinjam, p.batas_kembali, p.status
    FROM peminjaman p
    JOIN buku b ON p.id_buku = b.id_buku
    JOIN anggota a ON p.id_anggota = a.id_anggota
    ORDER BY p.id_peminjaman DESC LIMIT 8
");

// Buku stok menipis
$stok_menipis = $conn->query("SELECT judul, stok FROM buku WHERE stok <= 2 ORDER BY stok ASC LIMIT 5");
?>
<?php require_once '../includes/sidebar.php'; ?>

<div id="topbar">
    <button class="btn btn-sm btn-light me-3 d-md-none" id="sidebarToggle">
        <i class="bi bi-list fs-5"></i>
    </button>
    <span class="page-title">Dashboard</span>
    <div class="ms-auto text-muted small"><?= date('l, d F Y') ?></div>
</div>

<div id="main">

    <!-- Stat Cards -->
    <div class="row g-3 mb-4">
        <div class="col-6 col-xl-3">
            <div class="card stat-card">
                <div class="card-body d-flex align-items-center gap-3">
                    <div class="stat-icon" style="background:#dbeafe;color:#1d4ed8;">
                        <i class="bi bi-journals"></i>
                    </div>
                    <div>
                        <div class="fw-bold fs-4"><?= $total_buku ?></div>
                        <div class="text-muted small">Total Buku</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-6 col-xl-3">
            <div class="card stat-card">
                <div class="card-body d-flex align-items-center gap-3">
                    <div class="stat-icon" style="background:#dcfce7;color:#16a34a;">
                        <i class="bi bi-people"></i>
                    </div>
                    <div>
                        <div class="fw-bold fs-4"><?= $total_anggota ?></div>
                        <div class="text-muted small">Total Anggota</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-6 col-xl-3">
            <div class="card stat-card">
                <div class="card-body d-flex align-items-center gap-3">
                    <div class="stat-icon" style="background:#fef9c3;color:#ca8a04;">
                        <i class="bi bi-arrow-left-right"></i>
                    </div>
                    <div>
                        <div class="fw-bold fs-4"><?= $total_pinjam ?></div>
                        <div class="text-muted small">Sedang Dipinjam</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-6 col-xl-3">
            <div class="card stat-card">
                <div class="card-body d-flex align-items-center gap-3">
                    <div class="stat-icon" style="background:#fee2e2;color:#dc2626;">
                        <i class="bi bi-exclamation-triangle"></i>
                    </div>
                    <div>
                        <div class="fw-bold fs-4"><?= $total_terlambat ?></div>
                        <div class="text-muted small">Terlambat</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-3">
        <!-- Peminjaman Terbaru -->
        <div class="col-lg-8">
            <div class="card">
                <div class="card-header bg-white border-bottom d-flex align-items-center justify-content-between py-3">
                    <span class="fw-bold">Peminjaman Terbaru</span>
                    <a href="peminjaman/index.php" class="btn btn-sm btn-outline-primary">Lihat Semua</a>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead>
                                <tr>
                                    <th>Buku</th>
                                    <th>Anggota</th>
                                    <th>Tgl Pinjam</th>
                                    <th>Batas</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                            <?php while ($r = $recent->fetch_assoc()): ?>
                                <?php
                                    $terlambat = ($r['status'] === 'dipinjam' && $r['batas_kembali'] < date('Y-m-d'));
                                    $statusLabel = $terlambat ? 'terlambat' : $r['status'];
                                    $badge = match($statusLabel) {
                                        'dipinjam'    => 'bg-warning text-dark',
                                        'terlambat'   => 'bg-danger',
                                        'dikembalikan'=> 'bg-success',
                                        default       => 'bg-secondary'
                                    };
                                ?>
                                <tr>
                                    <td class="small"><?= htmlspecialchars($r['judul']) ?></td>
                                    <td class="small"><?= htmlspecialchars($r['anggota']) ?></td>
                                    <td class="small"><?= tgl_indo($r['tanggal_pinjam']) ?></td>
                                    <td class="small"><?= tgl_indo($r['batas_kembali']) ?></td>
                                    <td><span class="badge <?= $badge ?>"><?= ucfirst($statusLabel) ?></span></td>
                                </tr>
                            <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Stok Menipis -->
        <div class="col-lg-4">
            <div class="card">
                <div class="card-header bg-white border-bottom py-3">
                    <span class="fw-bold"><i class="bi bi-exclamation-circle text-warning me-1"></i>Stok Menipis</span>
                </div>
                <div class="card-body p-0">
                    <?php if ($stok_menipis->num_rows === 0): ?>
                        <p class="text-muted text-center py-3 small">Semua stok aman 🎉</p>
                    <?php else: ?>
                    <ul class="list-group list-group-flush">
                        <?php while ($s = $stok_menipis->fetch_assoc()): ?>
                        <li class="list-group-item d-flex justify-content-between align-items-center small">
                            <span><?= htmlspecialchars($s['judul']) ?></span>
                            <span class="badge bg-danger rounded-pill"><?= $s['stok'] ?></span>
                        </li>
                        <?php endwhile; ?>
                    </ul>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="card mt-3">
                <div class="card-header bg-white border-bottom py-3">
                    <span class="fw-bold">Aksi Cepat</span>
                </div>
                <div class="card-body d-grid gap-2">
                    <a href="buku/tambah.php" class="btn btn-outline-primary btn-sm">
                        <i class="bi bi-plus-circle me-1"></i> Tambah Buku
                    </a>
                    <a href="anggota/tambah.php" class="btn btn-outline-success btn-sm">
                        <i class="bi bi-person-plus me-1"></i> Tambah Anggota
                    </a>
                    <a href="peminjaman/tambah.php" class="btn btn-outline-warning btn-sm">
                        <i class="bi bi-arrow-left-right me-1"></i> Catat Peminjaman
                    </a>
                </div>
            </div>
        </div>
    </div>

</div>

<?php require_once '../includes/footer.php'; ?>