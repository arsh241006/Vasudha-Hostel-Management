<?php
require '../config.php';
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'warden') {
    header("Location: ../index.php");
    exit;
}

$complaints = $pdo->query("SELECT * FROM complaint ORDER BY Date DESC")->fetchAll();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Complaints</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="../assets/style.css" rel="stylesheet">
</head>

<body>
<div class="container mt-4">
    <h3>Student Complaints</h3>
    <hr>

    <table class="table table-bordered bg-white">
        <thead class="table-light">
            <tr>
                <th>Roll No</th>
                <th>Description</th>
                <th>Date</th>
                <th>Status</th>
                <th>Resolve</th>
            </tr>
        </thead>

        <tbody>
            <?php foreach ($complaints as $c): ?>
            <tr>
                <td><?php echo $c['RollNo']; ?></td>
                <td><?php echo $c['Description']; ?></td>
                <td><?php echo $c['Date']; ?></td>
                <td>
                    <?php if ($c['Status'] == 'Pending'): ?>
                        <span class="badge bg-warning text-dark">Pending</span>
                    <?php else: ?>
                        <span class="badge bg-success">Resolved</span>
                    <?php endif; ?>
                </td>
                <td>
                    <?php if ($c['Status'] == 'Pending'): ?>
                    <a href="resolve_complaint.php?id=<?php echo $c['ComplaintID']; ?>" class="btn btn-sm btn-teal">Resolve</a>
                    <?php endif; ?>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>

    </table>

    <a href="dashboard.php" class="btn btn-secondary mt-3">Back</a>
</div>
</body>
</html>
