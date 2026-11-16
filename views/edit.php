<!DOCTYPE html>
<html>
<head>
  <title>Update Lecturer</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <!-- Memanggil CSS Bootstrap dari folder assets -->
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
    <!-- Form dikirim ke router utama dengan parameter action=update -->
    <form method="post" action="index.php?action=update">
      <br><br>
      <div class="card">
        <div class="card-header bg-warning">
          <h1 class="text-white text-center"> Update Lecturer </h1>
        </div><br>

        <!-- Menyimpan ID secara tersembunyi (hidden) agar sistem tahu baris mana yang diedit -->
        <input type="hidden" name="id" value="<?= $lecturer['id'] ?>" class="form-control">

        <label> NAME: </label>
        <!-- Attribute 'value' diisi data lama dari variabel $lecturer -->
        <input type="text" name="name" value="<?= $lecturer['name'] ?>" class="form-control" required> <br>

        <label> NIDN: </label>
        <input type="text" name="nidn" value="<?= $lecturer['nidn'] ?>" class="form-control" required> <br>

        <label> PHONE: </label>
        <input type="text" name="phone" value="<?= $lecturer['phone'] ?>" class="form-control" required> <br>

        <label> JOIN DATE: </label>
        <input type="date" name="join_date" value="<?= $lecturer['join_date'] ?>" class="form-control" required> <br>

        <button class="btn btn-success" type="submit" name="submit"> Submit </button><br>
        <!-- Tombol Cancel kembali ke halaman utama -->
        <a class="btn btn-info" href="index.php"> Cancel </a><br>
      </div>
    </form>
  </div>
</body>
</html>