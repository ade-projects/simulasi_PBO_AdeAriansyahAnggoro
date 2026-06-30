<?php
/**
 * File: koneksi/database.php
 * Deskripsi: Kelas koneksi database menggunakan PDO dengan penanganan error try-catch.
 */

class Database {
    private $host = "localhost";
    private $db_name = "DB_SIMULASI_PBO_TRPL1B_AdeAriansyahAnggoro";
    private $username = "dev"; // Silakan sesuaikan dengan username MySQL Anda
    private $password = "dev";     // Silakan sesuaikan dengan password MySQL Anda
    public $conn;

    /**
     * Mendapatkan koneksi ke database menggunakan PDO
     * @return PDO|null
     */
    public function getConnection() {
        $this->conn = null;
        try {
            // Inisialisasi PDO dengan charset utf8mb4 agar mendukung karakter universal
            $this->conn = new PDO(
                "mysql:host=" . $this->host . ";dbname=" . $this->db_name . ";charset=utf8mb4", 
                $this->username, 
                $this->password
            );
            // Mengatur error mode PDO ke Exception agar try-catch bekerja maksimal
            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            // Mengatur default fetch mode ke associative array untuk kemudahan mapping data
            $this->conn->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
        } catch(PDOException $exception) {
            // Menangkap dan menampilkan error jika koneksi gagal, lalu menghentikan skrip
            die("Koneksi database gagal: " . $exception->getMessage());
        }
        return $this->conn;
    }
}
?>