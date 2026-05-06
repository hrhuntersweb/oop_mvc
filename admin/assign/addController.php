<?php
require_once __DIR__ . "/../../models/AssignmentModel.php";

if ($_SERVER['REQUEST_METHOD'] === "POST") {

    $student_id = (int)($_POST['student_id'] ?? 0);
    $teacher_id = (int)($_POST['teacher_id'] ?? 0);

    if ($student_id <= 0 || $teacher_id <= 0) {
        header("Location: index.php?message=Student və teacher seçilməlidir");
        exit;
    }

    $assignmentModel = new AssignmentModel();
    $message = $assignmentModel->assign($student_id, $teacher_id);

    header("Location: index.php?message=" . urlencode($message));
    exit;
}