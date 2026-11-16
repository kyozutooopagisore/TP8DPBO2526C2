<!DOCTYPE html>
<html>
<head>
  <title>Delete Lecturer</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="stylesheet" href="assets/css/bootstrap.min.css">
</head>
<body>
    <nav class="navbar navbar-expand navbar-dark bg-dark">
    <div class="container-fluid">
      <a class="navbar-brand" href="index.php">TP8 MVC</a>
      <ul class="navbar-nav">
        <li class="nav-item">
          <a class="nav-link active" href="index.php?page=lecturers">Lecturers</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="index.php?page=courses">Courses</a>
        </li>
      </ul>
    </div>
  </nav>
  <!-- (Gunakan bagian Navbar yang sama seperti di views/index.php) -->

  <div class="col-lg-6 m-auto">
    <!-- Form konfirmasi dikirim ke router dengan action=destroy -->
    <form method="post" action="index.php?action=destroy">
      <br><br>
      <div class="card">
        <div class="card-header bg-danger">
          <h1 class="text-white text-center">Delete Lecturer</h1>
        </div>

        <div class="card-body text-center">
          <p class="fs-5">Apakah Anda yakin ingin menghapus data dosen berikut?</p>
          <p>
            <strong>Nama:</strong> <?= $lecturer['name'] ?><br>
            <strong>NIDN:</strong> <?= $lecturer['nidn'] ?>
          </p>

          <!-- Menyimpan ID dosen yang akan dihapus -->
          <input type="hidden" name="id" value="<?= $lecturer['id'] ?>">

          <button class="btn btn-danger" type="submit" name="submit">Ya, Hapus</button>
          <a class="btn btn-secondary" href="index.php">Batal</a>
        </div>
      </div>
    </form>
  </div>
</body>
</html>