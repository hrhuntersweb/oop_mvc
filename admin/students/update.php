<?php
$pageTitle = "Update Student Info";

include '../partials/header.php';
include '../partials/sidebar.php';

require_once __DIR__ . "/../../models/StudentModel.php";

$id = (int) ($_GET['id'] ?? 0);

$studentModel = new StudentModel();

$student = $studentModel->getById($id);
?>

<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-lg-6">

            <div class="card shadow-sm border-0">
                <div class="card-body">

                    <h3 class="mb-4">Update Student Information</h3>

                    <form method="POST" action="./updateController.php">

                    <input type="hidden" name="id" value="<?= $student['id'] ?>">

                        <!-- Name -->
                        <div class="mb-3">
                            <label class="form-label">Student Name</label>
                            <input type="text" name="name" class="form-control" placeholder="Enter full name" value="<?= $student['name'] ?>">
                        </div>

                        <!-- Email -->
                        <div class="mb-3">
                            <label class="form-label">Email Address</label>
                            <input type="email" name="email" class="form-control" placeholder="Enter email" value="<?= $student['email'] ?>">
                        </div>

                        <!-- Grade -->
                        <div class="mb-3">
                            <label class="form-label">Grade</label>
                            <select name="grade" class="form-select">
                                <option selected disabled>Select grade</option>
                                <?php for($i = 1; $i <= 11; $i++): ?>
                                    <option value="<?= $i ?>" <?= ($student['grade'] == $i) ? 'selected' : '' ?>>
                                        <?= $i ?>
                                    </option>
                                <?php endfor; ?>
                            </select>
                        </div>

                        <!-- Buttons -->
                        <div class="d-flex justify-content-between">
                            <a href="index.php" class="btn btn-secondary">Back</a>
                            <button type="submit" class="btn btn-primary">
                                Save Student
                            </button>
                        </div>

                    </form>

                </div>
            </div>

        </div>
    </div>
</div>

<?php include '../partials/footer.php'; ?>