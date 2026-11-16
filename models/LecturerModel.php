<?php
// Class LecturerModel bertugas untuk menangani semua query ke tabel 'lecturers'
class LecturerModel {
    // Properti untuk menyimpan koneksi database
    private $conn;

    // Constructor: Fungsi yang otomatis dijalankan saat class ini dipanggil (diinstansiasi)
    public function __construct($conn) {
        // Menyimpan koneksi database yang dikirim dari luar ke dalam properti class
        $this->conn = $conn;
    }

    // Method (Fungsi) untuk mengambil semua data dosen
    public function getAllLecturers() {
        // Menyiapkan perintah SQL untuk mengambil semua kolom dari tabel lecturers
        $sql = "SELECT * FROM lecturers";
        // Menjalankan query SQL tersebut melalui koneksi database
        $result = $this->conn->query($sql);
        // Menyiapkan array kosong untuk menampung hasil data
        $lecturers = [];
        // Mengecek apakah query berhasil dieksekusi dan memiliki lebih dari 0 baris data
        if ($result && $result->num_rows > 0) {
            // Mengambil data baris demi baris, lalu mengubahnya menjadi array (fetch_assoc)
            while ($row = $result->fetch_assoc()) {
                // Memasukkan setiap baris data ke dalam array $lecturers
                $lecturers[] = $row;
            }
        }
        // Mengembalikan array yang berisi semua data dosen ke pemanggil fungsi ini (Controller)
        return $lecturers;
    }

    // Fungsi untuk menambah data dosen ke database
    public function addLecturer($name, $nidn, $phone, $join_date) {
        $sql = "INSERT INTO lecturers (name, nidn, phone, join_date) VALUES ('$name', '$nidn', '$phone', '$join_date')";
        
        // Menjalankan query dan mengembalikan status berhasil/gagal (true/false)
        return $this->conn->query($sql);
    }

    // Mengambil satu data dosen berdasarkan ID (untuk ditampilkan di form Edit)
    public function getLecturerById($id) {
        $sql = "SELECT * FROM lecturers WHERE id = '$id'";
        $result = $this->conn->query($sql);
        return $result->fetch_assoc();
    }

    // Memperbarui data dosen yang sudah ada di database (Update)
    public function updateLecturer($id, $name, $nidn, $phone, $join_date) {
        $sql = "UPDATE lecturers SET name='$name', nidn='$nidn', phone='$phone', join_date='$join_date' WHERE id='$id'";
        return $this->conn->query($sql);
    }

    // Menghapus data dosen berdasarkan ID (Delete)
    public function deleteLecturer($id) {
        $sql = "DELETE FROM lecturers WHERE id = '$id'";
        return $this->conn->query($sql);
    }
}
?>