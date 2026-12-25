<?php
require __DIR__ . '/config/data.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST'){

  $email = $_POST['email'];
  $password = $_POST['password'];

  $stmt = $pdo->prepare("SELECT email , password FROM users WHERE email = ? ");
  if ($email)


    if (!$) {
      header("Location: sign_up.php");
      $errors[] = "eruuuuuur";
    }
    header("Location: login.php");
    exit();

}

?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login - Simple Auth</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <main class="page">
    <header class="header">
      <p class="brand">Simple Auth</p>
      <p class="subtitle">Static frontend demonstration</p>
    </header>

    <section class="card">
      <h1>Login</h1>
      <p class="card-description">Enter your email and password to continue.</p>

      <form action="index.php" method="post">
        <div class="form-group">
          <label for="email">Email</label>
          <input type="email" id="email" name="email" placeholder="john.doe@example.com" autocomplete="email" required>
        </div>

        <div class="form-group">
          <label for="password">Password</label>
          <input type="password" id="password" name="password" placeholder="Your password" autocomplete="current-password" required>
        </div>

        <button type="submit" class="button button-primary">Login</button>
      </form>

      <p class="card-footer">Don't have an account? <a href="sign_up.php">Sign Up</a></p>
    </section>

    <p class="note">Demo only: credentials are not checked.</p>
  </main>
</body>
</html>
