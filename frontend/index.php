<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Management System</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="../assets/css/style.css" rel="stylesheet">
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand" href="index.php">Student System</a>

        <div>
            <a href="students.php" class="btn btn-outline-light btn-sm me-2">Students</a>
            <a href="teachers.php" class="btn btn-outline-light btn-sm me-2">Teachers</a>
            <a href="../admin/index.php" class="btn btn-warning btn-sm">Admin Panel</a>
        </div>
    </div>
</nav>

<section class="hero-section text-center d-flex align-items-center">
    <div class="container">
        <h1 class="display-4 fw-bold mb-3">Welcome to Student Management System</h1>
        <p class="lead mb-4">
            Students, teachers and assignments are displayed in a clean and structured way.
        </p>
        <a href="students.php" class="btn btn-primary btn-lg me-2">View Students</a>
        <a href="teachers.php" class="btn btn-secondary btn-lg">View Teachers</a>
    </div>
</section>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>