<!DOCTYPE html>
<html>
<head>
  <title>Courses List</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="stylesheet" href="assets/css/bootstrap.min.css">
</head>
<body>
  <nav class="navbar navbar-expand navbar-dark bg-dark">
    <div class="container-fluid">
      <a class="navbar-brand" href="index.php">TP8 MVC</a>
      <ul class="navbar-nav">
        <li class="nav-item">
          <a class="nav-link" href="index.php?page=lecturers">Lecturers</a>
        </li>
        <li class="nav-item">
          <a class="nav-link active" href="index.php?page=courses">Courses</a>
        </li>
      </ul>
    </div>
  </nav>

  <div class="container my-4">
    <div class="col-1 my-3">
      <a class="btn btn-primary" href="index.php?page=courses&action=create">Add New</a>
    </div>
    <table class="table">
      <thead>
        <tr>
          <th>NO</th>
          <th>CODE</th>
          <th>COURSE NAME</th>
          <th>CREDITS</th>
          <th>LECTURER</th>
          <th>ACTIONS</th>
        </tr>
      </thead>
      <tbody>
        <?php $no = 1; foreach ($courses as $row): ?>
        <tr>
          <th><?= $no++ ?></th>
          <td><?= $row['course_code'] ?></td>
          <td><?= $row['course_name'] ?></td>
          <td><?= $row['credits'] ?></td>
          <td><?= $row['lecturer_name'] ?></td>
          <td>
            <a class="btn btn-success" href="index.php?page=courses&action=edit&id=<?= $row['id'] ?>">Edit</a>
            <a class="btn btn-danger" href="index.php?page=courses&action=delete&id=<?= $row['id'] ?>">Delete</a>
          </td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</body>
</html>