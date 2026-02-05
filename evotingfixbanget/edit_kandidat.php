<?php
session_start();
include 'config/db.php';

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] != 'admin') {
    echo "<script>alert('Akses ditolak!'); window.location='login.php';</script>";
    exit;
}

$id = $_GET['id'] ?? 0;
if (!$id || !is_numeric($id)) {
    echo "<script>alert('ID tidak valid!'); window.location='admin/dashboard_admin.php';</script>";
    exit;
}

$kandidat = $conn->query("SELECT * FROM kandidat WHERE kandidat_id = $id")->fetch_assoc();
if (!$kandidat) {
    echo "<script>alert('Kandidat tidak ditemukan!'); window.location='admin/dashboard_admin.php';</script>";
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_kandidat'])) {
    $nama = $_POST['nama_kandidat'] ?? '';
    $visi = $_POST['visi'] ?? '';
    $misi = $_POST['misi'] ?? '';

    if (empty($nama) || empty($visi) || empty($misi)) {
        $error_msg = "Nama, visi, dan misi wajib diisi!";
    } else {
        $nama = $conn->real_escape_string($nama);
        $visi = $conn->real_escape_string($visi);
        $misi = $conn->real_escape_string($misi);

        $foto = $kandidat['foto'];
        if (isset($_FILES['foto']) && $_FILES['foto']['error'] == 0) {
            if ($foto && file_exists('../' . $foto)) unlink('../' . $foto);
            $ext = pathinfo($_FILES['foto']['name'], PATHINFO_EXTENSION);
            $foto = 'uploads/' . time() . '_' . rand(1000, 9999) . '.' . $ext;
            move_uploaded_file($_FILES['foto']['tmp_name'], '../' . $foto);
        }

        $sql = "UPDATE kandidat SET nama='$nama', visi='$visi', misi='$misi', foto='$foto' WHERE kandidat_id=$id";
        if ($conn->query($sql)) {
            echo "<script>alert('Kandidat berhasil diupdate!'); window.location='admin/dashboard_admin.php';</script>";
            exit;
        } else {
            $error_msg = "Gagal update: " . $conn->error;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Kandidat</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container py-5">
    <h2>Edit Kandidat</h2>

    <?php if (isset($error_msg)): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($error_msg) ?></div>
    <?php endif; ?>

    <form method="POST" enctype="multipart/form-data">
        <input type="hidden" name="update_kandidat" value="1">

        <div class="mb-3">
            <label>Nama Kandidat</label>
            <input type="text" name="nama_kandidat" class="form-control"
                   value="<?= htmlspecialchars($kandidat['nama'] ?? '') ?>" required>
        </div>

        <div class="mb-3">
            <label>Visi</label>
            <input type="text" name="visi" class="form-control"
                   value="<?= htmlspecialchars($kandidat['visi'] ?? '') ?>" required>
        </div>

        <div class="mb-3">
            <label>Misi</label>
            <input type="text" name="misi" class="form-control"
                   value="<?= htmlspecialchars($kandidat['misi'] ?? '') ?>" required>
        </div>

        <div class="mb-3">
            <label>Foto Saat Ini</label><br>
            <?php if (!empty($kandidat['foto'])): ?>
                <img src="asset/img/1.jpg<?= htmlspecialchars($kandidat['foto']) ?>" width="100"><br>
            <?php else: ?>
                Tidak ada foto
            <?php endif; ?>
        </div>

        <div class="mb-3">
            <label>Ganti Foto (opsional)</label>
            <input type="file" name="foto" class="form-control">
        </div>

        <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
        <a href="admin/dashboard_admin.php" class="btn btn-secondary">Kembali</a>
    </form>
</div>
</body>
</html>