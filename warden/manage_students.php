<?php
require '../config.php';
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'warden') {
    header("Location: ../index.php");
    exit;
}

# Add new student
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $pdo->prepare("INSERT INTO users 
        (rollno,fname,lname,email,password,phone,branch,year_sem,guardian,address,role) 
        VALUES (?,?,?,?,?,?,?,?,?,?,'student')");

    $stmt->execute([
        $_POST['rollno'], $_POST['fname'], $_POST['lname'],
        $_POST['email'], $_POST['password'], $_POST['phone'],
        $_POST['branch'], $_POST['year'], $_POST['guardian'], $_POST['address']
    ]);

    header("Location: manage_students.php");
    exit;
}

$students = $pdo->query("SELECT * FROM users WHERE role='student'")->fetchAll();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Manage Students</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="../assets/style.css" rel="stylesheet">
</head>

<body>
<div class="container mt-4">
    <h3>Manage Students</h3>
    <hr>

    <form method="POST" class="row g-3 p-3 shadow bg-white rounded mb-4">
        <h5>Add Student</h5>
        <div class="col-md-3"><input class="form-control" name="rollno" placeholder="Roll No" required></div>
        <div class="col-md-3"><input class="form-control" name="fname" placeholder="First Name"></div>
        <div class="col-md-3"><input class="form-control" name="lname" placeholder="Last Name"></div>
        <div class="col-md-3"><input class="form-control" name="email" placeholder="Email"></div>
        <div class="col-md-3"><input class="form-control" name="password" placeholder="Password"></div>
        <div class="col-md-3"><input class="form-control" name="phone" placeholder="Phone"></div>
        <div class="col-md-3"><input class="form-control" name="branch" placeholder="Branch (CSE/ECE/etc)"></div>
        <div class="col-md-3"><input class="form-control" name="year" placeholder="Year/Sem" ></div>
        <div class="col-md-3"><input class="form-control" name="guardian" placeholder="Guardian Name"></div>
        <div class="col-md-6"><input class="form-control" name="address" placeholder="Address"></div>

        <div class="col-12">
            <button class="btn btn-teal">Add Student</button>
        </div>
    </form>

    <h5>Student List</h5>

    <table class="table table-bordered bg-white">
        <thead class="table-light">
            <tr>
                <th>Roll No</th>
                <th>Name</th>
                <th>Branch</th>
                <th>Year</th>
                <th>Phone</th>
                <th>Guardian</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($students as $s): ?>
            <tr>
                <td><?php echo $s['rollno']; ?></td>
                <td><?php echo $s['fname'].' '.$s['lname']; ?></td>
                <td><?php echo $s['branch']; ?></td>
                <td><?php echo $s['year_sem']; ?></td>
                <td><?php echo $s['phone']; ?></td>
                <td><?php echo $s['guardian']; ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <a href="dashboard.php" class="btn btn-secondary mt-3">Back</a>
</div>
</body>
</html>
