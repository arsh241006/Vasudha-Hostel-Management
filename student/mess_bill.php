<?php
require '../config.php';

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'student') {
    header("Location: ../index.php");
    exit;
}

$user = $_SESSION['user'];
$stmt = $pdo->prepare("SELECT * FROM messbill WHERE RollNo=?");
$stmt->execute([$user['rollno']]);
$bills = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Mess Bill</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="../assets/style.css" rel="stylesheet">
</head>

<body>
<div class="container mt-4">

    <h3>Mess Bill</h3>
    <hr>

    <table class="table table-bordered bg-white">
        <thead class="table-light">
            <tr>
                <th>Month</th>
                <th>Amount</th>
                <th>Status</th>
            </tr>
        </thead>

        <tbody>
        <?php foreach ($bills as $b): ?>
            <tr>
                <td><?php echo $b['Month']; ?></td>
                <td><?php echo $b['Amount']; ?></td>
                <td><?php echo $b['Status']; ?></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>

    <a href="dashboard.php" class="btn btn-secondary mt-3">Back</a>

</div>
</body>
</html>
