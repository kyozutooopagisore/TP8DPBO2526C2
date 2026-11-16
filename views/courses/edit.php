<!DOCTYPE html>
<html>
<head>
  <title>Update Course</title>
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
    <form method="post" action="index.php?page=courses&action=update">
      <br><br>
      <div class="card">
        <div class="card-header bg-warning">
          <h1 class="text-white text-center">Update Course</h1>
        </div><br>

        <input type="hidden" name="id" value="<?= $course['id'] ?>">

        <label> COURSE CODE: </label>
        <input type="text" name="course_code" value="<?= $course['course_code'] ?>" class="form-control" required> <br>

        <label> COURSE NAME: </label>
        <input type="text" name="course_name" value="<?= $course['course_name'] ?>" class="form-control" required> <br>

        <label> CREDITS (SKS): </label>
        <input type="number" name="credits" value="<?= $course['credits'] ?>" class="form-control" required> <br>

        <label> LECTURER: </label>
        <select name="lecturer_id" class="form-select" required>
          <?php foreach ($lecturers as $lec): ?>
            <option value="<?= $lec['id'] ?>" <?= ($lec['id'] == $course['lecturer_id']) ? 'selected' : '' ?>>
              <?= $lec['name'] ?> (<?= $lec['nidn'] ?>)
            </option>
          <?php endforeach; ?>
        </select> <br>

        <button class="btn btn-success" type="submit" name="submit">Submit</button><br>
        <a class="btn btn-info" href="index.php?page=courses">Cancel</a><br>
      </div>
    </form>
  </div>
</body>
</html>