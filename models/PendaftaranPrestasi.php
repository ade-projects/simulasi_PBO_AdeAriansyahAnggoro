<?php
/**
 * File: models/PendaftaranPrestasi.php
 * Deskripsi: Child class untuk Jalur Pendaftaran Prestasi
 */

require_once __DIR__ . '/../abstract/Pendaftaran.php';

class PendaftaranPrestasi extends Pendaftaran {
    // Properti baru spesifik Jalur Prestasi
    protected $jenisPrestasi;
    protected $tingkatPrestasi;

    /**
     * Constructor untuk memetakan nilai global dan spesifik prestasi
     */
    public function __construct($data) {
        // Memanggil constructor milik parent (Pendaftaran) untuk properti global
        parent::__construct($data);
        
        // Memetakan properti spesifik dari kolom database (snake_case ke camelCase)
        $this->jenisPrestasi = $data['jenis_prestasi'] ?? null;
        $this->tingkatPrestasi = $data['tingkat_prestasi'] ?? null;
    }

    // ====================================================================
    // GETTER & SETTER SPESIFIK PRESTASI
    // ====================================================================

    public function getJenisPrestasi() {
        return $this->jenisPrestasi;
    }

    public function setJenisPrestasi($jenisPrestasi) {
        $this->jenisPrestasi = $jenisPrestasi;
    }

    public function getTingkatPrestasi() {
        return $this->tingkatPrestasi;
    }

    public function setTingkatPrestasi($tingkatPrestasi) {
        $this->tingkatPrestasi = $tingkatPrestasi;
    }

    // ====================================================================
    // METHOD SPESIFIK
    // ====================================================================

    /**
     * Mengambil semua data pendaftaran dengan jalur 'prestasi'
     * @param PDO $db Koneksi database PDO
     */
    public function getDaftarPrestasi($db) {
        $query = "SELECT * FROM tabel_pendaftaran WHERE jalur_pendaftaran = 'prestasi'";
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