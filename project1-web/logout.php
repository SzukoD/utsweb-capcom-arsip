<?php
require_once 'includes/init.php';

// Keluar hanya lewat form POST dengan token CSRF
if ($_SERVER['REQUEST_METHOD'] === 'POST' && csrf_valid()) {
    $_SESSION = [];
    session_regenerate_id(true);
    flash('info', 'Kamu sudah keluar. Sampai jumpa.');
}
header('Location: login.php');
exit;
?>
