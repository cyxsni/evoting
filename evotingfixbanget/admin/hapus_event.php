<?php
session_start();
include '../config/db.php';

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] != 'admin') {
    echo "<script>alert('Akses ditolak!'); window.location='../login.php';</script>";
    exit;
}

if (isset($_GET['id'])) {
    $event_id = intval($_GET['id']);

    $conn->query("DELETE FROM votes WHERE events_id = $event_id");
    $conn->query("DELETE FROM kandidat WHERE events_id = $event_id");

    $conn->query("DELETE FROM events WHERE events_id = $event_id");

    echo "<script>alert('Event berhasil dihapus!'); window.location='dashboard_admin.php';</script>";
} else {
    echo "<script>alert('ID event tidak ditemukan!'); window.location='dashboard_admin.php';</script>";
}
