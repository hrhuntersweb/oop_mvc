<?php
$pageTitle = "Assign Teacher";

include '../partials/header.php';
include '../partials/sidebar.php';

require_once __DIR__ . "/../../models/AssignmentModel.php";

$assignmentModel = new AssignmentModel();

$students = $assignmentModel->getStudents();
$teachers = $assignmentModel->getTeachers();
$assignments = $assignmentModel->getAssignments();
?>

<div class="container-fluid">
    <?php if (isset($_GET['message'])) { ?>
        <div class="alert alert-success alert-dismissible fade show">
            <?= htmlspecialchars($_GET['message']) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php } ?>
    <div class="row g-4">
        <div class="col-lg-5">
            <div class="card shadow-sm border-0">
                <div class="card-body">
                    <h3 class="mb-4">Assign Teacher to Student</h3>

                    <form method="POST" action="addController.php">
                        <div class="mb-3">
                            <label class="form-label">Select Student</label>
                            <select name="student_id" class="form-select" required>
                                <option value="" selected disabled>Choose student</option>
                                <?php foreach ($students as $student) { ?>
                                    <option value="<?= $student['id'] ?>"><?= htmlspecialchars($student['name']) ?></option>
                                <?php } ?>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Select Teacher</label>
                            <select name="teacher_id" class="form-select" required>
                                <option value="" selected disabled>Choose teacher</option>
                                <?php foreach ($teachers as $teacher) { ?>
                                    <option value="<?= $teacher['id'] ?>"><?= htmlspecialchars($teacher['name']) ?></option>
                                <?php } ?>
                            </select>
                        </div>

                        <button type="submit" class="btn btn-success">Assign</button>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-lg-7">
            <div class="card shadow-sm border-0">
                <div class="card-body">
                    <h3 class="mb-4">Assigned List</h3>

                    <div class="table-responsive">
                        <table class="table table-bordered table-hover align-middle mb-0">
                            <thead class="table-dark">
                                <tr>
                                    <th>#</th>
                                    <th>Student Name</th>
                                    <th>Grade</th>
                                    <th>Teacher Name</th>
                                    <th>Subject</th>
                                </tr>
                            </thead>
                           <tbody>
                                <?php if (!empty($assignments)) { ?>
                                    <?php $count = 1; ?>
                                    <?php foreach ($assignments as $assignment) { ?>
                                        <tr>
                                            <td><?= $count++ ?></td>
                                            <td><?= htmlspecialchars($assignment['student_name']) ?></td>
                                            <td><?= htmlspecialchars($assignment['grade']) ?></td>
                                            <td><?= htmlspecialchars($assignment['teacher_name']) ?></td>
                                            <td><?= htmlspecialchars($assignment['subject']) ?></td>
                                        </tr>
                                    <?php } ?>
                                <?php } else { ?>
                                    <tr>
                                        <td colspan="5" class="text-center text-muted">No assignments found</td>
                                    </tr>
                                <?php } ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include '../partials/footer.php'; ?>