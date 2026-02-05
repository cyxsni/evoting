<?php
session_start();
include "config/db.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nim = $_POST['nim'];
    $password = $_POST['password'];

    $query = "SELECT * FROM users WHERE nim='$nim' AND password='$password'";
    $result = $conn->query($query);

    if ($result->num_rows == 1) {
        $user = $result->fetch_assoc();
        $_SESSION['user'] = $user;
        if ($user['role'] == 'admin') {
            header("Location: admin/dashboard_admin.php");
            $_SESSION['alert'] = ['title' => 'Berhasil login!', 'text' => 'Anda telah berhasil masuk ke sistem.', 'icon' => 'success'];
        } else {
            header("Location: dashboard.php");
            $_SESSION['alert'] = ['title' => 'Berhasil login!', 'text' => 'Anda telah berhasil masuk ke sistem.', 'icon' => 'success'];
        }
        exit();
    } else {
        // $error = "Login gagal! NIM atau Password salah";
        $_SESSION['alert_auth'] = ['title' => 'Gagal login!', 'text' => 'Login gagal! NIM atau Password salah.', 'icon' => 'error'];
    }
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - E-Voting</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11.23.0/dist/sweetalert2.min.css">

    <style>
    body {
        background: linear-gradient(to right, #8360c3, #2ebf91);
        width: 100%;
        min-height: 100dvh;
        max-height: 100dvh;
        display: flex;
        justify-content: center;
        align-items: center;
    }

    .card {
        padding: 30px;
        border-radius: 20px;
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
    }
    </style>
</head>

<body>
    <div class="card col-md-4">
        <h3 class="text-center mb-4">Login E-Voting</h3>
        <?php
        // if (isset($error)) echo "<div class='alert alert-danger'>$error</div>"; 
        ?>
        <form method="POST">
            <div class="mb-3">
                <label for="nim" class="form-label">NIM</label>
                <input type="text" class="form-control" id="nim" name="nim" placeholder="Masukkan NIM" required>
            </div>
            <div class="mb-3">
                <label for="password" class="form-label">Password</label>
                <input type="password" class="form-control" id="password" name="password"
                    placeholder="Masukkan Password" required>
            </div>
            <div class="d-grid">
                <button type="submit" class="btn btn-success">Login</button>
            </div>
        </form>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.23.0/dist/sweetalert2.all.min.js"></script>

    <script>
    <?php if (isset($_SESSION['alert_auth'])): ?>
    Swal.fire({
        title: '<?= $_SESSION['alert_auth']['title'] ?>',
        text: '<?= $_SESSION['alert_auth']['text'] ?>',
        icon: '<?= $_SESSION['alert_auth']['icon'] ?>',
        showConfirmButton: false,
        timer: 3000
    });
    <?php unset($_SESSION['alert_auth']); ?>
    <?php endif; ?>
    </script>
</body>

</html>

<?php
session_destroy();

?>