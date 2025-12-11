<?php
require_once __DIR__ . '/includes/helpers.php';
require_once __DIR__ . '/includes/auth.php';

redirect_if_logged_in();

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');
    if ($username === '' || $password === '') {
        $error = 'Username and password are required.';
    } else {
        $pdo = get_db();
        $user = authenticate($pdo, $username, $password);
        if ($user) {
            login_user($user);
            header('Location: index.php');
            exit;
        }
        $error = 'Invalid credentials.';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login | Resume CMS</title>
  <link rel="stylesheet" href="style.css">
</head>
<body class="auth-page">
  <div class="auth-card">
    <h1>Login</h1>
    <?php if ($error): ?>
      <div class="alert alert-error"><?php echo sanitize($error); ?></div>
    <?php endif; ?>
    <form method="POST" class="auth-form">
      <label>Username
        <input type="text" name="username" required>
      </label>
      <label>Password
        <input type="password" name="password" required>
      </label>
      <button type="submit" class="btn btn-primary full">Login</button>
    </form>
    <p class="auth-footer">No account yet? <a href="register.php">Register</a></p>
  </div>
</body>
</html>


