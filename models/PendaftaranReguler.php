<?php
/**
 * File: models/PendaftaranReguler.php
 * Deskripsi: Child class Jalur Reguler dengan Implementasi Polimorfisme Method Abstrak
 */

require_once __DIR__ . '/../abstract/Pendaftaran.php';

class PendaftaranReguler extends Pendaftaran {
    protected $pilihanProdi;
    protected $lokasiKampus;

    public function __construct($data) {
        parent::__construct($data);
        $this->pilihanProdi = $data['pilihan_prodi'] ?? null;
        $this->lokasiKampus = $data['lokasi_campust'] ?? $data['lokasi_kampus'] ?? null;
    }

    // ====================================================================
    // GETTER & SETTER SPESIFIK REGULER
    // ====================================================================

    public function getPilihanProdi() { return $this->pilihanProdi; }
    public function setPilihanProdi($pilihanProdi) { $this->pilihanProdi = $pilihanProdi; }
    public function getLokasiKampus() { return $this->lokasiKampus; }
    public function setLokasiKampus($lokasiKampus) { $this->lokasiKampus = $lokasiKampus; }

    // ====================================================================
    // METHOD SPESIFIK
    // ====================================================================

    public function getDaftarReguler($db) {
        $query = "SELECT * FROM tabel_pendaftaran WHERE jalur_pendaftaran = 'reguler'";
        $stmt = $db->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    // ====================================================================
    // OVERRIDING METHOD ABSTRACT
    // ====================================================================

    /**
     * Jalur Reguler: Total biaya = biaya pendaftaran dasar
     * @return float
     */
    public function hitungTotalBiaya() {
        return $this->biayaPendaftaranDasar;
    }

    /**
     * Mengembalikan informasi unik berupa Objek (OOP)
     * @return object
     */
    public function tampilkanInfoJalur() {
        return (object) [
            'pilihanProdi' => $this->pilihanProdi,
            'lokasiKampus' => $this->lokasiKampus
        ];
    }
}
?>