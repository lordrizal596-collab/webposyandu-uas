<?php
session_start();
include 'koneksi.php';

// Jika sudah login, redirect ke dashboard
if (isset($_SESSION['admin_logged_in'])) {
    header("Location: dashboard.php");
    exit;
}

$pesan = '';
$type = '';

if (isset($_POST['login'])) {
    $username = mysqli_real_escape_string($koneksi, $_POST['username']);
    $password = $_POST['password'];

    $query = "SELECT * FROM users WHERE username='$username' OR email='$username'";
    $result = mysqli_query($koneksi, $query);

    if (mysqli_num_rows($result) == 1) {
        $user = mysqli_fetch_assoc($result);
        // Verifikasi password hash
        if (password_verify($password, $user['password'])) {
            $_SESSION['admin_logged_in'] = true;
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            header("Location: dashboard.php");
            exit;
        } else {
            $pesan = "Password salah!";
            $type = "error";
        }
    } else {
        $pesan = "Username tidak ditemukan!";
        $type = "error";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login - E-Posyandu</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body { display: flex; justify-content: center; align-items: center; min-height: 100vh; background: #f0f2f5; font-family: sans-serif; }
        .auth-card { background: white; padding: 2rem; border-radius: 10px; box-shadow: 0 4px 10px rgba(0,0,0,0.1); width: 100%; max-width: 400px; }
        .form-group { margin-bottom: 1rem; }
        .form-control { width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 5px; }
        .btn-submit { width: 100%; padding: 10px; background: #ff477e; color: white; border: none; border-radius: 5px; cursor: pointer; font-weight: bold; }
        .toast { padding: 10px; margin-bottom: 10px; border-radius: 5px; color: white; }
        .success { background: #28a745; }
        .error { background: #dc3545; }
        .link-text { text-align: center; margin-top: 10px; font-size: 0.9rem; }
        .link-text a { color: #ff477e; text-decoration: none; }
    </style>
</head>
<body>
    <div class="auth-card">
        <h2 style="text-align: center; color: #ff477e;"><i class="fas fa-heartbeat"></i> Login Admin</h2>
        
        <?php if($pesan): ?>
        <div class="toast <?php echo $type; ?>"><?php echo $pesan; ?></div>
        <?php endif; ?>

        <form method="POST">
            <div class="form-group">
                <label>Username / Email</label>
                <input type="text" name="username" class="form-control" required placeholder="Masukkan username">
            </div>
            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" class="form-control" required placeholder="Masukkan password">
            </div>
            <button type="submit" name="login" class="btn-submit">Masuk</button>
        </form>
        <div class="link-text">
            Belum punya akun? <a href="register.php">Daftar disini</a>
        </div>
    </div>
</body>
</html>