<?php
/**
 * File: index.php
 * Deskripsi: View utama untuk menampilkan data PMB dengan filter spesifik jalur
 * dan implementasi Polimorfisme secara langsung pada tabel data.
 */
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
// 1. Load semua berkas yang diperlukan
require_once __DIR__ . '/koneksi/database.php';
require_once __DIR__ . '/abstract/Pendaftaran.php';
require_once __DIR__ . '/models/PendaftaranReguler.php';
require_once __DIR__ . '/models/PendaftaranPrestasi.php';
require_once __DIR__ . '/models/PendaftaranKedinasan.php';

// 2. Inisialisasi Koneksi Database
$database = new Database();
$db = $database->getConnection();

// 3. Logika Filter Dropdown Berbasis IF-ELSE menggunakan Method Spesifik Kategori
$filter = isset($_GET['jalur']) ? $_GET['jalur'] : 'all';
$rawData = [];

if ($filter === 'reguler') {
    // Membuat objek dummy untuk memanggil method spesifik jalur reguler
    $modelReguler = new PendaftaranReguler([]);
    $rawData = $modelReguler->getDaftarReguler($db);
} elseif ($filter === 'prestasi') {
    // Membuat objek dummy untuk memanggil method spesifik jalur prestasi
    $modelPrestasi = new PendaftaranPrestasi([]);
    $rawData = $modelPrestasi->getDaftarPrestasi($db);
} elseif ($filter === 'kedinasan') {
    // Membuat objek dummy untuk memanggil method spesifik jalur kedinasan
    $modelKedinasan = new PendaftaranKedinasan([]);
    $rawData = $modelKedinasan->getDaftarKedinasan($db);
} else {
    // Default: Menampilkan semua data jika tidak ada filter atau memilih 'all'
    $query = "SELECT * FROM tabel_pendaftaran";
    $stmt = $db->prepare($query);
    $stmt->execute();
    $rawData = $stmt->fetchAll();
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Simulasi PMB - PBO TRPL 1B</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f4f7f6;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .navbar-custom {
            background-color: #ffffff;
            border-bottom: 3px solid #0d6efd;
        }
        .card-custom {
            background: #ffffff;
            border: none;
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05);
        }
        .table custom-thead {
            background-color: #e7f1ff;
            color: #0c4128;
        }
        .badge-reguler { background-color: #0d6efd; color: white; }
        .badge-prestasi { background-color: #198754; color: white; }
        .badge-kedinasan { background-color: #6f42c1; color: white; }
    </style>
</head>
<body>

    <nav class="navbar navbar-custom py-3 mb-5">
        <div class="container">
            <span class="navbar-brand mb-0 h1 text-primary fw-bold">
                <i class="bi bi-mortarboard-fill"></i> Sistem Manajemen PMB Jalur Spesifik
            </span>
            <span class="text-muted fw-semibold">Ade Ariansyah Anggoro - TRPL 1B</span>
        </div>
    </nav>

    <div class="container">
        <div class="card card-custom p-4 mb-4">
            <form action="" method="GET" class="row align-items-center g-3">
                <div class="col-md-4">
                    <label for="jalur" class="form-label fw-bold text-secondary">Filter Jalur Pendaftaran</label>
                    <select name="jalur" id="jalur" class="form-select border-primary-subtle shadow-sm">
                        <option value="all" <?= $filter === 'all' ? 'selected' : '' ?>>-- Semua Jalur Pendaftaran --</option>
                        <option value="reguler" <?= $filter === 'reguler' ? 'selected' : '' ?>>Jalur Reguler</option>
                        <option value="prestasi" <?= $filter === 'prestasi' ? 'selected' : '' ?>>Jalur Prestasi</option>
                        <option value="kedinasan" <?= $filter === 'kedinasan' ? 'selected' : '' ?>>Jalur Kedinasan</option>
                    </select>
                </div>
                <div class="col-md-2 align-self-end">
                    <button type="submit" class="btn btn-primary w-100 fw-semibold shadow-sm">
                        Cari Data
                    </button>
                </div>
            </form>
        </div>

        <div class="card card-custom p-4">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="text-dark fw-bold m-0">Daftar Calon Mahasiswa Baru</h5>
                <span class="badge bg-primary-subtle text-primary fw-bold px-3 py-2 rounded-pill">
                    Total: <?= count($rawData); ?> Mahasiswa
                </span>
            </div>
            
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light border-bottom border-primary-subtle text-primary">
                        <tr>
                            <th scope="col" class="py-3">No</th>
                            <th scope="col" class="py-3">Nama Lengkap</th>
                            <th scope="col" class="py-3">Asal Sekolah</th>
                            <th scope="col" class="py-3 text-center">Nilai Ujian</th>
                            <th scope="col" class="py-3 text-center">Jalur</th>
                            <th scope="col" class="py-3">Detail Informasi Jalur (Spesifik)</th>
                            <th scope="col" class="py-3 text-end">Biaya Dasar</th>
                            <th scope="col" class="py-3 text-end text-primary fw-bold">Total Biaya Akhir</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($rawData)): ?>
                            <tr>
                                <td colspan="8" class="text-center py-5 text-muted">
                                    Tidak ada data pendaftaran untuk jalur ini.
                                </td>
                            </tr>
                        <?php else: ?>
                            <?php 
                            $no = 1;
                            foreach ($rawData as $row): 
                                // --- POLIMORFISME IMPLEMENTATION ---
                                // Instansiasi objek konkret secara dinamis berdasarkan nilai kolom 'jalur_pendaftaran'
                                $mhsObj = null;
                                $badgeClass = '';
                                
                                if ($row['jalur_pendaftaran'] === 'reguler') {
                                    $mhsObj = new PendaftaranReguler($row);
                                    $badgeClass = 'badge-reguler';
                                } elseif ($row['jalur_pendaftaran'] === 'prestasi') {
                                    $mhsObj = new PendaftaranPrestasi($row);
                                    $badgeClass = 'badge-prestasi';
                                } elseif ($row['jalur_pendaftaran'] === 'kedinasan') {
                                    $mhsObj = new PendaftaranKedinasan($row);
                                    $badgeClass = 'badge-kedinasan';
                                }
                                
                                // Jika objek berhasil dibuat, render data ke dalam baris tabel
                                if ($mhsObj !== null):
                                    // Memanggil method abstract tampilkanInfoJalur() yang mengembalikan objek spesifik
                                    $infoSpesifik = $mhsObj->tampilkanInfoJalur();
                            ?>
                                <tr>
                                    <td class="fw-bold text-secondary"><?= $no++; ?></td>
                                    <td class="fw-semibold text-dark"><?= htmlspecialchars($mhsObj->getNamaCalon()); ?></td>
                                    <td><?= htmlspecialchars($mhsObj->getAsalSekolah()); ?></td>
                                    <td class="text-center fw-bold text-info-emphasis"><?= number_format($mhsObj->getNilaiUjian(), 2); ?></td>
                                    <td class="text-center">
                                        <span class="badge <?= $badgeClass; ?> text-capitalize px-3 py-1.5 rounded">
                                            <?= htmlspecialchars($row['jalur_pendaftaran']); ?>
                                        </span>
                                    </td>
                                    <td>
                                        <?php if ($mhsObj instanceof PendaftaranReguler): ?>
                                            <div class="small">
                                                <strong>Prodi:</strong> <?= htmlspecialchars($infoSpesifik->pilihanProdi ?? '-'); ?><br>
                                                <strong>Kampus:</strong> <span class="text-muted"><?= htmlspecialchars($infoSpesifik->lokasiKampus ?? '-'); ?></span>
                                            </div>
                                        <?php elseif ($mhsObj instanceof PendaftaranPrestasi): ?>
                                            <div class="small">
                                                <strong>Prestasi:</strong> <?= htmlspecialchars($infoSpesifik->jenisPrestasi ?? '-'); ?><br>
                                                <strong>Tingkat:</strong> <span class="badge bg-light text-success border border-success-subtle"><?= htmlspecialchars($infoSpesifik->tingkatPrestasi ?? '-'); ?></span>
                                            </div>
                                        <?php elseif ($mhsObj instanceof PendaftaranKedinasan): ?>
                                            <div class="small">
                                                <strong>Instansi:</strong> <?= htmlspecialchars($infoSpesifik->instansiSponsor ?? '-'); ?><br>
                                                <strong>No. SK:</strong> <code class="text-dark bg-light px-1"><?= htmlspecialchars($infoSpesifik->skIkatanDinas ?? '-'); ?></code>
                                            </div>
                                        <?php endif; ?>
                                    </td>
                                    <td class="text-end">
                                        Rp <?= number_format($mhsObj->getBiayaPendaftaranDasar(), 0, ',', '.'); ?>
                                    </td>
                                    <td class="text-end fw-bold text-primary">
                                        Rp <?= number_format($mhsObj->hitungTotalBiaya(), 0, ',', '.'); ?>
                                    </td>
                                </tr>
                                <?php endif; ?>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>