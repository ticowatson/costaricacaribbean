<?php
session_start();
include 'connect.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $pass  = $_POST['password'] ?? '';

    $stmt = $conn->prepare("SELECT * FROM users WHERE email = ? LIMIT 1");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $res = $stmt->get_result();
    $user = $res->fetch_assoc();

    if ($user && password_verify($pass, $user['password_hash'])) {
        if ((int)$user['is_active'] !== 1) {
            $error = "Your account is inactive. Please contact admin.";
        } else {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['name'];
            $_SESSION['role'] = $user['role']; // 'admin' or 'partner'

            // send them based on role
            if ($user['role'] === 'admin') {
                header("Location: admin_activity_options.php");
            } else {
                header("Location: partner_dashboard.php");
            }
            exit;
        }
    } else {
        $error = "Invalid email or password.";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
  <title>Login – Costa Rica Caribbean</title>
  <link rel="stylesheet" href="css/style.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
</head>
<body>
<?php include 'partials_site_header.php'; ?>

<div class="container" style="max-width:420px; margin-top:80px;">
  <div class="bg-white p-4 rounded-4 shadow-sm">
    <h2 class="mb-3">Login</h2>
    <?php if ($error): ?><div class="alert alert-danger"><?php echo $error; ?></div><?php endif; ?>
    <form method="post">
      <div class="mb-3">
        <label>Email</label>
        <input name="email" type="email" class="form-control" required>
      </div>
      <div class="mb-3">
        <label>Password</label>
        <input name="password" type="password" class="form-control" required>
      </div>
      <button class="btn btn-success w-100" type="submit">Log in</button>
    </form>
    <p class="mt-3 mb-0">No account? <a href="register.php">Create one</a></p>
  </div>
</div>

<?php include 'partials_site_footer.php'; ?>
</body>
</html>
