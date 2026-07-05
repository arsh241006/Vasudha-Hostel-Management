<?php
require '../config.php';
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'warden') {
    header("Location: ../index.php");
    exit;
}

$students = $pdo->query("
    SELECT 
        u.RollNo,
        CONCAT(u.fname,' ',u.lname) AS name,
        a.RoomNo
    FROM users u
    LEFT JOIN allocation a ON u.RollNo = a.RollNo
    WHERE u.role='student'
    ORDER BY u.RollNo
")->fetchAll();
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Student Room Allocation</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-4">
    <h3>Student Room Allocation</h3>
    <hr>

    <table class="table table-bordered bg-white">
        <thead class="table-light">
        <tr>
            <th>Roll No</th>
            <th>Name</th>
            <th>Room No</th>
            <th>Action</th>
        </tr>
        </thead>

        <tbody>
        <?php foreach ($students as $s): ?>
            <tr>
                <td><?php echo htmlspecialchars($s['RollNo']); ?></td>
                <td><?php echo htmlspecialchars($s['name']); ?></td>
                <td><?php echo $s['RoomNo'] ? htmlspecialchars($s['RoomNo']) : "Not Allocated"; ?></td>
                <td>
                    <a href="allocate_room.php?roll=<?php echo urlencode($s['RollNo']); ?>" class="btn btn-sm btn-primary">
                        Allocate / Change
                    </a>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>

    </table>
</div>
</body>
</html>
