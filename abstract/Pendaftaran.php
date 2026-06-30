<?php
/**
 * File: abstract/Pendaftaran.php
 * Deskripsi: Abstract class sebagai induk (parent class) untuk jalur pendaftaran PMB.
 */

abstract class Pendaftaran {
    // Properti protected sesuai ketentuan
    protected $id_pendaftaran;
    protected $nama_calon;
    protected $asal_sekolah;
    protected $nilai_ujian;
    protected $biayaPendaftaranDasar;

    /**
     * Constructor untuk memetakan nilai langsung dari data array database (hasil fetch PDO)
     * @param array $data
     */
    public function __construct($data) {
        $this->id_pendaftaran = $data['id_pendaftaran'] ?? null;
        $this->nama_calon = $data['nama_calon'] ?? '';
        $this->asal_sekolah = $data['asal_sekolah'] ?? '';
        
        // Casting tipe data ke float untuk properti numerik demi keamanan tipe data (Type Safety)
        $this->nilai_ujian = isset($data['nilai_ujian']) ? (float)$data['nilai_ujian'] : 0.0;
        $this->biayaPendaftaranDasar = isset($data['biaya_pendaftaran_dasar']) ? (float)$data['biaya_pendaftaran_dasar'] : 0.0;
    }

    /**
     * Public abstract method untuk menghitung total biaya pendaftaran
     * Harus diimplementasikan (override) oleh class anak sesuai dengan logika komputasi jalurnya.
     */
    abstract public function hitungTotalBiaya();

    /**
     * Public abstract method untuk menampilkan informasi spesifik dari jalur pendaftaran
     * Harus diimplementasikan (override) oleh class anak untuk menampilkan data child yang nullable.
     */
    abstract public function tampilkanInfoJalur();
}
?>