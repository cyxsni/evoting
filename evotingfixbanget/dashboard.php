<?php
session_start();
include "config/db.php";

if (!isset($_SESSION['user']) || !is_array($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}

$user = $_SESSION['user'];

$events = $conn->prepare("SELECT * FROM events WHERE status='aktif' ORDER BY tanggal_mulai DESC");
$events->execute();
$result_events = $events->get_result();
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard E-Voting</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11.23.0/dist/sweetalert2.min.css">
    <style>
    body {
        background: linear-gradient(135deg, #74ebd5 0%, #ACB6E5 100%);
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }

    .card {
        border-radius: 20px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.15);
        margin-bottom: 30px;
    }

    .btn-custom {
        background-color: #007bff;
        color: white;
        border-radius: 25px;
        padding: 10px 30px;
    }

    .btn-custom:hover {
        background-color: #0056b3;
    }
    </style>
</head>

<body>
    <div class="container py-5">
        <div class="text-center mb-5">
            <h1 class="display-4 fw-bold">Selamat Datang, <?= htmlspecialchars($user['nama']) ?> 👋</h1>
            <p class="lead">Dashboard Pemilihan Umum Mahasiswa</p>
        </div>

        <?php if ($result_events->num_rows > 0): ?>
        <?php while ($event = $result_events->fetch_assoc()): ?>
        <?php
                $event_id = $event['events_id'];

                // Use a prepared statement to check if the user has already voted for this event.
                $cek_vote = $conn->prepare("SELECT * FROM votes WHERE users_id = ? AND events_id = ?");
                $cek_vote->bind_param("ii", $user['users_id'], $event_id);
                $cek_vote->execute();
                $result_cek_vote = $cek_vote->get_result();
                $sudah_vote = $result_cek_vote->num_rows > 0;
                ?>
        <div class="card p-4">
            <h3 class="mb-3"><?= htmlspecialchars($event['nama_event']) ?></h3>
            <p><?= htmlspecialchars($event['deskripsi']) ?></p>
            <p class="text-muted">Periode: <?= htmlspecialchars($event['tanggal_mulai']) ?> s/d
                <?= htmlspecialchars($event['tanggal_selesai']) ?></p>
            <?php if ($sudah_vote): ?>
            <div class="alert alert-success">Anda sudah memilih untuk event ini</div>
            <?php else: ?>
            <div class="alert alert-warning">Anda belum memilih di event ini</div>
            <a href="vote.php?event=<?= htmlspecialchars($event_id) ?>" class="btn btn-primary btn-custom">Klik untuk
                Memilih</a>
            <?php endif; ?>
        </div>
        <?php endwhile; ?>
        <?php else: ?>
        <div class="alert alert-info">Tidak ada event aktif saat ini.</div>
        <?php endif; ?>

        <div class="mt-4 text-end">
            <a href="logout.php" class="btn btn-danger">Logout</a>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.23.0/dist/sweetalert2.all.min.js"></script>

    <script>
    <?php if (isset($_SESSION['alert'])): ?>
    Swal.fire({
        title: '<?= $_SESSION['alert']['title'] ?>',
        text: '<?= $_SESSION['alert']['text'] ?>',
        icon: '<?= $_SESSION['alert']['icon'] ?>',
        showConfirmButton: false,
        timer: 3000
    });
    <?php unset($_SESSION['alert']);
            ?>
    <?php endif; ?>
    </script>
</body>

</html>