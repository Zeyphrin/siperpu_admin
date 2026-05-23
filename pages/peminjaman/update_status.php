        <?php
        // pages/peminjaman/update_status.php
        require_once __DIR__ . '/../../config/db.php';

        $id = (int)($_GET['id'] ?? 0);
        $status_baru = $_GET['status'] ?? '';

        $allowed_status = ['dipinjam', 'terlambat'];

        if (!$id || !in_array($status_baru, $allowed_status)) {
            header('Location: index.php?msg=error');
            exit;
        }

        // Ambil data peminjaman saat ini
        $stmt = $conn->prepare("SELECT * FROM peminjaman WHERE id_peminjaman = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $pinjam = $stmt->get_result()->fetch_assoc();

        if (!$pinjam) {
            header('Location: index.php?msg=tidak_ditemukan');
            exit;
        }

        // Jangan update jika sudah dikembalikan
        if ($pinjam['status'] === 'dikembalikan') {
            header('Location: index.php?msg=sudah_kembali');
            exit;
        }

        // Update status
        $upd = $conn->prepare("UPDATE peminjaman SET status = ? WHERE id_peminjaman = ?");
        $upd->bind_param("si", $status_baru, $id);
        $upd->execute();

        header('Location: index.php?msg=status_updated');
        exit;
        ?>