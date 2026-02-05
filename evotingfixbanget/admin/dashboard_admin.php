<?php
session_start();
include '../config/db.php';

// Check if user is logged in and is an admin
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    // Using SweetAlert2 for alert and then redirect
    $_SESSION['alert'] = ['title' => 'Akses Ditolak!', 'text' => 'Anda tidak memiliki hak akses sebagai admin.', 'icon' => 'error'];
    header("Location: ../login.php");
    exit;
}

// Helper functions for security and convenience
function esc($s)
{
    return htmlspecialchars($s ?? '', ENT_QUOTES, 'UTF-8');
}
function ensure_upload_dir($path)
{
    if (!is_dir($path)) {
        @mkdir($path, 0777, true);
    }
}
$IMG_DIR_REL = "../assets/img/";
ensure_upload_dir(__DIR__ . "/../assets/img");

// === START: CRUD OPERATIONS ===

// Add User
if (isset($_POST['tambah_user'])) {
    $nama = $_POST['nama'];
    $nim = $_POST['nim'];
    $password = $_POST['password'];

    $stmt = $conn->prepare("INSERT INTO users (nama, nim, password, role) VALUES (?, ?, ?, 'user')");
    $stmt->bind_param("sss", $nama, $nim, $password);
    if ($stmt->execute()) {
        $_SESSION['alert'] = ['title' => 'Berhasil!', 'text' => 'User berhasil ditambahkan.', 'icon' => 'success'];
    } else {
        $_SESSION['alert'] = ['title' => 'Gagal!', 'text' => 'Terjadi kesalahan saat menambahkan user.', 'icon' => 'error'];
    }
    header("Location: dashboard_admin.php");
    exit;
}

// Edit User
if (isset($_POST['edit_user'])) {
    $id = (int)$_POST['users_id'];
    $nama = $_POST['nama'];
    $nim = $_POST['nim'];
    $password = $_POST['password'];

    $stmt = $conn->prepare("UPDATE users SET nama=?, nim=?, password=? WHERE users_id=?");
    $stmt->bind_param("sssi", $nama, $nim, $password, $id);
    if ($stmt->execute()) {
        $_SESSION['alert'] = ['title' => 'Berhasil!', 'text' => 'User berhasil diperbarui.', 'icon' => 'success'];
    } else {
        $_SESSION['alert'] = ['title' => 'Gagal!', 'text' => 'Terjadi kesalahan saat memperbarui user.', 'icon' => 'error'];
    }
    header("Location: dashboard_admin.php");
    exit;
}

// Delete User
if (isset($_GET['hapus_user'])) {
    $id = (int)$_GET['hapus_user'];

    // Delete related votes first to avoid foreign key issues
    $stmt_votes = $conn->prepare("DELETE FROM votes WHERE users_id = ?");
    $stmt_votes->bind_param("i", $id);
    $stmt_votes->execute();

    // Then delete the user
    $stmt_user = $conn->prepare("DELETE FROM users WHERE users_id = ?");
    $stmt_user->bind_param("i", $id);

    if ($stmt_user->execute()) {
        $_SESSION['alert'] = ['title' => 'Berhasil!', 'text' => 'User berhasil dihapus.', 'icon' => 'success'];
    } else {
        $_SESSION['alert'] = ['title' => 'Gagal!', 'text' => 'Terjadi kesalahan saat menghapus user.', 'icon' => 'error'];
    }
    header("Location: dashboard_admin.php");
    exit;
}

// Add Event
if (isset($_POST['tambah_event'])) {
    $nama_event = $_POST['nama_event'];
    $deskripsi = $_POST['deskripsi'];
    $tgl_mulai = $_POST['tgl_mulai'];
    $tgl_selesai = $_POST['tgl_selesai'];

    $stmt = $conn->prepare("INSERT INTO events (nama_event, deskripsi, tanggal_mulai, tanggal_selesai, status) VALUES (?, ?, ?, ?, 'aktif')");
    $stmt->bind_param("ssss", $nama_event, $deskripsi, $tgl_mulai, $tgl_selesai);
    if ($stmt->execute()) {
        $_SESSION['alert'] = ['title' => 'Berhasil!', 'text' => 'Event berhasil ditambahkan.', 'icon' => 'success'];
    } else {
        $_SESSION['alert'] = ['title' => 'Gagal!', 'text' => 'Terjadi kesalahan saat menambahkan event.', 'icon' => 'error'];
    }
    header("Location: dashboard_admin.php");
    exit;
}

// Toggle Event Status
if (isset($_GET['toggle_event'])) {
    $id = (int)$_GET['toggle_event'];

    $stmt_select = $conn->prepare("SELECT status FROM events WHERE events_id=?");
    $stmt_select->bind_param("i", $id);
    $stmt_select->execute();
    $result = $stmt_select->get_result();
    $ev = $result->fetch_assoc();

    if ($ev) {
        $new = ($ev['status'] === 'aktif') ? 'nonaktif' : 'aktif';
        $stmt_update = $conn->prepare("UPDATE events SET status=? WHERE events_id=?");
        $stmt_update->bind_param("si", $new, $id);
        if ($stmt_update->execute()) {
            $_SESSION['alert'] = ['title' => 'Berhasil!', 'text' => "Status event berhasil diubah menjadi '$new'.", 'icon' => 'success'];
        } else {
            $_SESSION['alert'] = ['title' => 'Gagal!', 'text' => 'Terjadi kesalahan saat mengubah status event.', 'icon' => 'error'];
        }
    }
    header("Location: dashboard_admin.php");
    exit;
}

// Delete Event
if (isset($_GET['hapus_event'])) {
    $id = (int)$_GET['hapus_event'];

    $conn->begin_transaction();
    try {
        $conn->query("DELETE v FROM votes v JOIN kandidat k ON v.kandidat_id=k.kandidat_id WHERE k.events_id=$id");
        $conn->query("DELETE FROM kandidat WHERE events_id=$id");
        $conn->query("DELETE FROM events WHERE events_id=$id");
        $conn->commit();
        $_SESSION['alert'] = ['title' => 'Berhasil!', 'text' => 'Event dan data terkait berhasil dihapus.', 'icon' => 'success'];
    } catch (mysqli_sql_exception $exception) {
        $conn->rollback();
        $_SESSION['alert'] = ['title' => 'Gagal!', 'text' => 'Terjadi kesalahan saat menghapus event.', 'icon' => 'error'];
    }
    header("Location: dashboard_admin.php");
    exit;
}

// Add Kandidat
if (isset($_POST['tambah_kandidat'])) {
    $nama = $_POST['nama'];
    $visi = $_POST['visi'];
    $misi = $_POST['misi'];
    $event_id = (int)$_POST['event_id'];

    $foto_name = "default.png";
    if (!empty($_FILES['foto']['name'])) {
        $ext = pathinfo($_FILES['foto']['name'], PATHINFO_EXTENSION);
        $safe = preg_replace('/[^a-zA-Z0-9_\-\.]/', '_', pathinfo($_FILES['foto']['name'], PATHINFO_FILENAME));
        $foto_name = "kandidat_{$event_id}_" . time() . "_" . $safe . "." . strtolower($ext);
        $target = __DIR__ . "/../assets/img/" . $foto_name;
        if (!move_uploaded_file($_FILES['foto']['tmp_name'], $target)) {
            $foto_name = "default.png";
        }
    }

    $stmt = $conn->prepare("INSERT INTO kandidat (nama, visi, misi, foto, events_id) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("ssssi", $nama, $visi, $misi, $foto_name, $event_id);
    if ($stmt->execute()) {
        $_SESSION['alert'] = ['title' => 'Berhasil!', 'text' => 'Kandidat berhasil ditambahkan.', 'icon' => 'success'];
    } else {
        $_SESSION['alert'] = ['title' => 'Gagal!', 'text' => 'Terjadi kesalahan saat menambahkan kandidat.', 'icon' => 'error'];
    }
    header("Location: dashboard_admin.php");
    exit;
}

// Edit Kandidat
if (isset($_POST['edit_kandidat'])) {
    $kid      = (int)$_POST['kandidat_id'];
    $nama     = $_POST['nama'];
    $visi     = $_POST['visi'];
    $misi     = $_POST['misi'];
    $event_id = (int)$_POST['event_id'];

    $foto_sql  = "";
    $foto_name = null;

    if (!empty($_FILES['foto']['name'])) {
        // Ambil nama foto lama dari database
        $lama_stmt = $conn->prepare("SELECT foto FROM kandidat WHERE kandidat_id = ?");
        $lama_stmt->bind_param("i", $kid);
        $lama_stmt->execute();
        $lama_result = $lama_stmt->get_result();
        $lama_foto = $lama_result->fetch_assoc();
        $lama_stmt->close();

        $ext       = pathinfo($_FILES['foto']['name'], PATHINFO_EXTENSION);
        $safe_name = preg_replace('/[^a-zA-Z0-9_\-.]/', '_', pathinfo($_FILES['foto']['name'], PATHINFO_FILENAME));
        $foto_name = "kandidat_{$event_id}_" . time() . "_" . $safe_name . "." . strtolower($ext);
        $target    = __DIR__ . "/../assets/img/" . $foto_name;

        if (move_uploaded_file($_FILES['foto']['tmp_name'], $target)) {
            $foto_sql = ", foto = ?";
            // Hapus foto lama jika ada dan bukan foto default
            if ($lama_foto && !empty($lama_foto['foto']) && $lama_foto['foto'] !== 'default.png') {
                @unlink(__DIR__ . "/../assets/img/" . $lama_foto['foto']);
            }
        } else {
            $_SESSION['alert'] = ['title' => 'Gagal!', 'text' => 'Gagal mengunggah foto.', 'icon' => 'error'];
            header("Location: dashboard_admin.php");
            exit;
        }
    }

    // Buat query SQL dinamis
    if ($foto_sql) {
        $sql = "UPDATE kandidat SET nama = ?, visi = ?, misi = ?, events_id = ?, foto = ? WHERE kandidat_id = ?";
    } else {
        $sql = "UPDATE kandidat SET nama = ?, visi = ?, misi = ?, events_id = ? WHERE kandidat_id = ?";
    }

    $stmt = $conn->prepare($sql);

    // Bind parameter sesuai dengan query yang digunakan
    if ($foto_sql) {
        $stmt->bind_param("sssssi", $nama, $visi, $misi, $event_id, $foto_name, $kid);
    } else {
        $stmt->bind_param("sssii", $nama, $visi, $misi, $event_id, $kid);
    }

    if ($stmt->execute()) {
        $_SESSION['alert'] = ['title' => 'Berhasil!', 'text' => 'Kandidat berhasil diperbarui.', 'icon' => 'success'];
    } else {
        $_SESSION['alert'] = ['title' => 'Gagal!', 'text' => 'Terjadi kesalahan saat memperbarui kandidat: ' . $stmt->error, 'icon' => 'error'];
    }

    $stmt->close();
    header("Location: dashboard_admin.php");
    exit;
}
// Delete Kandidat
if (isset($_GET['hapus_kandidat'])) {
    $kid = (int)$_GET['hapus_kandidat'];

    $old_stmt = $conn->prepare("SELECT foto FROM kandidat WHERE kandidat_id=?");
    $old_stmt->bind_param("i", $kid);
    $old_stmt->execute();
    $old = $old_stmt->get_result()->fetch_assoc();

    $stmt_votes = $conn->prepare("DELETE FROM votes WHERE kandidat_id=?");
    $stmt_votes->bind_param("i", $kid);
    $stmt_votes->execute();

    $stmt_kandidat = $conn->prepare("DELETE FROM kandidat WHERE kandidat_id=?");
    $stmt_kandidat->bind_param("i", $kid);

    if ($stmt_kandidat->execute()) {
        if ($old && !empty($old['foto']) && $old['foto'] !== 'default.png') {
            @unlink(__DIR__ . "/../assets/img/" . $old['foto']);
        }
        $_SESSION['alert'] = ['title' => 'Berhasil!', 'text' => 'Kandidat berhasil dihapus.', 'icon' => 'success'];
    } else {
        $_SESSION['alert'] = ['title' => 'Gagal!', 'text' => 'Terjadi kesalahan saat menghapus kandidat.', 'icon' => 'error'];
    }
    header("Location: dashboard_admin.php");
    exit;
}

// === END: CRUD OPERATIONS ===

// === START: DATA FETCHING FOR DISPLAY ===
$mahasiswa = $conn->query("SELECT users_id, nama, nim, password FROM users WHERE role='user' ORDER BY users_id DESC");
$events = $conn->query("SELECT * FROM events ORDER BY events_id DESC");

$hasil = $conn->query("
SELECT e.events_id, e.nama_event, k.nama AS kandidat, COUNT(v.id) AS total
FROM events e
LEFT JOIN kandidat k ON k.events_id = e.events_id
LEFT JOIN votes v ON v.kandidat_id = k.kandidat_id
GROUP BY e.events_id, e.nama_event, k.kandidat_id
ORDER BY e.events_id DESC, total DESC
");

// $yang_vote = $conn->query("
// SELECT u.nama, u.nim, v.voted_at, e.nama_event
// FROM users u
// JOIN votes v ON u.users_id = v.users_id
// JOIN events e ON v.events_id = e.events_id
// ORDER BY v.voted_at DESC
// ");

$kandidat_list = $conn->query("
SELECT k.kandidat_id, k.nama, k.foto, k.visi, k.misi, k.events_id, e.nama_event
FROM kandidat k
JOIN events e ON e.events_id = k.events_id
ORDER BY e.events_id DESC, k.kandidat_id DESC
");

$events_dd = $conn->query("SELECT * FROM events ORDER BY nama_event ASC");
// === END: DATA FETCHING ===

?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Dashboard Admin</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11.23.0/dist/sweetalert2.min.css">
    <style>
        .scroll-box {
            max-height: 300px;
            overflow-y: auto;
            border: 1px solid #ddd;
            border-radius: 10px;
        }

        .table-sm td,
        .table-sm th {
            padding: .4rem .5rem;
        }

        .avatar {
            width: 60px;
            height: 60px;
            object-fit: cover;
            border-radius: 10px;
        }

        .card-rounded {
            border-radius: 16px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, .08);
        }

        .sticky-actions {
            position: sticky;
            top: 0;
            background: #fff;
            z-index: 2;
        }
    </style>
</head>

<body class="bg-light">
    <nav class="navbar navbar-expand-lg bg-white border-bottom sticky-top">
        <div class="container-fluid">
            <a class="navbar-brand fw-bold" href="#">Admin E-Voting</a>
            <div class="d-flex">
                <a href="../logout.php" class="btn btn-outline-danger">Logout</a>
            </div>
        </div>
    </nav>

    <div class="container py-4">

        <div class="card card-rounded mb-4">
            <div class="card-body">
                <h4 class="mb-3">Tambah Mahasiswa</h4>
                <form method="POST" class="row g-2">
                    <input type="hidden" name="tambah_user" value="1">
                    <div class="col-md-3">
                        <input type="text" name="nama" class="form-control" placeholder="Nama" required>
                    </div>
                    <div class="col-md-3">
                        <input type="text" name="nim" class="form-control" placeholder="NIM" required>
                    </div>
                    <div class="col-md-3">
                        <input type="text" name="password" class="form-control" placeholder="Password" required>
                    </div>
                    <div class="col-md-3">
                        <button class="btn btn-primary w-100">Tambah</button>
                    </div>
                </form>
            </div>
        </div>

        <div class="card card-rounded mb-4">
            <div class="card-body">
                <div class="d-flex align-items-center justify-content-between mb-3">
                    <h4 class="">Daftar Mahasiswa</h4>
                    <input id="searchUser" onkeyup="filterUser()" class="form-control w-auto" placeholder="Cari...">
                </div>
                <div class="scroll-box">
                    <table class="table table-bordered table-sm mb-0" id="userTable">
                        <thead class="table-light sticky-actions">
                            <tr>
                                <th>Nama</th>
                                <th>NIM</th>
                                <th>Password</th>
                                <th style="width:120px">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($m = $mahasiswa->fetch_assoc()): ?>
                                <tr>
                                    <td><?= esc($m['nama']) ?></td>
                                    <td><?= esc($m['nim']) ?></td>
                                    <td><span class="text-muted">hashed</span></td>
                                    <td>
                                        <button class="btn btn-warning btn-sm" data-bs-toggle="modal"
                                            data-bs-target="#editUserModal<?= $m['users_id'] ?>">Edit</button>
                                        <a href="?hapus_user=<?= (int)$m['users_id'] ?>"
                                            class="btn btn-danger btn-sm delete-btn">Hapus</a>
                                    </td>
                                </tr>
                                <div class="modal fade" id="editUserModal<?= $m['users_id'] ?>" tabindex="-1">
                                    <div class="modal-dialog">
                                        <div class="modal-content">
                                            <form method="POST">
                                                <div class="modal-header">
                                                    <h5 class="modal-title">Edit Mahasiswa</h5>
                                                    <button type="button" class="btn-close"
                                                        data-bs-dismiss="modal"></button>
                                                </div>
                                                <div class="modal-body">
                                                    <input type="hidden" name="edit_user" value="1">
                                                    <input type="hidden" name="users_id" value="<?= (int)$m['users_id'] ?>">
                                                    <div class="mb-2">
                                                        <label class="form-label">Nama</label>
                                                        <input name="nama" class="form-control"
                                                            value="<?= esc($m['nama']) ?>" required>
                                                    </div>
                                                    <div class="mb-2">
                                                        <label class="form-label">NIM</label>
                                                        <input name="nim" class="form-control" value="<?= esc($m['nim']) ?>"
                                                            required>
                                                    </div>
                                                    <div class="mb-2">
                                                        <label class="form-label">Password Baru</label>
                                                        <input name="password" class="form-control"
                                                            placeholder="Isi untuk mengubah password" required>
                                                    </div>
                                                </div>
                                                <div class="modal-footer">
                                                    <button class="btn btn-primary">Simpan</button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="card card-rounded mb-4">
            <div class="card-body">
                <h4 class="mb-3">Tambah Event Baru</h4>
                <form method="POST" class="row g-2">
                    <input type="hidden" name="tambah_event" value="1">
                    <div class="col-md-4"><input type="text" name="nama_event" class="form-control"
                            placeholder="Nama Event" required></div>
                    <div class="col-md-4"><input type="date" name="tgl_mulai" class="form-control" required></div>
                    <div class="col-md-4"><input type="date" name="tgl_selesai" class="form-control" required></div>
                    <div class="col-md-12">
                        <textarea name="deskripsi" class="form-control" placeholder="Deskripsi" required></textarea>
                    </div>
                    <div class="col-12"><button class="btn btn-success">Tambah Event (status: aktif)</button></div>
                </form>
            </div>
        </div>

        <div class="card card-rounded mb-4">
            <div class="card-body">
                <h4 class="mb-3">Daftar Event</h4>
                <table class="table table-bordered table-sm">
                    <thead class="table-light">
                        <tr>
                            <th>Nama Event</th>
                            <th>Deskripsi</th>
                            <th>Periode</th>
                            <th>Status</th>
                            <th style="width:200px">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($e = $events->fetch_assoc()): ?>
                            <tr>
                                <td><?= esc($e['nama_event']) ?></td>
                                <td><?= esc($e['deskripsi']) ?></td>
                                <td><?= esc($e['tanggal_mulai']) ?> s/d <?= esc($e['tanggal_selesai']) ?></td>
                                <td>
                                    <?php if ($e['status'] === 'aktif') { ?>
                                        <span class="badge bg-success">
                                            Aktif
                                        </span>
                                    <?php } else { ?>
                                        <span class="badge bg-danger">
                                            Nonaktif
                                        </span>
                                    <?php } ?>
                                </td>
                                <td>
                                    <a href="?toggle_event=<?= (int)$e['events_id'] ?>" class="btn btn-warning btn-sm">
                                        <?= $e['status'] == 'aktif' ? 'Nonaktifkan' : 'Aktifkan' ?>
                                    </a>
                                    <a href="?hapus_event=<?= (int)$e['events_id'] ?>"
                                        class="btn btn-danger btn-sm delete-btn-event">Hapus</a>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <div class="card card-rounded mb-4">
            <div class="card-body">
                <h4 class="mb-3">Tambah Kandidat</h4>
                <form method="POST" enctype="multipart/form-data" class="row g-2">
                    <input type="hidden" name="tambah_kandidat" value="1">
                    <div class="col-md-4">
                        <select name="event_id" class="form-select select2-event-dd" required>
                            <option value="">Pilih Event</option>
                            <?php while ($ev = $events_dd->fetch_assoc()): ?>
                                <option value="<?= (int)$ev['events_id'] ?>"><?= esc($ev['nama_event']) ?></option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    <div class="col-md-4"><input type="text" name="nama" class="form-control"
                            placeholder="Nama Kandidat" required></div>
                    <div class="col-md-4"><input type="file" name="foto" class="form-control" accept="image/*"></div>
                    <div class="col-md-12"><textarea name="visi" class="form-control" placeholder="Visi" rows="3"
                            required></textarea></div>
                    <div class="col-md-12"><textarea name="misi" class="form-control" placeholder="Misi" rows="3"
                            required></textarea></div>
                    <div class="col-12"><button class="btn btn-primary">Tambah Kandidat</button></div>
                </form>
            </div>
        </div>

        <div class="card card-rounded mb-4">
            <div class="card-body">
                <h4 class="mb-3">Daftar Kandidat</h4>
                <div class="table-responsive">
                    <table class="table table-bordered table-sm align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>Foto</th>
                                <th>Nama</th>
                                <th>Event</th>
                                <th>Visi</th>
                                <th>Misi</th>
                                <th style="width:160px">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $events_dd_2 = $conn->query("SELECT * FROM events ORDER BY nama_event ASC");
                            while ($kd = $kandidat_list->fetch_assoc()): ?>
                                <tr>
                                    <td><img src="<?= $IMG_DIR_REL . esc($kd['foto']) ?>" class="avatar"
                                            onerror="this.src='<?= $IMG_DIR_REL ?>default.png'"></td>
                                    <td><?= esc($kd['nama']) ?></td>
                                    <td><?= esc($kd['nama_event']) ?></td>
                                    <td><?= esc($kd['visi']) ?></td>
                                    <td><?= nl2br(esc($kd['misi'])) ?></td>
                                    <td>
                                        <button class="btn btn-warning btn-sm" data-bs-toggle="modal"
                                            data-bs-target="#editKandidat<?= (int)$kd['kandidat_id'] ?>">Edit</button>
                                        <a href="?hapus_kandidat=<?= (int)$kd['kandidat_id'] ?>"
                                            class="btn btn-danger btn-sm delete-btn-kandidat">Hapus</a>
                                    </td>
                                </tr>

                                <div class="modal fade" id="editKandidat<?= (int)$kd['kandidat_id'] ?>" tabindex="-1">
                                    <div class="modal-dialog modal-lg">
                                        <div class="modal-content">
                                            <form method="POST" enctype="multipart/form-data">
                                                <div class="modal-header">
                                                    <h5 class="modal-title">Edit Kandidat</h5>
                                                    <button type="button" class="btn-close"
                                                        data-bs-dismiss="modal"></button>
                                                </div>
                                                <div class="modal-body">
                                                    <input type="hidden" name="edit_kandidat" value="1">
                                                    <input type="hidden" name="kandidat_id"
                                                        value="<?= (int)$kd['kandidat_id'] ?>">
                                                    <div class="row g-2">
                                                        <div class="col-md-6">
                                                            <label class="form-label">Nama</label>
                                                            <input name="nama" class="form-control"
                                                                value="<?= esc($kd['nama']) ?>" required>
                                                        </div>
                                                        <div class="col-md-6">
                                                            <label class="form-label">Event</label>
                                                            <select name="event_id"
                                                                class="form-select select2-edit-kandidat" required>
                                                                <?php
                                                                $events_dd_edit = $conn->query("SELECT * FROM events ORDER BY nama_event ASC");
                                                                while ($e2 = $events_dd_edit->fetch_assoc()):
                                                                ?>
                                                                    <option value="<?= (int)$e2['events_id'] ?>"
                                                                        <?= ($e2['events_id'] == $kd['events_id'] ? 'selected' : '') ?>>
                                                                        <?= esc($e2['nama_event']) ?>
                                                                    </option>
                                                                <?php endwhile; ?>
                                                            </select>
                                                        </div>
                                                        <div class="col-md-12">
                                                            <label class="form-label">Visi</label>
                                                            <input name="visi" class="form-control"
                                                                value="<?= esc($kd['visi']) ?>" required>
                                                        </div>
                                                        <div class="col-md-12">
                                                            <label class="form-label">Misi</label>
                                                            <textarea name="misi" class="form-control" rows="4"
                                                                required><?= esc($kd['misi']) ?></textarea>
                                                        </div>
                                                        <div class="col-md-6">
                                                            <label class="form-label">Foto (opsional)</label>
                                                            <input type="file" name="foto" class="form-control"
                                                                accept="image/*">
                                                        </div>
                                                        <div class="col-md-6">
                                                            <label class="form-label d-block">Preview</label>
                                                            <img src="<?= $IMG_DIR_REL . esc($kd['foto']) ?>" class="avatar"
                                                                onerror="this.src='<?= $IMG_DIR_REL ?>default.png'">
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="modal-footer">
                                                    <button class="btn btn-primary">Simpan Perubahan</button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="card card-rounded mb-4">
            <div class="card-body">
                <h4 class="mb-3">Hasil Voting</h4>
                <table class="table table-striped table-sm">
                    <thead class="table-light">
                        <tr>
                            <th>Event</th>
                            <th>Kandidat</th>
                            <th>Jumlah Suara</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $lastEvent = null;
                        while ($h = $hasil->fetch_assoc()):
                            $eventName = $h['nama_event'];
                            $kandName = $h['kandidat'] ?? '(Belum ada kandidat)';
                            $total = $h['total'] ?? 0;
                        ?>
                            <tr>
                                <td><?= esc($eventName) ?></td>
                                <td><?= esc($kandName) ?></td>
                                <td><?= (int)$total ?></td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <div class="card card-rounded mb-4">
            <div class="card-body">
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <h4 class="">Yang Sudah Voting</h4>
                    <select class="js-example-basic-single form-select mb-3" id="events_id" name="state"
                        style="width: 300px;">
                        <option value="all" selected>Semua Event</option>
                        <?php
                        $events_dd_3 = $conn->query("SELECT * FROM events ORDER BY nama_event ASC");
                        while ($ev = $events_dd_3->fetch_assoc()):
                        ?>
                            <option value="<?= (int)$ev['events_id'] ?>"><?= esc($ev['nama_event']) ?></option>
                        <?php endwhile; ?>
                    </select>
                </div>
                <div class="table-responsive">
                    <table class="table table-bordered table-sm">
                        <thead class="table-light">
                            <tr>
                                <th>Nama</th>
                                <th>NIM</th>
                                <th>Event</th>
                                <th>Waktu</th>
                            </tr>
                        </thead>
                        <tbody id="votersTableBody">
                            <?php
                            $yang_vote = $conn->query("
                        SELECT u.nama, u.nim, v.voted_at, e.nama_event
                        FROM users u
                        JOIN votes v ON u.users_id = v.users_id
                        JOIN events e ON v.events_id = e.events_id
                        ORDER BY v.voted_at DESC
                    ");
                            while ($v = $yang_vote->fetch_assoc()): ?>
                                <tr data-event-name="<?= esc($v['nama_event']) ?>">
                                    <td><?= esc($v['nama']) ?></td>
                                    <td><?= esc($v['nim']) ?></td>
                                    <td><?= esc($v['nama_event']) ?></td>
                                    <td><?= esc($v['voted_at']) ?></td>
                                </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.23.0/dist/sweetalert2.all.min.js"></script>

    <script>
        <?php if (isset($_SESSION['alert'])): ?>
            Swal.fire({
                title: "<?= $_SESSION['alert']['title'] ?>",
                text: "<?= $_SESSION['alert']['text'] ?>",
                icon: "<?= $_SESSION['alert']['icon'] ?>",
                showConfirmButton: false,
                timer: 3000
            });
            <?php unset($_SESSION['alert']); ?>
        <?php endif; ?>

        document.querySelectorAll('.delete-btn').forEach(btn => {
            btn.addEventListener('click', function(e) {
                e.preventDefault();
                const href = this.getAttribute('href');
                Swal.fire({
                    title: 'Apakah Anda yakin?',
                    text: "User ini akan dihapus dan semua vote terkait juga akan terhapus!",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#d33',
                    cancelButtonColor: '#3085d6',
                    confirmButtonText: 'Ya, hapus!',
                    cancelButtonText: 'Batal'
                }).then((result) => {
                    if (result.isConfirmed) {
                        window.location.href = href;
                    }
                });
            });
        });

        document.querySelectorAll('.delete-btn-event').forEach(btn => {
            btn.addEventListener('click', function(e) {
                e.preventDefault();
                const href = this.getAttribute('href');
                Swal.fire({
                    title: 'Apakah Anda yakin?',
                    text: "Event ini, semua kandidat dan semua vote terkait akan dihapus secara permanen!",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#d33',
                    cancelButtonColor: '#3085d6',
                    confirmButtonText: 'Ya, hapus!',
                    cancelButtonText: 'Batal'
                }).then((result) => {
                    if (result.isConfirmed) {
                        window.location.href = href;
                    }
                });
            });
        });

        document.querySelectorAll('.delete-btn-kandidat').forEach(btn => {
            btn.addEventListener('click', function(e) {
                e.preventDefault();
                const href = this.getAttribute('href');
                Swal.fire({
                    title: 'Apakah Anda yakin?',
                    text: "Kandidat ini dan semua vote terkait akan dihapus secara permanen!",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#d33',
                    cancelButtonColor: '#3085d6',
                    confirmButtonText: 'Ya, hapus!',
                    cancelButtonText: 'Batal'
                }).then((result) => {
                    if (result.isConfirmed) {
                        window.location.href = href;
                    }
                });
            });
        });

        function filterUser() {
            const input = document.getElementById("searchUser");
            const filter = input.value.toUpperCase();
            const rows = document.querySelectorAll("#userTable tbody tr");
            rows.forEach(tr => {
                const tds = tr.querySelectorAll("td");
                let show = false;
                tds.forEach(td => {
                    if (td.innerText.toUpperCase().indexOf(filter) > -1) show = true;
                });
                tr.style.display = show ? "" : "none";
            });
        }
    </script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const eventFilter = document.getElementById('events_id');
            const tableBody = document.getElementById('votersTableBody');
            const rows = tableBody.getElementsByTagName('tr');

            eventFilter.addEventListener('change', function() {
                const selectedEventName = this.options[this.selectedIndex].text;

                for (let i = 0; i < rows.length; i++) {
                    const row = rows[i];
                    const rowEventName = row.getAttribute('data-event-name');

                    if (selectedEventName === 'Semua Event') {
                        row.style.display = '';
                    } else {
                        if (rowEventName === selectedEventName) {
                            row.style.display = '';
                        } else {
                            row.style.display = 'none';
                        }
                    }
                }
            });
        });
    </script>

</body>

</html>