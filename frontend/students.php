<?php
require_once __DIR__ . "/../models/StudentModel.php";

$studentModel = new StudentModel();

$students = $studentModel->readFrontEnd();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Students</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="../assets/css/style.css" rel="stylesheet">
</head>

<body>

    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="index.php">Student System</a>
            <div>
                <a href="teachers.php" class="btn btn-outline-light btn-sm me-2">Teachers</a>
                <a href="../admin/index.php" class="btn btn-warning btn-sm">Admin Panel</a>
            </div>
        </div>
    </nav>

    <div class="container py-5">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2>Students List</h2>
        </div>

        <div class="row g-4">

            <?php if(count($students) > 0) { ?>

                <?php foreach ($students as $student) { ?>
                    <div class="col-md-6 col-lg-4">
                        <div class="card shadow-sm border-0 student-card h-100">
                            <div class="card-body">

                                <h5 class="card-title"><?= $student['name'] ?></h5>

                                <p class="mb-2">
                                    <strong>Email:</strong> <?= $student['email'] ?>
                                </p>

                                <p class="mb-2">
                                    <strong>Grade:</strong> <?= $student['grade'] ?>
                                </p>

                                <p class="mb-3">
                                    <strong>Teachers:</strong> <?= $student['teacher_count'] ?>
                                </p>

                                <a href="student_detail.php?id=<?= $student['id'] ?>"
                                    class="btn btn-primary btn-sm">
                                    View Detail
                                </a>

                            </div>
                        </div>
                    </div>
                <?php } ?>

            <?php } else { ?>

                <p>No students found.</p>

            <?php } ?>

            <!-- Dynamic cards burada olacaq -->
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>