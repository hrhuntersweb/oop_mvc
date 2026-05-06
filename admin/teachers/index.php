<?php
$pageTitle = "Teachers";

include '../partials/header.php';
include '../partials/sidebar.php';

require_once __DIR__ . "/../../models/TeacherModel.php";

$teacherModel = new TeacherModel();
$teachers = $teacherModel->read();
?>

<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Teachers</h2>
        <a href="create.php" class="btn btn-primary">Add Teacher</a>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle mb-0">
                    <thead class="table-dark">
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Subject</th>
                            <th>Students</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($teachers as $teacher) { ?>
                        <tr>
                            <td><?= $teacher['id'] ?></td>
                            <td><?= $teacher['name'] ?></td>
                            <td><?= $teacher['subject'] ?></td>
                            <td>
                                <?php if (!empty($teacher['student_names'])) { ?>
                                    <?php foreach (explode(', ', $teacher['student_names']) as $studentName) { ?>
                                        <span class="badge bg-success me-1"><?= $studentName ?></span>
                                    <?php } ?>
                                <?php } else { ?>
                                    <span class="text-muted">No students</span>
                                <?php } ?>
                            </td>
                            <td>
                                <a href="update.php?id=<?= $teacher['id'] ?>" class="btn btn-sm btn-warning">Update</a>
                                <a href="delete.php?id=<?= $teacher['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Do you want to delete this teacher?')">Delete</a>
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