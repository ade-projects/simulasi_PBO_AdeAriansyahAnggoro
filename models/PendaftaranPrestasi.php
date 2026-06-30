<?php
/**
 * File: models/PendaftaranPrestasi.php
 * Deskripsi: Child class Jalur Prestasi dengan Implementasi Polimorfisme Method Abstrak
 */

require_once __DIR__ . '/../abstract/Pendaftaran.php';

class PendaftaranPrestasi extends Pendaftaran {
    protected $jenisPrestasi;
    protected $tingkatPrestasi;

    public function __construct($data) {
        parent::__construct($data);
        $this->jenisPrestasi = $data['jenis_prestasi'] ?? null;
        $this->tingkatPrestasi = $data['tingkat_prestasi'] ?? null;
    }

    // ====================================================================
    // GETTER & SETTER SPESIFIK PRESTASI
    // ====================================================================

    public function getJenisPrestasi() { return $this->jenisPrestasi; }
    public function setJenisPrestasi($jenisPrestasi) { $this->jenisPrestasi = $jenisPrestasi; }
    public function getTingkatPrestasi() { return $this->tingkatPrestasi; }
    public function setTingkatPrestasi($tingkatPrestasi) { $this->tingkatPrestasi = $tingkatPrestasi; }

    // ====================================================================
    // METHOD SPESIFIK
    // ====================================================================

    public function getDaftarPrestasi($db) {
        $query = "SELECT * FROM tabel_pendaftaran WHERE jalur_pendaftaran = 'prestasi'";
        $stmt = $db->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    // ====================================================================
    // OVERRIDING METHOD ABSTRACT
    // ====================================================================

    /**
     * Jalur Prestasi: Total biaya = biaya pendaftaran dasar - potong 50.000
     * @return float
     */
    public function hitungTotalBiaya() {
        return $this->biayaPendaftaranDasar - 50000.00;
    }

    /**
     * Mengembalikan informasi unik berupa Objek (OOP)
     * @return object
     */
    public function tampilkanInfoJalur() {
        return (object) [
            'jenisPrestasi' => $this->jenisPrestasi,
            'tingkatPrestasi' => $this->tingkatPrestasi
        ];
    }
}
?>