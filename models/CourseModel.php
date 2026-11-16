<?php
// Class CourseModel bertugas menangani seluruh query ke tabel 'courses'
class CourseModel {
    private $conn;

    public function __construct($conn) {
        $this->conn = $conn;
    }

    // Mengambil semua data mata kuliah beserta nama dosen pengampunya (INNER JOIN)
    public function getAllCourses() {
        $sql = "SELECT courses.*, lecturers.name AS lecturer_name 
                FROM courses 
                INNER JOIN lecturers ON courses.lecturer_id = lecturers.id";
        $result = $this->conn->query($sql);
        $courses = [];

        if ($result && $result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                $courses[] = $row;
            }
        }
        return $courses;
    }

    // Mengambil satu data mata kuliah berdasarkan ID (untuk form Edit dan konfirmasi Delete)
    public function getCourseById($id) {
        $sql = "SELECT courses.*, lecturers.name AS lecturer_name 
                FROM courses 
                INNER JOIN lecturers ON courses.lecturer_id = lecturers.id 
                WHERE courses.id = '$id'";
        $result = $this->conn->query($sql);
        return $result->fetch_assoc();
    }

    // Menambah data mata kuliah baru ke database
    public function addCourse($course_code, $course_name, $credits, $lecturer_id) {
        $sql = "INSERT INTO courses (course_code, course_name, credits, lecturer_id) 
                VALUES ('$course_code', '$course_name', '$credits', '$lecturer_id')";
        return $this->conn->query($sql);
    }

    // Memperbarui data mata kuliah di database
    public function updateCourse($id, $course_code, $course_name, $credits, $lecturer_id) {
        $sql = "UPDATE courses 
                SET course_code='$course_code', course_name='$course_name', credits='$credits', lecturer_id='$lecturer_id' 
                WHERE id='$id'";
        return $this->conn->query($sql);
    }

    // Menghapus data mata kuliah berdasarkan ID
    public function deleteCourse($id) {
        $sql = "DELETE FROM courses WHERE id = '$id'";
        return $this->conn->query($sql);
    }
}
?>