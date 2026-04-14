<?php
session_start();

if (isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true) {
    header("Location: caribe_vibes_rental_site/admin_rental_overview.php");
    exit;
}

$error = '';
$valid_user = 'admin';
$valid_hash = 'PASTE_REAL_HASH_HERE';

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $user = trim($_POST['username'] ?? '');
    $pass = $_POST['password'] ?? '';

    if ($user === $valid_user && password_verify($pass, $valid_hash)) {
        session_regenerate_id(true);
        $_SESSION['logged_in'] = true;
        header("Location: caribe_vibes_rental_site/admin_rental_overview.php");
        exit;
    } else {
        $error = "❌ Invalid credentials.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light d-flex justify-content-center align-items-center" style="height: 100vh;">
<div class="card shadow p-4" style="min-width: 320px;">
    <h3 class="mb-3 text-center text-primary">🔐 Admin Login</h3>
    <?php if ($error): ?>
    <div class="alert alert-danger"><?= $error ?></div>
    <?php endif; ?>
    <form method="POST">
        <input type="text" name="username" class="form-control mb-3" placeholder="Username" required>
        <input type="password" name="password" class="form-control mb-3" placeholder="Password" required>
        <button class="btn btn-primary w-100">Login</button>
    </form>
</div>
</body>
</html>
