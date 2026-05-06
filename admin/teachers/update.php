<?php
$pageTitle = "Update Teacher Info";

include '../partials/header.php';
include '../partials/sidebar.php';

require_once __DIR__ . "/../../models/TeacherModel.php";

$id = (int) ($_GET['id'] ?? 0);

$teacherModel = new TeacherModel();

$teacher = $teacherModel->getById($id);

// $statement = $conn->prepare("SELECT * FROM teachers WHERE id=?");
// $statement->bind_param("i", $id);

// $statement->execute();

// $result = $statement->get_result();
// $teachers = $result->fetch_assoc();
?>

<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-lg-6">

            <div class="card shadow-sm border-0">
                <div class="card-body">

                    <h3 class="mb-4">Add New Teacher</h3>

                    <form method="POST" action="updateController.php">

                    <input type="hidden" name="id" value="<?= $teacher['id'] ?>">

                        <!-- Name -->
                        <div class="mb-3">
                            <label class="form-label">Teacher Name</label>
                            <input type="text" name="name" class="form-control" placeholder="Enter full name" value="<?= $teacher['name'] ?>">
                        </div>

                        <!-- Subject -->
                        <div class="mb-3">
                            <label class="form-label">Subject</label>
                            <input type="text" name="subject" class="form-control" placeholder="Enter subject (e.g. Math)" value="<?= $teacher['subject'] ?>">
                        </div>

                        <!-- Buttons -->
                        <div class="d-flex justify-content-between">
                            <a href="index.php" class="btn btn-secondary">Back</a>
                            <button type="submit" class="btn btn-primary">
                                Save Teacher
                            </button>
                        </div>

                    </form>

                </div>
            </div>

        </div>
    </div>
</div>

<?php include '../partials/footer.php'; ?>