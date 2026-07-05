<?php
require '../config.php';
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'warden') {
    header("Location: ../index.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $pdo->prepare("INSERT INTO room (RoomNo,Type,Capacity,Status) VALUES (?,?,?,?)");
    $stmt->execute([ $_POST['room'], $_POST['type'], $_POST['capacity'], 'Vacant' ]);

    header("Location: manage_rooms.php");
    exit;
}

$rooms = $pdo->query("SELECT * FROM room ORDER BY RoomNo")->fetchAll();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Manage Rooms</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="../assets/style.css" rel="stylesheet">
</head>

<body>
<div class="container mt-4">
    <h3>Manage Rooms</h3>
    <hr>

    <form method="POST" class="row g-3 p-3 shadow bg-white rounded mb-4">
        <h5>Add Room</h5>
        <div class="col-md-3"><input class="form-control" name="room" placeholder="Room Number" required></div>

        <div class="col-md-3">
            <select class="form-select" name="type">
                <option value="AC">AC</option>
                <option value="Non-AC">Non-AC</option>
            </select>
        </div>

        <div class="col-md-3"><input class="form-control" name="capacity" placeholder="Capacity"></div>

        <div class="col-md-12">
            <button class="btn btn-teal">Add Room</button>
        </div>
    </form>

    <h5>Room List</h5>

    <a href="allocate_room.php" class="btn btn-teal mb-3">Allocate Room</a>


    <table class="table table-bordered bg-white">
        <thead class="table-light">
            <tr>
                <th>Room No</th>
                <th>Type</th>
                <th>Capacity</th>
                <th>Status</th>
            </tr>
        </thead>

        <tbody>
            <?php foreach ($rooms as $r): ?>
            <tr>
                <td><?php echo $r['RoomNo']; ?></td>
                <td><?php echo $r['Type']; ?></td>
                <td><?php echo $r['Capacity']; ?></td>
                <td><?php echo $r['Status']; ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <a href="dashboard.php" class="btn btn-secondary mt-3">Back</a>
</div>
</body>
</html>
