<?php
require_once __DIR__ . "/../models/StudentModel.php";
require_once __DIR__ . "/../models/TeacherModel.php";

$teacher_id = (int) $_GET['id'];

$teacherModel = new TeacherModel();
$teacher = $teacherModel->getTeacherDetail($teacher_id);

$studentModel = new StudentModel();
$students = $studentModel->getAssignedStudents($teacher_id);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Teacher Detail</title>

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

<div class="container py-5">
    <div class="card shadow-sm border-0 mb-4">
        <div class="card-body">
            <h2 class="mb-3"><?= htmlspecialchars($teacher['name']) ?></h2>
            <p><strong>Subject:</strong> <?= htmlspecialchars($teacher['subject']) ?></p>
            <p><strong>Total Students:</strong> <?= htmlspecialchars($teacher['total_students']) ?></p>
        </div>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-body">
            <h4 class="mb-3">Assigned Students</h4>

            <?php if (count($students) > 0) { ?>
                <ul class="list-group">
                    <?php foreach ($students as $student) { ?>
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            <?= htmlspecialchars($student['name']) ?>
                            <span class="badge bg-primary rounded-pill">
                                Grade <?= htmlspecialchars($student['grade']) ?>
                            </span>
                        </li>
                    <?php } ?>
                </ul>
            <?php } else { ?>
                <div class="alert alert-secondary mb-0">
                    This teacher has no assigned students.
                </div>
            <?php } ?>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>