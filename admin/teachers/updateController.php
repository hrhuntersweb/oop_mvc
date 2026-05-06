<?php
require_once __DIR__ . "/../../models/TeacherModel.php";

if ($_SERVER['REQUEST_METHOD'] === "POST") {
    
    $data = [
        'id' => (int) ($_POST['id'] ?? 0),
        'name' => $_POST['name'] ?? '',
        'subject' => $_POST['subject'] ?? '',
    ];

    $teacherModel = new TeacherModel();

    $message = $teacherModel->update($data);

    header("Location: index.php?message=" . $message);
    exit;
}
?>