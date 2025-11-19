<?php
session_start();
require_once 'config.php';

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($username === '' || $password === '') {
        $error = 'Username dan password harus diisi.';
    } else {
        // cek username
        $stmt = $pdo->prepare("SELECT id FROM users WHERE username = ?");
        $stmt->execute([$username]);
        if ($stmt->rowCount() > 0) {
            $error = 'Username sudah digunakan.';
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $ins = $pdo->prepare("INSERT INTO users (username, password) VALUES (?, ?)");
            if ($ins->execute([$username, $hash])) {
                $success = 'Registrasi berhasil. Silakan login.';
                header("Refresh:2; url=login.php");
                exit;
            } else {
                $error = 'Gagal registrasi. Coba lagi.';
            }
        }
    }
}
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Register - Toko Roti</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
  <div class="container py-5">
    <div class="row justify-content-center">
      <div class="col-md-6">
        <div class="card shadow">
          <div class="card-body p-4">
            <h4 class="mb-3">Register</h4>
            <?php if ($error): ?>
              <div class="alert alert-danger"><?=htmlspecialchars($error)?></div>
            <?php endif;?>
            <?php if ($success): ?>
              <div class="alert alert-success"><?=htmlspecialchars($success)?></div>
            <?php endif;?>
            <form method="post">
              <div class="mb-3">
                <label class="form-label">Username</label>
                <input name="username" class="form-control" required>
              </div>
              <div class="mb-3">
                <label class="form-label">Password</label>
                <input name="password" type="password" class="form-control" required>
              </div>
              <button class="btn btn-primary w-100">Daftar</button>
            </form>
            <div class="mt-3 text-center">
              <a href="login.php">Sudah punya akun? Login</a>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

</body>
</html>
