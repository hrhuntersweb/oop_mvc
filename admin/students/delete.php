<?php
require_once __DIR__ . "/../../models/StudentModel.php";

$id = (int) $_GET["id"];

$studentModel = new StudentModel();

$message = $studentModel->delete($id);

header("Location: index.php?message=" . $message);
exit;
?>