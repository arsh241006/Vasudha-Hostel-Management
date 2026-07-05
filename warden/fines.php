<?php
require '../config.php';
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'warden') {
    header("Location: ../index.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $stmt = $pdo->prepare("INSERT INTO fine (RollNo,Violation,Amount,Status) VALUES (?,?,?,?)");
    $stmt->execute([ $_POST['roll'], $_POST['violation'], $_POST['amount'], 'Pending' ]);
    header("Location: fines.php");
    exit;
}

$fines = $pdo->query("SELECT * FROM fine")->fetchAll();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Fines</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="../assets/style.css" rel="stylesheet">
</head>
<body>
<div class="container mt-4">
    <h3>Fine Management</h3>
    <hr>

    <form method="POST" class="row g-3 p-3 shadow bg-white rounded mb-4">
        <h5>Add Fine</h5>
        <div class="col-md-3"><input class="form-control" name="roll" placeholder="Roll No" required></div>
        <div class="col-md-4"><input class="form-control" name="violation" placeholder="Violation"></div>
        <div class="col-md-2"><input class="form-control" name="amount" placeholder="Amount"></div>

        <div class="col-md-12">
            <button class="btn btn-teal">Add Fine</button>
        </div>
    </form>

    <h5>Fine List</h5>

    <table class="table table-bordered bg-white">
        <thead class="table-light">
            <tr>
                <th>Roll No</th>
                <th>Violation</th>
                <th>Amount</th>
                <th>Status</th>
            </tr>
        </thead>

        <tbody>
            <?php foreach ($fines as $f): ?>
            <tr>
                <td><?php echo $f['RollNo']; ?></td>
                <td><?php echo $f['Violation']; ?></td>
                <td><?php echo $f['Amount']; ?></td>
                <td><?php echo $f['Status']; ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>

    </table>

    <a href="dashboard.php" class="btn btn-secondary mt-3">Back</a>
</div>
</body>
</html>
