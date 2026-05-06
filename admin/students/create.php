<?php
$pageTitle = "Add Student";

include '../partials/header.php';
include '../partials/sidebar.php';
?>

<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-lg-6">

            <div class="card shadow-sm border-0">
                <div class="card-body">

                    <h3 class="mb-4">Add New Student</h3>

                    <form method="POST" action="addController.php">

                        <!-- Name -->
                        <div class="mb-3">
                            <label class="form-label">Student Name</label>
                            <input type="text" name="name" class="form-control" placeholder="Enter full name">
                        </div>

                        <!-- Email -->
                        <div class="mb-3">
                            <label class="form-label">Email Address</label>
                            <input type="email" name="email" class="form-control" placeholder="Enter email">
                        </div>

                        <!-- Grade -->
                        <div class="mb-3">
                            <label class="form-label">Grade</label>
                            <select name="grade" class="form-select">
                                <option selected disabled>Select grade</option>
                                <?php for($i = 1; $i <= 11; $i++): ?>
                                    <option value="<?= $i ?>"><?= $i ?></option>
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