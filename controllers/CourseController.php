<?php
require_once 'models/CourseModel.php';
require_once 'models/LecturerModel.php';

class CourseController {
    private $courseModel;
    private $lecturerModel;

    public function __construct($conn) {
        $this->courseModel = new CourseModel($conn);
        $this->lecturerModel = new LecturerModel($conn);
    }

    // Menampilkan daftar seluruh mata kuliah
    public function index() {
        $courses = $this->courseModel->getAllCourses();
        require_once 'views/courses/index.php';
    }

    // Menampilkan form tambah mata kuliah + daftar dosen untuk dropdown
    public function create() {
        $lecturers = $this->lecturerModel->getAllLecturers();
        require_once 'views/courses/create.php';
    }

    // Menyimpan data mata kuliah baru
    public function store() {
        if (isset($_POST['submit'])) {
            $this->courseModel->addCourse(
                $_POST['course_code'],
                $_POST['course_name'],
                $_POST['credits'],
                $_POST['lecturer_id']
            );
        }
        header("Location: index.php?page=courses");
        exit();
    }

    // Menampilkan form edit mata kuliah + daftar dosen untuk dropdown
    public function edit($id) {
        $course = $this->courseModel->getCourseById($id);
        $lecturers = $this->lecturerModel->getAllLecturers();
        require_once 'views/courses/edit.php';
    }

    // Memperbarui data mata kuliah
    public function update() {
        if (isset($_POST['submit'])) {
            $this->courseModel->updateCourse(
                $_POST['id'],
                $_POST['course_code'],
                $_POST['course_name'],
                $_POST['credits'],
                $_POST['lecturer_id']
            );
        }
        header("Location: index.php?page=courses");
        exit();
    }

    // Delete: Menampilkan halaman konfirmasi hapus mata kuliah
    public function delete($id) {
        $course = $this->courseModel->getCourseById($id);
        require_once 'views/courses/delete.php';
    }

    // Delete: Menghapus data setelah konfirmasi disetujui
    public function destroy() {
        if (isset($_POST['submit'])) {
            $this->courseModel->deleteCourse($_POST['id']);
        }
        header("Location: index.php?page=courses");
        exit();
    }
}
?>