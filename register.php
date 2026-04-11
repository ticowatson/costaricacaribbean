<?php
session_start();
include 'connect.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name  = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $pass  = $_POST['password'] ?? '';
    $pass2 = $_POST['password2'] ?? '';

    if ($pass !== $pass2) {
        $error = "Passwords don't match.";
    } else {
        // check existing email
        $stmt = $conn->prepare("SELECT id FROM users WHERE email = ? LIMIT 1");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $res = $stmt->get_result();
        if ($res->num_rows) {
            $error = "This email is already registered.";
        } else {
            $hash = password_hash($pass, PASSWORD_DEFAULT);
            // since your table has role, we'll insert as partner
            $stmt2 = $conn->prepare("INSERT INTO users (name, email, password_hash, role, is_active) VALUES (?, ?, ?, 'partner', 1)");
            $stmt2->bind_param("sss", $name, $email, $hash);
            $stmt2->execute();
            $newId = $stmt2->insert_id;

            // login right away
            $_SESSION['user_id'] = $newId;
            $_SESSION['user_name'] = $name;
            $_SESSION['role'] = 'partner';

            header("Location: partner_dashboard.php");
            exit;
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
  <title>Create account – Costa Rica Caribbean</title>
  <link rel="stylesheet" href="css/style.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
</head>
<body>
<?php include 'partials_site_header.php'; ?>

<div class="container" style="max-width:460px; margin-top:80px;">
  <div class="bg-white p-4 rounded-4 shadow-sm">
    <h2 class="mb-3">Create Partner Account</h2>
    <?php if ($error): ?><div class="alert alert-danger"><?php echo $error; ?></div><?php endif; ?>
    <form method="post">
      <div class="mb-3">
        <label>Name</label>
        <input name="name" class="form-control" required>
      </div>
      <div class="mb-3">
        <label>Email</label>
        <input name="email" type="email" class="form-control" required>
      </div>
      <div class="mb-3">
        <label>Password</label>
        <input name="password" type="password" class="form-control" required>
      </div>
      <div class="mb-3">
        <label>Repeat password</label>
        <input name="password2" type="password" class="form-control" required>
      </div>
      <button class="btn btn-success w-100" type="submit">Create account</button>
    </form>
    <p class="mt-3 mb-0">Already have an account? <a href="login.php">Log in</a></p>
  </div>
</div>

<?php include 'partials_site_footer.php'; ?>
</body>
</html>
