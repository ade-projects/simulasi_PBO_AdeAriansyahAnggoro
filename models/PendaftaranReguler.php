<?php
/**
 * File: models/PendaftaranReguler.php
 * Deskripsi: Child class untuk Jalur Pendaftaran Reguler
 */

require_once __DIR__ . '/../abstract/Pendaftaran.php';

class PendaftaranReguler extends Pendaftaran {
    // Properti baru spesifik Jalur Reguler
    protected $pilihanProdi;
    protected $lokasiKampus;

    /**
     * Constructor untuk memetakan nilai global dan spesifik reguler
     */
    public function __construct($data) {
        // Memanggil constructor milik parent (Pendaftaran) untuk properti global
        parent::__construct($data);
        
        // Memetakan properti spesifik dari kolom database (snake_case ke camelCase)
        $this->pilihanProdi = $data['pilihan_prodi'] ?? null;
        $this->lokasiKampus = $data['lokasi_kampus'] ?? null;
    }

    // ====================================================================
    // GETTER & SETTER SPESIFIK REGULER
    // ====================================================================

    public function getPilihanProdi() {
        return $this->pilihanProdi;
    }

    public function setPilihanProdi($pilihanProdi) {
        $this->pilihanProdi = $pilihanProdi;
    }

    public function getLokasiKampus() {
        return $this->lokasiKampus;
    }

    public function setLokasiKampus($lokasiKampus) {
        $this->lokasiKampus = $lokasiKampus;
    }

    // ====================================================================
    // METHOD SPESIFIK
    // ====================================================================

    /**
     * Mengambil semua data pendaftaran dengan jalur 'reguler'
     * @param PDO $db Koneksi database PDO
     */
    public function getDaftarReguler($db) {
        $query = "SELECT * FROM tabel_pendaftaran WHERE jalur_pendaftaran = 'reguler'";
        $stmt = $db->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    // ====================================================================
    // IMPLEMENTASI METHOD ABSTRACT (DITAHAN DULU)
    // ====================================================================

    public function hitungTotalBiaya() {
        // Logika perhitungan ditahan dulu
    }

    public function tampilkanInfoJalur() {
        // Logika tampilan ditahan dulu
    }
}
?>