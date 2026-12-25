<?php
require __DIR__ . '/config/data.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

  $name = $_POST['username'];
  $email = $_POST['email'];
  $password = $_POST['password'];

  $errors = [];
  try {
    $auth_query = "INSERT INTO users (name, email, password) VALUES (:name, :email, :password)";
    $stmt = $pdo->prepare($auth_query);

    $status = $stmt->execute([
      "name" => $name,
      "email" => $email,
      "password" => $password
    ]);
    if (!$status) {
      header("Location: sign_up.php");
      $errors[] = "eruuuuuur";
    }
    header("Location: login.php");
    exit();
  } catch (PDOException $e) {
    die('Erreur.');
  }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Sign Up - Simple Auth</title>
  <link rel="stylesheet" href="style.css">
</head>

<body>
  <main class="page">
    <header class="header">
      <p class="brand">Simple Auth</p>
      <p class="subtitle">Static frontend demonstration</p>
    </header>

    <section class="card">
      <h1>Create an account</h1>
      <p class="card-description">Fill in the fields below to sign up.</p>

      <form action="" method="post">
        <div class="form-group">
          <label for="username"></label>
          <input type="text" id="username" name="username" placeholder="John Doe" required>
        </div>

        <div class="form-group">
          <label for="email">Email</label>
          <input type="email" id="email" name="email" placeholder="john.doe@example.com" required>
        </div>

        <div class="form-group">
          <label for="password">Password</label>
          <input type="password" id="password" name="password" placeholder="At least 8 characters" minlength="8" required>
          <p class="form-hint">Use at least 8 characters.</p>
        </div>

        <button type="submit" class="button button-primary">Sign Up</button>
      </form>

      <p class="card-footer">Already have an account? <a href="login.php">Login</a></p>
    </section>

    <p class="note">Demo only: form data is not saved or verified.</p>
  </main>
</body>

</html>