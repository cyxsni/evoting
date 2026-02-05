<?php
session_start();
include "config/db.php";

if (!isset($_SESSION['user']) || !is_array($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}

$user = $_SESSION['user'];
$user_id = $user['users_id'];

if (!isset($_GET['event']) || !is_numeric($_GET['event'])) {
    $_SESSION['alert'] = ['title' => 'Event tidak valid!', 'text' => 'Event yang Anda pilih tidak valid.', 'icon' => 'error'];
    header("Location: dashboard.php");
    exit;
}
$event_id = (int)$_GET['event'];

$cek_vote = $conn->prepare("SELECT * FROM votes WHERE users_id = ? AND events_id = ?");
$cek_vote->bind_param("ii", $user_id, $event_id);
$cek_vote->execute();
$result_cek_vote = $cek_vote->get_result();

if ($result_cek_vote->num_rows > 0) {
    $_SESSION['alert'] = ['title' => 'Sudah Memilih!', 'text' => 'Anda sudah memilih di event ini!', 'icon' => 'warning'];
    header("Location: dashboard.php");
    exit;
}

$event = $conn->prepare("SELECT * FROM events WHERE events_id = ? AND status = 'aktif'");
$event->bind_param("i", $event_id);
$event->execute();
$result_event = $event->get_result();
$event_data = $result_event->fetch_assoc();

if (!$event_data) {
    $_SESSION['alert'] = ['title' => 'Event Tidak Ditemukan!', 'text' => 'Event tidak ditemukan atau tidak aktif.', 'icon' => 'error'];
    header("Location: dashboard.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $kandidat_id = (int)$_POST['kandidat'];

    $stmt = $conn->prepare("INSERT INTO votes (users_id, kandidat_id, events_id) VALUES (?, ?, ?)");
    $stmt->bind_param("iii", $user_id, $kandidat_id, $event_id);

    if ($stmt->execute()) {
        $_SESSION['alert'] = ['title' => 'Vote Berhasil!', 'text' => 'Terima kasih, suara Anda sudah tercatat.', 'icon' => 'success'];
    } else {
        $_SESSION['alert'] = ['title' => 'Gagal!', 'text' => 'Terjadi kesalahan saat menyimpan suara Anda.', 'icon' => 'error'];
    }
    header("Location: dashboard.php");
    exit;
}

$kandidat = $conn->prepare("SELECT * FROM kandidat WHERE events_id = ?");
$kandidat->bind_param("i", $event_id);
$kandidat->execute();
$result_kandidat = $kandidat->get_result();
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pilih Kandidat</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11.23.0/dist/sweetalert2.min.css">
</head>

<body style="background: #f5f7fa;">
    <div class="container py-5">
        <h2 class="mb-4 text-center">Pilih Kandidat untuk Event: <?= htmlspecialchars($event_data['nama_event']) ?></h2>
        <form method="POST">
            <div class="row">
                <?php while ($k = $result_kandidat->fetch_assoc()): ?>
                <div class="col-md-6 mb-4">
                    <div class="card h-100">
                        <img src="assets/img/<?= htmlspecialchars($k['foto']) ?>" class="card-img-top"
                            style="height: 300px; object-fit: cover;">
                        <div class="card-body">
                            <h5 class="card-title"><?= htmlspecialchars($k['nama']) ?></h5>
                            <p><strong>Visi:</strong> <?= htmlspecialchars($k['visi']) ?></p>
                            <p><strong>Misi:</strong> <?= nl2br(htmlspecialchars($k['misi'])) ?></p>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="kandidat"
                                    value="<?= htmlspecialchars($k['kandidat_id']) ?>" required>
                                <label class="form-check-label">Pilih Kandidat Ini</label>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endwhile; ?>
            </div>
            <div class="text-center mt-4">
                <button type="submit" class="btn btn-success px-5">Kirim Suara</button>
                <a href="dashboard.php" class="btn btn-secondary">Kembali</a>
            </div>
        </form>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.23.0/dist/sweetalert2.all.min.js"></script>
</body>

</html>