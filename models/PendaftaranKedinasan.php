<?php
/**
 * File: models/PendaftaranKedinasan.php
 * Deskripsi: Child class untuk Jalur Pendaftaran Kedinasan
 */

require_once __DIR__ . '/../abstract/Pendaftaran.php';

class PendaftaranKedinasan extends Pendaftaran {
    // Properti baru spesifik Jalur Kedinasan
    protected $skIkatanDinas;
    protected $instansiSponsor;

    /**
     * Constructor untuk memetakan nilai global dan spesifik kedinasan
     */
    public function __construct($data) {
        // Memanggil constructor milik parent (Pendaftaran) untuk properti global
        parent::__construct($data);
        
        // Memetakan properti spesifik dari kolom database (snake_case ke camelCase)
        $this->skIkatanDinas = $data['sk_ikatan_dinas'] ?? null;
        $this->instansiSponsor = $data['instansi_sponsor'] ?? null;
    }

    // ====================================================================
    // GETTER & SETTER SPESIFIK KEDINASAN
    // ====================================================================

    public function getSkIkatanDinas() {
        return $this->skIkatanDinas;
    }

    public function setSkIkatanDinas($skIkatanDinas) {
        $this->skIkatanDinas = $skIkatanDinas;
    }

    public function getInstansiSponsor() {
        return $this->instansiSponsor;
    }

    public function setInstansiSponsor($instansiSponsor) {
        $this->instansiSponsor = $instansiSponsor;
    }

    // ====================================================================
    // METHOD SPESIFIK
    // ====================================================================

    /**
     * Mengambil semua data pendaftaran dengan jalur 'kedinasan'
     * @param PDO $db Koneksi database PDO
     */
    public function getDaftarKedinasan($db) {
        $query = "SELECT * FROM tabel_pendaftaran WHERE jalur_pendaftaran = 'kedinasan'";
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