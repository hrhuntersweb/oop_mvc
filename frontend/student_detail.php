<?php
require_once __DIR__ . "/../models/StudentModel.php";
require_once __DIR__ . "/../models/TeacherModel.php";

$student_id = (int) $_GET['id'];

$studentModel = new StudentModel();
$student = $studentModel->getStudentDetail($student_id);


$teacherModel = new TeacherModel();
$teachers = $teacherModel->getAssignedTeachers($student_id);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Detail</title>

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
            <h2 class="mb-3"><?= htmlspecialchars($student['name']) ?></h2>
            <p><strong>Email:</strong> <?= htmlspecialchars($student['email']) ?></p>
            <p><strong>Grade:</strong> <?= htmlspecialchars($student['grade']) ?></p>
            <p><strong>Total Teachers:</strong> <?= htmlspecialchars($student['total_teachers']) ?></p>
        </div>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-body">
            <h4 class="mb-3">Assigned Teachers</h4>

            <?php if (count($teachers) > 0) { ?>
                <ul class="list-group">
                    <?php foreach ($teachers as $teacher) { ?>
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            <?= htmlspecialchars($teacher['name']) ?>
                            <span class="badge bg-primary rounded-pill">
                                <?= htmlspecialchars($teacher['subject']) ?>
                            </span>
                        </li>
                    <?php } ?>
                </ul>
            <?php } else { ?>
                <div class="alert alert-secondary mb-0">
                    This student has no assigned teachers.
                </div>
            <?php } ?>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>