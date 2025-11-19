<?php
require_once 'auth.php';
require_once 'config.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = trim($_POST['nama'] ?? '');
    $harga = intval($_POST['harga'] ?? 0);
    $stok = intval($_POST['stok'] ?? 0);

    if ($nama === '' || $harga <= 0) {
        $error = 'Nama dan harga wajib diisi (harga > 0).';
    } else {
        // proses upload foto
        if (isset($_FILES['foto']) && $_FILES['foto']['error'] === UPLOAD_ERR_OK) {
            $tmp = $_FILES['foto']['tmp_name'];
            $orig = $_FILES['foto']['name'];
            $ext = pathinfo($orig, PATHINFO_EXTENSION);
            $allowed = ['jpg','jpeg','png','gif'];
            if (!in_array(strtolower($ext), $allowed)) {
                $error = 'Format gambar tidak didukung.';
            } else {
                $newName = time().'_'.bin2hex(random_bytes(4)).'.'.$ext;
                $dest = __DIR__ . '/uploads/' . $newName;
                if (move_uploaded_file($tmp, $dest)) {
                    $ins = $pdo->prepare("INSERT INTO kue (nama, harga, stok, foto) VALUES (?, ?, ?, ?)");
                    if ($ins->execute([$nama, $harga, $stok, $newName])) {
                        header('Location: dashboard.php');
                        exit;
                    } else {
                        $error = 'Gagal menyimpan data.';
                        if (file_exists($dest)) unlink($dest);
                    }
                } else {
                    $error = 'Gagal memindahkan file upload.';
                }
            }
        } else {
            $error = 'Silakan upload foto kue.';
        }
    }
}
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Tambah Kue</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-4">
  <a href="dashboard.php" class="btn btn-link">&larr; Kembali</a>
  <div class="card p-4 shadow">
    <h5>Tambah Kue</h5>
    <?php if ($error): ?><div class="alert alert-danger"><?=htmlspecialchars($error)?></div><?php endif;?>
    <form method="post" enctype="multipart/form-data">
      <div class="mb-3">
        <label class="form-label">Foto</label>
        <input type="file" name="foto" class="form-control" accept="image/*" required>
      </div>
      <div class="mb-3">
        <label class="form-label">Nama</label>
        <input name="nama" class="form-control" required>
      </div>
      <div class="mb-3">
        <label class="form-label">Harga</label>
        <input name="harga" type="number" class="form-control" required>
      </div>
      <div class="mb-3">
        <label class="form-label">Stok</label>
        <input name="stok" type="number" class="form-control" value="0" required>
      </div>
      <button class="btn btn-success">Simpan</button>
    </form>
  </div>
</div>
</body>
</html>
