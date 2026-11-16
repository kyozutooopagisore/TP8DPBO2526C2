<!DOCTYPE html>
<html>
<head>
  <title>Delete Course</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="stylesheet" href="assets/css/bootstrap.min.css">
</head>
<body>
  <nav class="navbar navbar-expand navbar-dark bg-dark">
    <div class="container-fluid">
      <a class="navbar-brand" href="index.php">TP8 MVC</a>
      <ul class="navbar-nav">
        <li class="nav-item"><a class="nav-link" href="index.php?page=lecturers">Lecturers</a></li>
        <li class="nav-item"><a class="nav-link active" href="index.php?page=courses">Courses</a></li>
      </ul>
    </div>
  </nav>

  <div class="col-lg-6 m-auto">
    <form method="post" action="index.php?page=courses&action=destroy">
      <br><br>
      <div class="card">
        <div class="card-header bg-danger">
          <h1 class="text-white text-center">Delete Course</h1>
        </div>

        <div class="card-body text-center">
          <p class="fs-5">Apakah Anda yakin ingin menghapus mata kuliah berikut?</p>
          <p>
            <strong>Kode:</strong> <?= $course['course_code'] ?><br>
            <strong>Mata Kuliah:</strong> <?= $course['course_name'] ?><br>
            <strong>Dosen Pengampu:</strong> <?= $course['lecturer_name'] ?>
          </p>

          <input type="hidden" name="id" value="<?= $course['id'] ?>">

          <button class="btn btn-danger" type="submit" name="submit">Ya, Hapus</button>
          <a class="btn btn-secondary" href="index.php?page=courses">Batal</a>
        </div>
      </div>
    </form>
  </div>
</body>
</html>