<?php
$pageTitle = "Students";

include '../partials/header.php';
include '../partials/sidebar.php';

require_once __DIR__ . "/../../models/StudentModel.php";

$studentModel = new StudentModel();
$students = $studentModel->read();
?>

<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Students</h2>
        <a href="create.php" class="btn btn-primary">Add Student</a>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle mb-0">
                    <thead class="table-dark">
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Grade</th>
                            <th>Teachers</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($students as $student) { ?>
                        <tr>
                            <td><?= $student['id'] ?></td>
                            <td><?= $student['name'] ?></td>
                            <td><?= $student['email'] ?></td>
                            <td><?= $student['grade'] ?></td>
                            <td class="text-center align-middle">
                                <?php if (!empty($student['teacher_names'])) { ?>
                                    <?php foreach (explode(', ', $student['teacher_names']) as $teacherName) { ?>
                                        <span class="badge bg-primary me-1"><?= $teacherName ?></span>
                                    <?php } ?>
                                    <?php } else { ?>
                                        <span class="text-muted">No teacher</span>
                                    <?php } ?>
                            </td>
                            <td>
                                <a href="update.php?id=<?= $student['id'] ?>" class="btn btn-sm btn-warning">Update</a>
                                <a href="delete.php?id=<?= $student['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Do you want to delete this student?')">Delete</a>
                            </td>
                        </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php include '../partials/footer.php'; ?>