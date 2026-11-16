<?php
require_once 'models/LecturerModel.php';

class LecturerController {
    private $model;

    public function __construct($conn) {
        $this->model = new LecturerModel($conn);
    }

    // Menampilkan daftar seluruh dosen
    public function index() {
        $lecturers = $this->model->getAllLecturers();
        require_once 'views/index.php';
    }

    // Menampilkan form tambah data
    public function create() {
        require_once 'views/create.php';
    }

    // Menyimpan data baru ke database
    public function store() {
        if (isset($_POST['submit'])) {
            $this->model->addLecturer(
                $_POST['name'],
                $_POST['nidn'],
                $_POST['phone'],
                $_POST['join_date']
            );
        }
        header("Location: index.php");
        exit();
    }

    // Menampilkan form edit beserta data lama
    public function edit($id) {
        $lecturer = $this->model->getLecturerById($id);
        require_once 'views/edit.php';
    }

    // Menyimpan perubahan data ke database
    public function update() {
        if (isset($_POST['submit'])) {
            $this->model->updateLecturer(
                $_POST['id'],
                $_POST['name'],
                $_POST['nidn'],
                $_POST['phone'],
                $_POST['join_date']
            );
        }
        header("Location: index.php");
        exit();
    }

    // Delete: Menampilkan halaman konfirmasi (views/delete.php)
    public function delete($id) {
        $lecturer = $this->model->getLecturerById($id);
        require_once 'views/delete.php';
    }

    // Delete: Menghapus data setelah tombol "Ya, Hapus" diklik
    public function destroy() {
        if (isset($_POST['submit'])) {
            $this->model->deleteLecturer($_POST['id']);
        }
        header("Location: index.php");
        exit();
    }
}
?>