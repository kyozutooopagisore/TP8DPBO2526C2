# Tugas Praktikum 8 - Desain Pemrograman Berorientasi Objek (MVC)

> Saya Salman Ghiffari dengan NIM 2509646 mengerjakan TP 8 dalam mata kuliah DPBO untuk keberkahanNya maka saya tidak melakukan kecurangan seperti yang telah dispesifikasikan. Aamiin

> **Identitas Mahasiswa**  
> **Nama:** [Salman Ghiffari]  
> **NIM:** [2509646]  
> **Kelas:** [C2]

---

## Deskripsi Proyek
Aplikasi web ini dibangun menggunakan bahasa pemrograman **PHP** dengan menerapkan pola arsitektur **MVC (Model-View-Controller)**, database **MySQL**, serta antarmuka responsif menggunakan **Bootstrap 5**. Aplikasi ini mengelola data **Dosen (`lecturers`)** dan **Mata Kuliah (`courses`)** yang saling berelasi secara penuh (Create, Read, Update, Delete).

---

## Desain Database & Relasi

Database yang digunakan bernama **`db_tp8dpbo`** dengan dua tabel utama yang memiliki relasi **One-to-Many** (satu dosen dapat mengampu banyak mata kuliah):

```mermaid
erDiagram
    LECTURERS ||--o COURSES : "mengampu (1:N)"
    LECTURERS {
        int id PK "AUTO_INCREMENT"
        varchar name
        varchar nidn
        varchar phone
        date join_date
    }
    COURSES {
        int id PK "AUTO_INCREMENT"
        varchar course_code
        varchar course_name
        int credits
        int lecturer_id FK "ON DELETE CASCADE"
    }
```

### Detail Tabel
1. **`lecturers`**: Menyimpan data induk dosen (`id`, `name`, `nidn`, `phone`, `join_date`).
2. **`courses`**: Menyimpan data mata kuliah (`id`, `course_code`, `course_name`, `credits`, `lecturer_id`) dengan *Foreign Key* `lecturer_id` yang merujuk ke `lecturers(id)` menggunakan aturan `ON DELETE CASCADE` dan `ON UPDATE CASCADE`.

---

## Struktur Folder Proyek

```text
TP8DPBO/
├── assets/                 # File statis Bootstrap (CSS & JS)
│   ├── css/
│   └── js/
├── config/                 # Konfigurasi koneksi database
│   └── connection.php
├── controllers/            # Pengendali alur logika & jembatan Model-View
│   ├── CourseController.php
│   └── LecturerController.php
├── Dokumentasi
│   ├── demo.mp4
├── models/                 # Query database & manipulasi data
│   ├── CourseModel.php
│   └── LecturerModel.php
├── views/                  # Antarmuka pengguna (HTML/PHP)
│   ├── courses/
│   │   ├── create.php
│   │   ├── delete.php
│   │   ├── edit.php
│   │   └── index.php
│   ├── create.php
│   ├── delete.php
│   ├── edit.php
│   └── index.php
├── db_tp8dpbo.sql          # File ekspor struktur & data database MySQL
├── index.php               # Front Controller / Router utama aplikasi
└── README.md               # Dokumentasi proyek
```

---

## Fitur Utama & Alur Kerja MVC
* **Centralized Routing (`index.php`):** Seluruh permintaan diarahkan melalui satu pintu masuk menggunakan parameter URL `?page=` (`lecturers` atau `courses`) dan `?action=` (`index`, `create`, `store`, `edit`, `update`, `delete`, `destroy`).
* **Relasi `INNER JOIN`:** Halaman daftar mata kuliah menampilkan nama dosen pengampu secara langsung hasil penggabungan tabel `courses` dan `lecturers`.
* **Dropdown Dinamis:** Form tambah dan ubah mata kuliah mengambil daftar dosen terbaru dari `LecturerModel` untuk ditampilkan pada elemen `<select>`.
* **Konfirmasi Penghapusan:** Proses *Delete* dibagi menjadi dua tahap (halaman kartu konfirmasi terlebih dahulu sebelum eksekusi penghapusan permanen di database).

## Video Demo Aplikasi

Berikut adalah rekaman demonstrasi alur CRUD untuk entitas **Lecturers** dan **Courses**:

<video src="Dokumentasi/demo.mp4" controls="controls" style="max-width: 100%;"></video>