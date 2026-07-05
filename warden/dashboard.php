<?php
require '../config.php';
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'warden') {
    header("Location: ../index.php");
    exit;
}

$totalRooms   = $pdo->query("SELECT COUNT(*) AS c FROM room")->fetch()['c'];
$occupied     = $pdo->query("SELECT COUNT(*) AS c FROM room WHERE Status='Occupied'")->fetch()['c'];
$students     = $pdo->query("SELECT COUNT(*) AS c FROM users WHERE role='student'")->fetch()['c'];
$pendingCompl = $pdo->query("SELECT COUNT(*) AS c FROM complaint WHERE Status='Pending'")->fetch()['c'];
?>
<!DOCTYPE html>
<html>
<head>
    <title>Warden Dashboard</title>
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

<div class="container-fluid mt-4">
    <div class="row">

        <!-- SIDEBAR -->
        <div class="col-md-3 sidebar">
            <h5>Warden Panel</h5>
            <hr>
            <ul class="nav flex-column">

                <li><a class="nav-link" href="dashboard.php">Dashboard</a></li>

                <!-- NEW LINKS ADDED HERE -->
                <li><a class="nav-link" href="allocate_room.php">Allocate Room</a></li>
                <li><a class="nav-link" href="room_status.php">Room Status</a></li>
                <li><a class="nav-link" href="student_rooms.php">Student Room Allocation</a></li>
                <!-- END NEW LINKS -->

                <li><a class="nav-link" href="manage_students.php">Manage Students</a></li>
                <li><a class="nav-link" href="manage_rooms.php">Manage Rooms</a></li>
                <li><a class="nav-link" href="fines.php">Fines</a></li>
                <li><a class="nav-link" href="complaints.php">Complaints</a></li>
                <li><a class="nav-link" href="reports.php">Reports</a></li>
            </ul>
        </div>

        <!-- MAIN CONTENT -->
        <div class="col-md-9">
            <h3>Dashboard Overview</h3>

            <div class="row g-3 mt-1">
                <div class="col-md-3">
                    <div class="card p-3 shadow-sm">
                        <h6>Total Rooms</h6>
                        <h3><?php echo $totalRooms; ?></h3>
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="card p-3 shadow-sm">
                        <h6>Occupied</h6>
                        <h3><?php echo $occupied; ?></h3>
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="card p-3 shadow-sm">
                        <h6>Total Students</h6>
                        <h3><?php echo $students; ?></h3>
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="card p-3 shadow-sm">
                        <h6>Pending Complaints</h6>
                        <h3><?php echo $pendingCompl; ?></h3>
                    </div>
                </div>
            </div>

            <hr class="mt-4">

            <h5>Recent Complaints</h5>
            <?php
            $recent = $pdo->query("SELECT * FROM complaint ORDER BY Date DESC LIMIT 5")->fetchAll();
            ?>

            <table class="table table-bordered bg-white">
                <thead class="table-light">
                    <tr>
                        <th>Roll No</th>
                        <th>Description</th>
                        <th>Date</th>
                        <th>Status</th>
                    </tr>
                </thead>

                <tbody>
                <?php foreach ($recent as $r): ?>
                    <tr>
                        <td><?php echo $r['RollNo']; ?></td>
                        <td><?php echo htmlspecialchars($r['Description']); ?></td>
                        <td><?php echo $r['Date']; ?></td>
                        <td>
                            <?php if ($r['Status'] === 'Pending'): ?>
                                <span class="badge bg-warning text-dark">Pending</span>
                            <?php else: ?>
                                <span class="badge bg-success">Resolved</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>

            </table>
        </div>
    </div>
</div>

</body>
</html>
