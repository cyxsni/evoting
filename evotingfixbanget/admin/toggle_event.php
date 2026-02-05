<?php
session_start();
include '../config/db.php';

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] != 'admin') {
  header("Location: ../login.php");
  exit;
}

if (!isset($_GET['id'])) {
  header("Location: dashboard_admin.php");
  exit;
}

$id = (int)$_GET['id'];
$cek = $conn->query("SELECT status FROM events WHERE events_id=$id")->fetch_assoc();
if (!$cek) {
  header("Location: dashboard_admin.php");
  exit;
}

$new = ($cek['status'] == 'aktif') ? 'Nonaktif' : 'Aktif';
$conn->query("UPDATE events SET status='$new' WHERE events_id=$id");

header("Location: dashboard_admin.php");