<?php
require_once __DIR__ . "/../../models/TeacherModel.php";

if ($_SERVER['REQUEST_METHOD'] === "POST") {

    $data = [
        'name' => $_POST['name'] ?? '',
        'subject' => $_POST['subject'] ?? ''
    ];

    $teacherModel = new TeacherModel();

    $message = $teacherModel->create($data);

    header("Location: index.php?message=" . $message);
    exit;
}
?>