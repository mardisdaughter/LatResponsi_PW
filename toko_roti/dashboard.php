<?php
require_once 'auth.php';
require_once 'config.php';

$stmt = $pdo->query("SELECT * FROM kue ORDER BY created_at DESC");
$kues = $stmt->fetchAll();
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Dashboard - Toko Roti</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    .cake-img { height: 180px; object-fit: cover; width: 100%; }
    .card { transition: transform .15s; }
    .card:hover { transform: translateY(-6px); box-shadow: 0 8px 30px rgba(0,0,0,0.08); }
    .btn-edit { background:#ffc107; border-color:#ffc107; color:#000; } /* kuning */
    .btn-delete { background:#dc3545; border-color:#dc3545; } /* merah */
  </style>
</head>
<body class="bg-white">
<nav class="navbar navbar-light bg-light shadow-sm">
  <div class="container">
    <a class="navbar-brand" href="#">Katalog Kue</a>
    <div>
      <span class="me-3">Halo, <?=htmlspecialchars($_SESSION['username'])?></span>
      <a href="logout.php" class="btn btn-sm btn-outline-secondary">Logout</a>
    </div>
  </div>
</nav>

<div class="container my-4">
  <div class="mb-3">
    <a href="tambah.php" class="btn btn-primary">Tambah Kue</a>
  </div>

  <div class="row g-3">
    <?php foreach($kues as $k): ?>
      <div class="col-12 col-sm-6 col-md-3"> <!-- 4 kolom di md ke atas -->
        <div class="card h-100">
          <img src="uploads/<?=htmlspecialchars($k['foto'])?>" class="card-img-top cake-img" alt="<?=htmlspecialchars($k['nama'])?>"
               onerror="this.src='https://via.placeholder.com/400x300?text=No+Image'">
          <div class="card-body">
            <h6 class="card-title mb-2"><?=htmlspecialchars($k['nama'])?></h6>
            <p class="card-text mb-1">Harga: Rp <?=number_format($k['harga'],0,',','.')?></p>
            <p class="card-text mb-2">Stok: <?=intval($k['stok'])?></p>
            <div class="d-flex gap-2">
              <a href="edit.php?id=<?= $k['id'] ?>" class="btn btn-sm btn-edit">Edit</a>
              <a href="hapus.php?id=<?= $k['id'] ?>" class="btn btn-sm btn-delete" onclick="return confirm('Yakin hapus <?=htmlspecialchars($k['nama'])?>?')">Hapus</a>
            </div>
          </div>
        </div>
      </div>
    <?php endforeach; ?>
  </div>

</div>
</body>
</html>
