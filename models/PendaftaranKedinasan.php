<?php
/**
 * File: models/PendaftaranKedinasan.php
 * Deskripsi: Child class Jalur Kedinasan dengan Implementasi Polimorfisme Method Abstrak
 */

require_once __DIR__ . '/../abstract/Pendaftaran.php';

class PendaftaranKedinasan extends Pendaftaran {
    protected $skIkatanDinas;
    protected $instansiSponsor;

    public function __construct($data) {
        parent::__construct($data);
        $this->skIkatanDinas = $data['sk_ikatan_dinas'] ?? null;
        $this->instansiSponsor = $data['instansi_sponsor'] ?? null;
    }

    // ====================================================================
    // GETTER & SETTER SPESIFIK KEDINASAN
    // ====================================================================

    public function getSkIkatanDinas() { return $this->skIkatanDinas; }
    public function setSkIkatanDinas($skIkatanDinas) { $this->skIkatanDinas = $skIkatanDinas; }
    public function getInstansiSponsor() { return $this->instansiSponsor; }
    public function setInstansiSponsor($instansiSponsor) { $this->instansiSponsor = $instansiSponsor; }

    // ====================================================================
    // METHOD SPESIFIK
    // ====================================================================

    public function getDaftarKedinasan($db) {
        $query = "SELECT * FROM tabel_pendaftaran WHERE jalur_pendaftaran = 'kedinasan'";
        $stmt = $db->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    // ====================================================================
    // OVERRIDING METHOD ABSTRACT
    // ====================================================================

    /**
     * Jalur Kedinasan: Total biaya = biaya pendaftaran dasar dikali 1.25 (dikenakan pajak/admin instansi)
     * @return float
     */
    public function hitungTotalBiaya() {
        return $this->biayaPendaftaranDasar * 1.25;
    }

    /**
     * Mengembalikan informasi unik berupa Objek (OOP)
     * @return object
     */
    public function tampilkanInfoJalur() {
        return (object) [
            'skIkatanDinas' => $this->skIkatanDinas,
            'instansiSponsor' => $this->instansiSponsor
        ];
    }
}
?>