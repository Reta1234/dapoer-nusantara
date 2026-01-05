<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Login Admin • Dapoer Nusantara</title>
  <link rel="stylesheet" href="../../dist/css/auth.css">
</head>
<body>

<div class="auth-wrapper">
  <div class="auth-card">
    <div class="auth-brand">Dapoer Nusantara</div>
    <p class="auth-sub">Masuk ke panel admin</p>

    <form class="auth-form" action="proses_login.php" method="POST">
      <div class="form-group">
        <label for="username">Username</label>
        <input id="username" type="text" name="username" placeholder="Username" required>
      </div>

      <div class="form-group">
        <label for="password">Password</label>
        <input id="password" type="password" name="password" placeholder="Password" required>
      </div>

      <button type="submit" class="btn-submit">Masuk</button>
    </form>

    <div class="auth-footer">© <?= date('Y') ?> Dapoer Nusantara</div>
  </div>
</div>

</body>
</html>
