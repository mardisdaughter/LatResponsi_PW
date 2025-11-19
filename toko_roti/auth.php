<?php
// auth.php - include ini di halaman yang butuh login
session_start();

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}
