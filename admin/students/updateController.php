<?php
require_once __DIR__ . "/../../models/StudentModel.php";

if ($_SERVER['REQUEST_METHOD'] === "POST") {
    
    $data = [
        'id' => (int) ($_POST['id'] ?? 0),
        'name' => $_POST['name'] ?? '',
        'email' => $_POST['email'] ?? '',
        'grade' => (int) ($_POST['grade'] ?? 0)
    ];

    $studentModel = new StudentModel();

    $message = $studentModel->update($data);

    header("Location: index.php?message=" . $message);
    exit;
}
?>