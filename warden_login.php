<?php
require 'config.php';

$msg = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $pdo->prepare("SELECT * FROM users WHERE email=? AND password=? AND role='warden'");
    $stmt->execute([$_POST['email'], $_POST['password']]);
    $user = $stmt->fetch();

    if ($user) {
        $_SESSION['user'] = $user;
        header("Location: warden/dashboard.php");
        exit;
    } else {
        $msg = "Invalid warden credentials!";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Warden Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="assets/style.css" rel="stylesheet">
</head>

<body>
<div class="container mt-4">

    <h3 class="text-center" style="color:#0d9488">Warden Login</h3>

    <div class="login-card shadow mt-3 p-4 bg-white">

        <?php if ($msg): ?>
            <div class="alert alert-danger"><?php echo $msg; ?></div>
        <?php endif; ?>

        <form method="POST">
            <label class="form-label">Email</label>
            <input name="email" class="form-control mb-2" required>

            <label class="form-label">Password</label>
            <input type="password" name="password" class="form-control mb-3" required>

            <button class="btn btn-dark w-100">Login</button>
        </form>
    </div>

</div>
</body>
</html>
