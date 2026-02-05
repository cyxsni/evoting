<?php
session_start();
include 'config/db.php';

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] != 'admin') {
    echo "<script>alert('Akses ditolak!'); window.location='login.php';</script>";
    exit;
}

$id = $_GET['id'] ?? 0;
if (!$id) {
    echo "<script>alert('ID tidak valid!'); window.location='admin/dashboard_admin.php';</script>";
    exit;
}

$event = $conn->query("SELECT status FROM events WHERE events_id = $id")->fetch_assoc();
$new_status = $event['status'] == 'aktif' ? 'tidak aktif' : 'aktif';

$conn->query("UPDATE events SET status = '$new_status' WHERE events_id = $id");
echo "<script>alert('Status event berhasil diubah!'); window.location='admin/dashboard_admin.php';</script>";
exit;
?>