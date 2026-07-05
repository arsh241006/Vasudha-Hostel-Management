<?php
require '../config.php';

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'student') {
    header("Location: ../index.php");
    exit;
}

$user = $_SESSION['user'];

$allocation = $pdo->prepare("SELECT * FROM allocation WHERE RollNo=?");
$allocation->execute([$user['rollno']]);
$alloc = $allocation->fetch();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Student Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="../assets/style.css" rel="stylesheet">
</head>

<body>
<nav class="navbar navbar-dark">
    <div class="container">
        <span class="navbar-brand">
            <img src="../assets/logo.svg" width="40"> Vasudha Girls Hostel
        </span>
        <a href="../logout.php" class="btn btn-light">Logout</a>
    </div>
</nav>

<div class="container mt-4">

    <h3>Welcome, <?php echo $user['fname']; ?> 👋</h3>
    <hr>

    <div class="row g-3 mt-2">

        <!-- Profile Card -->
        <div class="col-md-4">
            <div class="card p-3 shadow-sm">
                <h6>Profile</h6>
                <p><b>Roll No:</b> <?php echo $user['rollno']; ?></p>
                <p><b>Branch:</b> <?php echo $user['branch']; ?></p>
                <p><b>Year:</b> <?php echo $user['year_sem']; ?></p>
                <p><b>Phone:</b> <?php echo $user['phone']; ?></p>
            </div>
        </div>

        <!-- Room Card -->
        <div class="col-md-4">
            <div class="card p-3 shadow-sm">
                <h6>Room Details</h6>
                <?php if ($alloc): ?>
                    <p><b>Room No:</b> <?php echo $alloc['RoomNo']; ?></p>
                    <p><b>Allocated On:</b> <?php echo $alloc['DateOfAllocation']; ?></p>
                <?php else: ?>
                    <p class="text-danger">Room not allocated yet.</p>
                <?php endif; ?>
            </div>
        </div>

        <!-- Quick Links -->
        <div class="col-md-4">
            <div class="card p-3 shadow-sm">
                <h6>Quick Menu</h6>
                <a href="submit_complaint.php" class="btn btn-teal w-100 mb-2">Submit Complaint</a>
                <a href="fines.php" class="btn btn-outline-dark w-100 mb-2">View Fines</a>
                <a href="mess_bill.php" class="btn btn-outline-dark w-100">Mess Bill</a>
            </div>
        </div>

    </div>

</div>

</body>
</html>
