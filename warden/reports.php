<?php
require '../config.php';
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'warden') {
    header("Location: ../index.php");
    exit;
}

$rooms = $pdo->query("SELECT * FROM room")->fetchAll();
$students = $pdo->query("SELECT * FROM users WHERE role='student'")->fetchAll();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Reports</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="../assets/style.css" rel="stylesheet">
</head>

<body>
<div class="container mt-4">

    <h3>Reports</h3>
    <hr>

    <h5>Room Occupancy</h5>
    <table class="table table-bordered bg-white mb-5">
        <thead><tr><th>Room No</th><th>Type</th><th>Status</th></tr></thead>
        <tbody>
        <?php foreach ($rooms as $r): ?>
        <tr>
            <td><?php echo $r['RoomNo']; ?></td>
            <td><?php echo $r['Type']; ?></td>
            <td><?php echo $r['Status']; ?></td>
        </tr>
        <?php endforeach; ?>
        </tbody>
    </table>

    <h5>Student Directory</h5>
    <table class="table table-bordered bg-white">
        <thead><tr><th>Roll No</th><th>Name</th><th>Branch</th><th>Year</th></tr></thead>
        <tbody>
        <?php foreach ($students as $s): ?>
        <tr>
            <td><?php echo $s['rollno']; ?></td>
            <td><?php echo $s['fname'].' '.$s['lname']; ?></td>
            <td><?php echo $s['branch']; ?></td>
            <td><?php echo $s['year_sem']; ?></td>
        </tr>
        <?php endforeach; ?>
        </tbody>
    </table>

    <a href="dashboard.php" class="btn btn-secondary mt-3">Back</a>
</div>
</body>
</html>
