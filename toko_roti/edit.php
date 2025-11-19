<?php
require_once 'auth.php';
require_once 'config.php';

$id = intval($_GET['id'] ?? 0);
if ($id <= 0) { header('Location: dashboard.php'); exit; }

$stmt = $pdo->prepare("SELECT * FROM kue WHERE id = ?");
$stmt->execute([$id]);
$kue = $stmt->fetch();
if (!$kue) { header('Location: dashboard.php'); exit; }

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = trim($_POST['nama'] ?? '');
    $harga = intval($_POST['harga'] ?? 0);
    $stok = intval($_POST['stok'] ?? 0);
    $fotoName = $kue['foto'];

    if ($nama === '' || $harga <= 0) {
        $error = 'Nama dan harga wajib diisi.';
    } else {
        if (isset($_FILES['foto']) && $_FILES['foto']['error'] === UPLOAD_ERR_OK) {
            // upload baru
            $tmp = $_FILES['foto']['tmp_name'];
            $ext = pathinfo($_FILES['foto']['name'], PATHINFO_EXTENSION);
            $newName = time().'_'.bin2hex(random_bytes(4)).'.'.$ext;
            $dest = __DIR__ . '/uploads/' . $newName;
            if (move_uploaded_file($tmp, $dest)) {
                // hapus file lama
                $oldpath = __DIR__ . '/uploads/' . $kue['foto'];
                if (file_exists($oldpath)) unlink($oldpath);
                $fotoName = $newName;
            } else {
                $error = 'Gagal upload foto baru.';
            }
        }

        if ($error === '') {
            $upd = $pdo->prepare("UPDATE kue SET nama = ?, harga = ?, stok = ?, foto = ? WHERE id = ?");
            if ($upd->execute([$nama, $harga, $stok, $fotoName, $id])) {
                header('Location: dashboard.php');
                exit;
            } else {
                $error = 'Gagal update data.';
            }
        }
    }
}
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Edit Kue</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-4">
  <a href="dashboard.php" class="btn btn-link">&larr; Kembali</a>
  <div class="card p-4 shadow">
    <h5>Edit Kue</h5>
    <?php if ($error): ?><div class="alert alert-danger"><?=htmlspecialchars($error)?></div><?php endif;?>
    <form method="post" enctype="multipart/form-data">
      <div class="mb-3">
        <label class="form-label">Foto saat ini</label><br>
        <img src="uploads/<?=htmlspecialchars($kue['foto'])?>" width="200" alt="">
      </div>
      <div class="mb-3">
        <label class="form-label">Ganti Foto (opsional)</label>
        <input type="file" name="foto" class="form-control" accept="image/*">
      </div>
      <div class="mb-3">
        <label class="form-label">Nama</label>
        <input name="nama" value="<?=htmlspecialchars($kue['nama'])?>" class="form-control" required>
      </div>
      <div class="mb-3">
        <label class="form-label">Harga</label>
        <input name="harga" type="number" value="<?=htmlspecialchars($kue['harga'])?>" class="form-control" required>
      </div>
      <div class="mb-3">
        <label class="form-label">Stok</label>
        <input name="stok" type="number" value="<?=htmlspecialchars($kue['stok'])?>" class="form-control" required>
      </div>
      <button class="btn btn-primary">Update</button>
    </form>
  </div>
</div>
</body>
</html>
