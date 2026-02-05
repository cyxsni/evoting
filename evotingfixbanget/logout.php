<?php
session_start();
$_SESSION['alert_auth'] = ['title' => 'Berhasil!', 'text' => 'Anda telah berhasil keluar dari akun.', 'icon' => 'success'];
header("Location: login.php");
exit();