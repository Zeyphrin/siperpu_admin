<?php
// pages/pengembalian/index.php

require_once '../../config/db.php';

// --- LOGIKA PROSES PEMBAYARAN DENDA ---
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['bayar_denda'])) {
    $id_pengembalian = (int)$_POST['id_pengembalian'];
    
    // Update status_denda dari 'Belum Dibayar' menjadi 'Lunas'
    $stmt = $conn->prepare("UPDATE pengembalian SET status_denda = 'Lunas' WHERE id_pengembalian = ?");
    $stmt->bind_param("i", $id_pengembalian);
    
    if ($stmt->execute()) {
        header('Location: index.php?msg=bayar_sukses');
        exit;
    } else {
        header('Location: index.php?msg=error');
        exit;
    }
}
// --------------------------------------

$msg = $_GET['msg'] ?? '';

$data = $conn->query("
    SELECT pen.*, p.tanggal_pinjam, p.batas_kembali,
           b.judul, a.nama AS anggota
    FROM pengembalian pen
    JOIN peminjaman p ON pen.id_peminjaman = p.id_peminjaman
    JOIN buku b ON p.id_buku = b.id_buku
    JOIN anggota a ON p.id_anggota = a.id_anggota
    ORDER BY pen.id_pengembalian DESC
");
$page_title = 'Data Pengembalian';
require_once '../../includes/header.php';
?>
<?php require_once '../../includes/sidebar.php'; ?>

<div id="topbar">
    <button class="btn btn-sm btn-light me-3 d-md-none" id="sidebarToggle"><i class="bi bi-list fs-5"></i></button>
    <span class="page-title">Data Pengembalian</span>
</div>

<div id="main">
    <?php if ($msg === 'sukses'): ?>
        <div class="alert alert-success alert-dismissible fade show"><i class="bi bi-check-circle me-1"></i> Pengembalian berhasil diproses! <button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
    <?php elseif ($msg === 'bayar_sukses'): ?>
        <div class="alert alert-success alert-dismissible fade show"><i class="bi bi-check-circle me-1"></i> Pembayaran denda berhasil diproses dan dicatat! <button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
    <?php elseif ($msg === 'error'): ?>
        <div class="alert alert-danger alert-dismissible fade show"><i class="bi bi-x-circle me-1"></i> Gagal memproses pembayaran. Coba lagi. <button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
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
                            <th>Tgl Kembali</th>
                            <th>Kondisi</th>
                            <th>Denda</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $no = 1; while ($r = $data->fetch_assoc()): ?>
                        <tr>
                            <td><?= $no++ ?></td>
                            <td class="small fw-semibold"><?= htmlspecialchars($r['judul']) ?></td>
                            <td class="small"><?= htmlspecialchars($r['anggota']) ?></td>
                            <td class="small"><?= tgl_indo($r['tanggal_pinjam']) ?></td>
                            <td class="small"><?= tgl_indo($r['batas_kembali']) ?></td>
                            <td class="small"><?= tgl_indo($r['tanggal_kembali']) ?></td>
                            <td>
                                <?php
                                $badge_kondisi = match($r['kondisi_buku']) {
                                    'baik'        => 'bg-success',
                                    'rusak_ringan'=> 'bg-warning text-dark',
                                    'rusak_berat' => 'bg-danger',
                                    'hilang'      => 'bg-dark',
                                    default       => 'bg-secondary'
                                };
                                $label_kondisi = match($r['kondisi_buku']) {
                                    'baik'        => 'Baik',
                                    'rusak_ringan'=> 'Rusak Ringan',
                                    'rusak_berat' => 'Rusak Berat',
                                    'hilang'      => 'Hilang',
                                    default       => $r['kondisi_buku']
                                };
                                ?>
                                <span class="badge <?= $badge_kondisi ?>"><?= $label_kondisi ?></span>
                            </td>
                            <td>
                                <span class="fw-semibold <?= $r['denda'] > 0 ? 'text-danger' : 'text-success' ?>">
                                    <?= rupiah($r['denda']) ?>
                                </span>
                                
                                <?php if ($r['denda'] > 0): ?>
                                    <div class="mt-1">
                                        <?php if ($r['status_denda'] === 'Belum Dibayar'): ?>
                                            <button type="button" class="btn btn-sm btn-outline-danger py-0 px-2 small"
                                                    data-bs-toggle="modal" 
                                                    data-bs-target="#modalBayarDenda"
                                                    data-id="<?= $r['id_pengembalian'] ?>"
                                                    data-denda="<?= rupiah($r['denda']) ?>"
                                                    data-buku="<?= htmlspecialchars($r['judul']) ?>"
                                                    data-anggota="<?= htmlspecialchars($r['anggota']) ?>">
                                                <i class="bi bi-cash-coin"></i> Bayar
                                            </button>
                                        <?php else: ?>
                                            <span class="badge bg-success small py-1 px-2"><i class="bi bi-check-lg"></i> Lunas</span>
                                        <?php endif; ?>
                                    </div>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="modalBayarDenda" tabindex="-1" aria-labelledby="modalBayarDendaLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" style="max-width: 450px;">
        <div class="modal-content">
            <form method="POST">
                <div class="modal-header">
                    <h5 class="modal-title fw-bold" id="modalBayarDendaLabel">
                        <i class="bi bi-cash-coin text-danger me-1"></i> Pelunasan Denda
                    </h5>
                    <button type="button" class="btn-close" data-bs-with="modal" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="id_pengembalian" id="pembayaran-id">
                    
                    <div class="mb-2">
                        <label class="text-muted small d-block mb-0">Nama Anggota</label>
                        <span id="pembayaran-anggota" class="fw-bold text-dark"></span>
                    </div>
                    <div class="mb-3">
                        <label class="text-muted small d-block mb-0">Judul Buku</label>
                        <span id="pembayaran-buku" class="text-dark small fw-semibold"></span>
                    </div>
                    
                    <div class="alert alert-danger py-2 px-3 mb-3 border-0 rounded-3">
                        <label class="fw-semibold small d-block text-danger-emphasis mb-0">Total Denda Wajib Bayar</label>
                        <span id="pembayaran-denda" class="fs-4 fw-bold"></span>
                    </div>
                    
                    <div class="mb-1">
                        <label class="form-label fw-semibold small">Metode Pembayaran <span class="text-danger">*</span></label>
                        <select name="metode_pembayaran" class="form-select" required>
                            <option value="Tunai">Tunai (Cash di Loket)</option>
                            <option value="Non-Tunai">Non-Tunai (QRIS / Transfer)</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer py-2">
                    <button type="button" class="btn btn-sm btn-outline-secondary" data-bs-with="modal" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" name="bayar_denda" class="btn btn-sm btn-danger px-3">
                        <i class="bi bi-check-lg"></i> Oke, Konfirmasi Lunas
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const modalBayar = document.getElementById('modalBayarDenda');
    if (modalBayar) {
        modalBayar.addEventListener('show.bs.modal', function (event) {
            const button = event.relatedTarget;
            
            // Ekstrak data dari atribut tombol asal klik
            const id = button.getAttribute('data-id');
            const denda = button.getAttribute('data-denda');
            const buku = button.getAttribute('data-buku');
            const anggota = button.getAttribute('data-anggota');
            
            // Injeksikan data ke dalam komponen modal
            modalBayar.querySelector('#pembayaran-id').value = id;
            modalBayar.querySelector('#pembayaran-denda').textContent = denda;
            modalBayar.querySelector('#pembayaran-buku').textContent = buku;
            modalBayar.querySelector('#pembayaran-anggota').textContent = anggota;
        });
    }
});
</script>

<?php require_once '../../includes/footer.php'; ?>