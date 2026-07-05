<?php
require '../config.php';

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] != 'warden') {
    header("Location: ../index.php");
    exit;
}

$id = $_GET['id'];

$pdo->prepare("UPDATE complaint SET Status='Resolved' WHERE ComplaintID=?")->execute([$id]);

header("Location: complaints.php");
exit;
?>
