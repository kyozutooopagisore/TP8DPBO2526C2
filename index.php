<?php
require_once 'config/connection.php';
require_once 'controllers/LecturerController.php';
require_once 'controllers/CourseController.php';

// Menentukan halaman/entitas yang diakses (default: lecturers)
$page = isset($_GET['page']) ? $_GET['page'] : 'lecturers';
$action = isset($_GET['action']) ? $_GET['action'] : 'index';
$id = isset($_GET['id']) ? $_GET['id'] : null;

// Memilih Controller sesuai halaman
if ($page == 'courses') {
    $controller = new CourseController($conn);
} else {
    $controller = new LecturerController($conn);
}

// Menjalankan aksi CRUD pada Controller terpilih
switch ($action) {
    case 'create':
        $controller->create();
        break;
    case 'store':
        $controller->store();
        break;
    case 'edit':
        $controller->edit($id);
        break;
    case 'update':
        $controller->update();
        break;
    case 'delete':
        $controller->delete($id);
        break;
    case 'destroy':
        $controller->destroy();
        break;
    default:
        $controller->index();
        break;
}
?>