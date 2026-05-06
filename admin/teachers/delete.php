<?php
require_once __DIR__ . "/../../models/TeacherModel.php";

if (!isset($_GET['id'])) {
    header("Location: index.php");
    exit;
}

$id = (int) $_GET["id"];

$teacherModel = new TeacherModel();

$message = $teacherModel->delete($id);

header("Location: index.php?message=" . $message);
exit;
?>