<?php
require_once __DIR__ . "/../../models/StudentModel.php";

if ($_SERVER['REQUEST_METHOD'] === "POST") {

    $data = [
        'name' => $_POST['name'] ?? '',
        'email' => $_POST['email'] ?? '',
        'grade' => $_POST['grade'] ?? ''
    ];

    $studentModel = new StudentModel();

    $message = $studentModel->create($data);

    header("Location: index.php?message=" . $message);
    exit;
}