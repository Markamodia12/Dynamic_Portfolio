<?php
require_once __DIR__ . '/includes/helpers.php';
require_once __DIR__ . '/includes/auth.php';

redirect_if_logged_in();

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');
    $fullName = trim($_POST['full_name'] ?? '');

    if ($username === '' || $password === '' || $fullName === '') {
        $error = 'All fields are required.';
    } else {
        $pdo = get_db();
        if (find_user_by_username($pdo, $username)) {
            $error = 'Username already exists.';
        } else {
            $userId = create_user($pdo, $username, $password, $fullName);
            $user = [
                'id' => $userId,
                'username' => $username,
                'full_name' => $fullName,
            ];
            login_user($user);
            header('Location: index.php');
            exit;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Register | Resume CMS</title>
  <link rel="stylesheet" href="style.css">
</head>
<body class="auth-page">
  <div class="auth-card">
    <h1>Create Account</h1>
    <?php if ($error): ?>
      <div class="alert alert-error"><?php echo sanitize($error); ?></div>
    <?php endif; ?>
    <form method="POST" class="auth-form">
      <label>Full name
        <input type="text" name="full_name" required>
      </label>
      <label>Username
        <input type="text" name="username" required>
      </label>
      <label>Password
        <input type="password" name="password" required>
      </label>
      <button type="submit" class="btn btn-primary full">Register</button>
    </form>
    <p class="auth-footer">Already have an account? <a href="login.php">Login</a></p>
  </div>
</body>
</html>


