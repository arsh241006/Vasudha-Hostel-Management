<?php
require '../config.php';
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'warden') {
    header("Location: ../index.php");
    exit;
}

$rooms = $pdo->query("
    SELECT r.RoomNo, r.Type, r.Capacity,
        (SELECT COUNT(*) FROM allocation a WHERE a.RoomNo = r.RoomNo) AS filled
    FROM room r
    ORDER BY r.RoomNo
")->fetchAll();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Room Status</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-4">
    <h3>Room Status</h3>
    <hr>

    <table class="table table-bordered bg-white">
        <thead class="table-light">
        <tr>
            <th>Room No</th>
            <th>Type</th>
            <th>Capacity</th>
            <th>Filled</th>
            <th>Empty</th>
        </tr>
        </thead>

        <tbody>
        <?php foreach ($rooms as $r): 
            $empty = max(0, $r['Capacity'] - $r['filled']); 
        ?>
            <tr>
                <td><?php echo $r['RoomNo']; ?></td>
                <td><?php echo $r['Type']; ?></td>
                <td><?php echo $r['Capacity']; ?></td>
                <td><?php echo $r['filled']; ?></td>
                <td><?php echo $empty; ?></td>
            </tr>
        <?php endforeach; ?>
        </tbody>

    </table>
</div>
</body>
</html>
