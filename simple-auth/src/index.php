<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dashboard - Simple Auth</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <main class="page">
    <header class="header">
      <p class="brand">Simple Auth</p>
      <p class="subtitle">Static frontend demonstration</p>
    </header>

    <section class="card">
      <h1 class="welcome">Welcome, John Doe!</h1>
      <p class="card-description">Here is your sample account information.</p>

      <div class="info-list">
        <div class="info-row">
          <span class="info-label">Username</span>
          <span class="info-value">John Doe</span>
        </div>
        <div class="info-row">
          <span class="info-label">Email</span>
          <span class="info-value">john.doe@example.com</span>
        </div>
        <div class="info-row">
          <span class="info-label">Account Status</span>
          <span class="info-value"><span class="status">Active</span></span>
        </div>
      </div>

      <a href="login.php" class="button button-secondary">Logout</a>
    </section>

    <p class="note">Demo only: account details are static and no session is stored.</p>
  </main>
</body>
</html>
