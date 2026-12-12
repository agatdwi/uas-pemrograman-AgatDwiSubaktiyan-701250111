<?php
session_start();
require_once 'SirkulasiPerpus.php';

$sirkulasi  = new SirkulasiPerpus("Sirkulasi & Denda Perpustakaan");
$notifikasi = null;

// Proses Input Form
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['catat'])) {
        $notifikasi = $sirkulasi->catatPeminjaman(
            $_POST['peminjam'] ?? '',
            $_POST['tipe_anggota'] ?? 'Umum',
            $_POST['judul_buku'] ?? '',
            $_POST['lama_pinjam'] ?? 0
        );
    } elseif (isset($_POST['kembali'])) {
        $notifikasi = $sirkulasi->tandaiKembali((int)$_POST['index']);
    } elseif (isset($_POST['hapus'])) {
        $notifikasi = $sirkulasi->hapusTransaksi((int)($_POST['index'] ?? -1));
    }
}

$filterAktif = $_GET['filter'] ?? 'Semua';
$daftarTransaksi = $sirkulasi->getDaftarTransaksi($filterAktif);
$ringkasan = $sirkulasi->hitungRingkasan();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($sirkulasi->getNamaPerpus()) ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container py-4">
    <div class="mb-4 pb-3 border-bottom">
        <h3 class="fw-bold mb-1"><?= htmlspecialchars($sirkulasi->getNamaPerpus()) ?></h3>
        <small class="text-muted">UAS Pemrograman Web 2 — Sistem Manajemen Perpustakaan (PHP OOP)</small>
    </div>

<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <small class="text-muted">Total Peminjaman</small>
                <h4 class="fw-bold mb-0"><?= $ringkasan['total_transaksi'] ?> Transaksi </h4>
                </div>
                 </div>
                  </div>
            <div class="col-md-4">
                <div class="card-body">
                    <small class="text-muted">Sedang Dipinjam</small>
                    <h4 class="fw-bold mb-0"><?= $ringkasan['masih_dipinjam'] ?> Buku </h4>
                </div>
                 </div>
            </div>
              <div class="col-md-4">
                <div class="card-body">
                    <small class="text-muted">Denda Tercatat</small>
                    <h4 class="fw-bold mb-0 text-danger">
                        Rp<?= number_format($ringkasan['total_denda'], 0, ',', '.') ?>
                     </h4>
                </div>
                 </div>
            </div>
                
            
    <!-- notif -->
    <?php if ($notifikasi): ?>
        <div class="alert alert-<?= $notifikasi['status'] ?> alert-dismissible fade show" role="alert">
            <?= htmlspecialchars($notifikasi['pesan']) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>
      
    
    <div class="row g-4">
        <!-- Form Catat Peminjaman -->
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white fw-semibold">Catat Sirkulasi Baru</div>
                <div class="card-body">
                    <form method="POST">
                        <div class="mb-3">
                            <label class="form-label">Nama Peminjam</label>
                            <input type="text" name="peminjam" class="form-control" placeholder="Contoh: Andi Wijaya">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Tipe Anggota</label>
                            <select name="tipe_anggota" class="form-select">
                                <option value="Mahasiswa">Mahasiswa (Batas 7 hari, Rp1.000/hari)</option>
                                <option value="Dosen">Dosen (Batas 14 hari, Rp500/hari)</option>
                                <option value="Umum">Umum (Batas 5 hari, Rp2.000/hari)</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Judul Buku</label>
                            <input type="text" name="judul_buku" class="form-control" placeholder="Contoh: Struktur Data">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Durasi Pinjam (Hari)</label>
                            <input type="number" name="lama_pinjam" class="form-control" value="7">
                            <div class="form-text">Telat &gt; 5 hari dikenakan biaya admin Rp5.000.</div>
                        </div>
                        <button type="submit" name="catat" class="btn btn-dark w-100">Simpan Transaksi</button>
                    </form>
                </div>
            </div>
        </div>

        <!-- Tabel Riwayat & Filter -->
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white d-flex justify-content-between align-items-center flex-wrap gap-2">
                    <span class="fw-semibold">Daftar Sirkulasi Peminjaman</span>
                    <div class="btn-group btn-group-sm">
                        <?php foreach (['Semua', 'Aktif', 'Tepat Waktu', 'Terlambat'] as $opsi): ?>
                            <a href="?filter=<?= urlencode($opsi) ?>"
                               class="btn <?= $filterAktif === $opsi ? 'btn-dark' : 'btn-outline-secondary' ?>">
                                <?= $opsi ?>
                            </a>
                        <?php endforeach; ?>
                    </div>
                </div>
                
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Peminjam & Buku</th>
                                    <th>Durasi</th>
                                    <th>Status & Denda</th>
                                    <th class="text-end">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (empty($daftarTransaksi)): ?>
                                    <tr>
                                        <td colspan="4" class="text-center text-muted py-4">
                                            Tidak ada data pada filter "<?= htmlspecialchars($filterAktif) ?>".
                                        </td>
                                    </tr>
                                <?php else: ?>
                                    <?php foreach ($daftarTransaksi as $index => $row): ?>
                                        <tr>
                                            <td>
                                                <div class="fw-semibold"><?= htmlspecialchars($row['peminjam']) ?></div>
                                                <small class="text-muted">
                                                    <?= htmlspecialchars($row['judul_buku']) ?> &middot; <?= htmlspecialchars($row['tipe_anggota']) ?>
                                                </small>
                                            </td>
                                            <td>
                                                <?= $row['lama_pinjam'] ?> hari<br>
                                                <small class="text-muted">Batas: <?= $row['batas_hari'] ?> hr</small>
                                            </td>
                                            <td>
                                                <span class="badge bg-<?= $row['warna_status'] ?>">
                                                    <?= $row['label_status'] ?>
                                                </span>
                                                <div class="small mt-1 fw-semibold">
                                                    <?= $row['denda'] > 0
                                                        ? 'Rp' . number_format($row['denda'], 0, ',', '.') . " ({$row['hari_telat']} hr)"
                                                        : 'Bebas Denda' ?>
                                                </div>
                                            </td>
                                            <td class="text-end">
                                                <?php if ($row['status_kembali']): ?>
                                                    <span class="badge bg-secondary">Selesai</span>
                                                <?php else: ?>
                                                    <form method="POST" class="d-inline">
                                                        <input type="hidden" name="index" value="<?= $index ?>">
                                                        <button type="submit" name="kembali" class="btn btn-sm btn-outline-success">
                                                            Tandai Kembali
                                                        </button>
                                                    </form>
                                                <?php endif; ?>
                                                <form method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus transaksi ini?')">
                                                    <input type="hidden" name="index" value="<?= $index ?>">
                                                    <button type="submit" name="hapus" class="btn btn-sm btn-outline-danger">
                                                        Hapus
                                                    </button>
                                                </form>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>