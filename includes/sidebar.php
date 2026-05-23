<?php // includes/sidebar.php ?>
<div id="sidebar">
    <div class="sidebar-brand">
        <div class="icon"><i class="bi bi-book-half"></i></div>
        <div>
            <span>Perpustakaan</span>
            <small>Admin Panel</small>
        </div>
    </div>

    <nav class="sidebar-nav mt-2">
        <div class="nav-section">Utama</div>
        <a href="/siperpu_admin/pages/dashboard.php"
           class="nav-link <?= ($dir === 'pages' && $current === 'dashboard.php') ? 'active' : '' ?>">
            <i class="bi bi-grid-1x2"></i> Dashboard
        </a>

        <div class="nav-section mt-2">Koleksi</div>
        <a href="/siperpu_admin/pages/buku/index.php"
           class="nav-link <?= ($dir === 'buku') ? 'active' : '' ?>">
            <i class="bi bi-journals"></i> Data Buku
        </a>
        <a href="/siperpu_admin/pages/anggota/index.php"
           class="nav-link <?= ($dir === 'anggota') ? 'active' : '' ?>">
            <i class="bi bi-people"></i> Data Anggota
        </a>

        <div class="nav-section mt-2">Transaksi</div>
        <a href="/siperpu_admin/pages/peminjaman/index.php"
           class="nav-link <?= ($dir === 'peminjaman') ? 'active' : '' ?>">
            <i class="bi bi-arrow-left-right"></i> Peminjaman
        </a>
        <a href="/siperpu_admin/pages/pengembalian/index.php"
           class="nav-link <?= ($dir === 'pengembalian') ? 'active' : '' ?>">
            <i class="bi bi-arrow-return-left"></i> Pengembalian
        </a>
    </nav>

    <div class="sidebar-footer">
        <div class="d-flex align-items-center gap-2">
            <div class="bg-warning rounded-circle d-flex align-items-center justify-content-center"
                 style="width:34px;height:34px;">
                <i class="bi bi-person-fill text-dark"></i>
            </div>
            <div>
                <div class="admin-name"><?= htmlspecialchars($_SESSION['admin_nama']) ?></div>
                <div class="admin-role">Pustakawan</div>
            </div>
            <a href="/siperpu_admin/auth/logout.php" class="ms-auto text-white-50" title="Logout">
                <i class="bi bi-box-arrow-right fs-5"></i>
            </a>
        </div>
    </div>
</div>