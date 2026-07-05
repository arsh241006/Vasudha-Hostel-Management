<?php
require '../config.php';

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'warden') {
    header("Location: ../index.php");
    exit;
}

$rooms = $pdo->query("SELECT * FROM room ORDER BY RoomNo")->fetchAll();
$students = $pdo->query("
    SELECT * FROM users 
    WHERE role='student' 
    AND rollno NOT IN (SELECT RollNo FROM allocation)
    ORDER BY rollno
")->fetchAll();

$message = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $room = $_POST['room'];
    $rolls = $_POST['rolls'];

    foreach ($rolls as $r) {
        $stmt = $pdo->prepare("INSERT INTO allocation (RollNo, RoomNo, DateOfAllocation) VALUES (?, ?, CURDATE())");
        $stmt->execute([$r, $room]);
    }

    $message = "Room successfully allocated!";
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Allocate Room</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-3">

<h3>Allocate Room</h3>
<hr>

<?php if ($message): ?>
    <div class="alert alert-success"><?= $message ?></div>
<?php endif; ?>

<form method="POST" class="col-md-6">

    <label class="form-label">Select Room</label>
    <select name="room" class="form-select" required>
        <?php foreach ($rooms as $r): ?>
            <option value="<?= $r['RoomNo'] ?>">
                <?= $r['RoomNo'] ?> (Capacity: <?= $r['Capacity'] ?>)
            </option>
        <?php endforeach; ?>
    </select>

    <label class="form-label mt-3">Select Student(s)</label>
    <select name="rolls[]" class="form-select" multiple size="10" required>
        <?php foreach ($students as $s): ?>
            <option value="<?= $s['rollno'] ?>">
                <?= $s['rollno'] ?> - <?= $s['fname'] . " " . $s['lname'] ?>
            </option>
        <?php endforeach; ?>
    </select>
    <small class="text-muted">Hold CTRL to select multiple students</small>

    <button class="btn btn-primary mt-3">Allocate</button>
</form>

</body>
</html>
