<?php
/**
 * File: abstract/Pendaftaran.php
 * Deskripsi: Abstract class induk (parent class) untuk sistem PMB.
 * Dilengkapi dengan Constructor, Getter, Setter, dan Abstract Method.
 */

abstract class Pendaftaran {
    // Properti protected (hanya bisa diakses internal class dan class turunannya)
    protected $id_pendaftaran;
    protected $nama_calon;
    protected $asal_sekolah;
    protected $nilai_ujian;
    protected $biayaPendaftaranDasar;

    /**
     * Constructor untuk memetakan nilai dari array database
     * @param array $data
     */
    public function __construct($data) {
        $this->id_pendaftaran = $data['id_pendaftaran'] ?? null;
        $this->nama_calon = $data['nama_calon'] ?? '';
        $this->asal_sekolah = $data['asal_sekolah'] ?? '';
        // Type casting ke float demi keamanan tipe data numerik
        $this->nilai_ujian = isset($data['nilai_ujian']) ? (float)$data['nilai_ujian'] : 0.0;
        $this->biayaPendaftaranDasar = isset($data['biaya_pendaftaran_dasar']) ? (float)$data['biaya_pendaftaran_dasar'] : 0.0;
    }

    // ====================================================================
    // GETTER METHODS (Untuk mengambil nilai properti secara aman)
    // ====================================================================

    public function getIdPendaftaran() {
        return $this->id_pendaftaran;
    }

    public function getNamaCalon() {
        return $this->nama_calon;
    }

    public function getAsalSekolah() {
        return $this->asal_sekolah;
    }

    public function getNilaiUjian() {
        return $this->nilai_ujian;
    }

    public function getBiayaPendaftaranDasar() {
        return $this->biayaPendaftaranDasar;
    }

    // ====================================================================
    // SETTER METHODS (Untuk mengubah / memvalidasi nilai properti)
    // ====================================================================

    public function setIdPendaftaran($id_pendaftaran) {
        $this->id_pendaftaran = $id_pendaftaran;
    }

    public function setNamaCalon($nama_calon) {
        $this->nama_calon = $nama_calon;
    }

    public function setAsalSekolah($asal_sekolah) {
        $this->asal_sekolah = $asal_sekolah;
    }

    public function setNilaiUjian($nilai_ujian) {
        // Memastikan input yang masuk dikonversi menjadi float
        $this->nilai_ujian = (float)$nilai_ujian;
    }

    public function setBiayaPendaftaranDasar($biayaPendaftaranDasar) {
        // Memastikan input yang masuk dikonversi menjadi float
        $this->biayaPendaftaranDasar = (float)$biayaPendaftaranDasar;
    }

    // ====================================================================
    // ABSTRACT METHODS (Wajib di-override oleh seluruh child class)
    // ====================================================================
    
    abstract public function hitungTotalBiaya();
    abstract public function tampilkanInfoJalur();
}
?>