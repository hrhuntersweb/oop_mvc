<?php
$pageTitle = "Dashboard";

include __DIR__ . "/partials/header.php";
include __DIR__ . "/partials/sidebar.php";

require_once __DIR__ . "/../models/StudentModel.php";
require_once __DIR__ . "/../models/TeacherModel.php";
require_once __DIR__ . "/../models/AssignmentModel.php";

$studentModel = new StudentModel();
$teacherModel = new TeacherModel();
$assignmentModel = new AssignmentModel();

$studentCount = $studentModel->getCount();
$teacherCount = $teacherModel->getCount();
$assignmentCount = $assignmentModel->getCount();
?>

<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Dashboard</h2>
    </div>

    <div class="row g-4">
        <div class="col-md-4">
            <div class="card shadow-sm border-0 dashboard-card">
                <div class="card-body">
                    <h5 class="card-title">Total Students</h5>
                    <p class="card-text fs-3 fw-bold"><?= $studentCount ?></p>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card shadow-sm border-0 dashboard-card">
                <div class="card-body">
                    <h5 class="card-title">Total Teachers</h5>
                    <p class="card-text fs-3 fw-bold"><?= $teacherCount ?></p>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card shadow-sm border-0 dashboard-card">
                <div class="card-body">
                    <h5 class="card-title">Assignments</h5>
                    <p class="card-text fs-3 fw-bold"><?= $assignmentCount ?></p>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'partials/footer.php'; ?>