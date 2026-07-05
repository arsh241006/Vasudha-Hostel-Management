<?php
require '../config.php';

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'warden') {
    header("Location: ../index.php");
    exit;
}

$roll = $_GET['roll'];

$pdo->prepare("DELETE FROM allocation WHERE RollNo = ?")->execute([$roll]);

header("Location: student_rooms.php");
exit;
