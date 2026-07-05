<?php
require '../config.php';

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'student') {
    header("Location: ../index.php");
    exit;
}

$user = $_SESSION['user'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $pdo->prepare("INSERT INTO complaint (RollNo,Description,Date,Status) VALUES (?,?,CURDATE(),'Pending')");
    $stmt->execute([$user['rollno'], $_POST['desc']]);
    $msg = "Complaint submitted successfully!";
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Submit Complaint</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="../assets/style.css" rel="stylesheet">
</head>

<body>
<div class="container mt-4">

    <h3>Submit Complaint</h3>
    <hr>

    <?php if (!empty($msg)): ?>
        <div class="alert alert-success"><?php echo $msg; ?></div>
    <?php endif; ?>

    <form method="POST" class="p-3 bg-white shadow-sm rounded">
        <label class="form-label">Complaint Description</label>
        <textarea class="form-control" name="desc" rows="4" required></textarea>
        <button class="btn btn-teal mt-3">Submit</button>
    </form>

    <a href="dashboard.php" class="btn btn-secondary mt-3">Back</a>

</div>
</body>
</html>
