<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "toko_roti";

$mysqli = new mysqli($host, $user, $pass, $db);

if ($mysqli->connect_errno) {
    die("Gagal koneksi: " . $mysqli->connect_error);
}

$mysqli->set_charset("utf8mb4");
?>
