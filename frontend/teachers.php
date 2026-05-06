<?php
require_once __DIR__ . "/../models/TeacherModel.php";

$teacherModel = new TeacherModel();
$teachers = $teacherModel->readFrontEnd();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Teachers</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="../assets/css/style.css" rel="stylesheet">
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand" href="index.php">Student System</a>
        <div>
            <a href="students.php" class="btn btn-outline-light btn-sm me-2">Students</a>
            <a href="../admin/index.php" class="btn btn-warning btn-sm">Admin Panel</a>
        </div>
    </div>
</nav>

<div class="container py-5">
    <h2 class="mb-4">Teachers List</h2>

    <div class="row g-4">
<div class="row g-4">

    <?php if(count($teachers) > 0) { ?>

        <?php foreach($teachers as $teacher) { ?>
            <div class="col-md-6 col-lg-4">
                <div class="card shadow-sm border-0 h-100">
                    <div class="card-body">

                        <h5 class="card-title"><?= $teacher['name'] ?></h5>

                        <p class="mb-2">
                            <strong>Subject:</strong> <?= $teacher['subject'] ?>
                        </p>

                        <p class="mb-3">
                            <strong>Students:</strong> <?= $teacher['student_count'] ?>
                        </p>

                        <a href="teacher_detail.php?id=<?= $teacher['id'] ?>" 
                        class="btn btn-primary btn-sm">
                        View Detail
                        </a>

                    </div>
                </div>
            </div>
        <?php } ?>

    <?php } else { ?>

        <p>No teachers found.</p>

    <?php } ?>

</div>

        <!-- Dynamic cards burada olacaq -->
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>