<?php
session_start();
include 'koneksi.php';

$pesan = '';
$type = '';

if (isset($_POST['register'])) {
    $username = mysqli_real_escape_string($koneksi, $_POST['username']);
    $email = mysqli_real_escape_string($koneksi, $_POST['email']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT); // Hash password

    // Cek apakah username atau email sudah ada
    $cek = mysqli_query($koneksi, "SELECT * FROM users WHERE username='$username' OR email='$email'");
    if (mysqli_num_rows($cek) > 0) {
        $pesan = "Username atau Email sudah terdaftar!";
        $type = "error";
    } else {
        $sql = "INSERT INTO users (username, email, password, role) VALUES ('$username', '$email', '$password', 'admin')";
        if (mysqli_query($koneksi, $sql)) {
            $pesan = "Registrasi berhasil! Silakan login.";
            $type = "success";
        } else {
            $pesan = "Terjadi kesalahan: " . mysqli_error($koneksi);
            $type = "error";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Register - E-Posyandu</title>
    <link rel="stylesheet" href="style.css">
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
        <h2 style="text-align: center; color: #ff477e;"><i class="fas fa-heartbeat"></i> Register Kader</h2>
        
        <?php if($pesan): ?>
        <div class="toast <?php echo $type; ?>"><?php echo $pesan; ?></div>
        <?php endif; ?>

        <form method="POST">
            <div class="form-group">
                <label>Username</label>
                <input type="text" name="username" class="form-control" required placeholder="Nama pengguna">
            </div>
            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email" class="form-control" required placeholder="email@contoh.com">
            </div>
            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" class="form-control" required placeholder="Minimal 6 karakter">
            </div>
            <button type="submit" name="register" class="btn-submit">Daftar Sekarang</button>
        </form>
        <div class="link-text">
            Sudah punya akun? <a href="login.php">Login disini</a>
        </div>
    </div>
</body>
</html>