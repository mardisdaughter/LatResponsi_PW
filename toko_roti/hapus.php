<?php
require_once 'auth.php';
require_once 'config.php';

$id = intval($_GET['id'] ?? 0);
if ($id <= 0) { header('Location: dashboard.php'); exit; }

// ambil nama file dulu
$stmt = $pdo->prepare("SELECT foto FROM kue WHERE id = ?");
$stmt->execute([$id]);
$data = $stmt->fetch();

if ($data) {
    // hapus record
    $del = $pdo->prepare("DELETE FROM kue WHERE id = ?");
    if ($del->execute([$id])) {
        $path = __DIR__ . '/uploads/' . $data['foto'];
        if (file_exists($path)) unlink($path);
    }
}

header('Location: dashboard.php');
exit;
