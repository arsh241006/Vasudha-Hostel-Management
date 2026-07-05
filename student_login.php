<?php
require 'config.php';

$msg = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $pdo->prepare("SELECT * FROM users WHERE rollno=? AND password=? AND role='student'");
    $stmt->execute([$_POST['roll'], $_POST['password']]);
    $user = $stmt->fetch();

    if ($user) {
        $_SESSION['user'] = $user;
        header("Location: student/dashboard.php");
        exit;
    } else {
        $msg = "Invalid student credentials!";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Student Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="assets/style.css" rel="stylesheet">
</head>

<body>
<div class="container mt-4">

    <h3 class="text-center" style="color:#0d9488">Student Login</h3>

    <div class="login-card shadow mt-3 p-4 bg-white">

        <?php if ($msg): ?>
            <div class="alert alert-danger"><?php echo $msg; ?></div>
        <?php endif; ?>

        <form method="POST">
            <label class="form-label">Roll No</label>
            <input name="roll" class="form-control mb-2" required>

            <label class="form-label">Password</label>
            <input type="password" name="password" class="form-control mb-3" required>

            <button class="btn btn-teal w-100">Login</button>
        </form>
    </div>

</div>
</body>
</html>
