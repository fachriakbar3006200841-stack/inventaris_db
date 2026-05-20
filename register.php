<?php
session_start();
include 'koneksi.php';

if (isset($_POST['register'])) {
    $nama = mysqli_real_escape_string($koneksi, $_POST['nama']);
    $username = mysqli_real_escape_string($koneksi, $_POST['username']);
    $password = mysqli_real_escape_string($koneksi, $_POST['password']);

    // Cek username sudah ada
    $cek = mysqli_query($koneksi, "SELECT * FROM user WHERE username='$username'");
    if (mysqli_num_rows($cek) > 0) {
        $_SESSION['flash'] = ['type' => 'error', 'msg' => 'Username sudah terdaftar. Silakan pilih username lain.'];
        header('Location: register.php');
        exit;
    }

    // Insert user baru sebagai peminjam
    $insert = mysqli_query($koneksi, "INSERT INTO user (nama, username, password, role) VALUES ('$nama', '$username', '$password', 'peminjam')");
    if ($insert) {
        $_SESSION['flash'] = ['type' => 'success', 'msg' => 'Pendaftaran berhasil. Silakan login.'];
        header('Location: login.php');
        exit;
    } else {
        $_SESSION['flash'] = ['type' => 'error', 'msg' => 'Gagal mendaftar. Coba lagi.'];
        header('Location: register.php');
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar - XI RPL 2</title>
    <style>
        :root{--panel:rgba(255,255,255,0.08);--border:rgba(255,255,255,0.14);--text:#f8fafc;--muted:#a3b3c2;--accent:#8ed1fc}
        *{box-sizing:border-box}
        body{margin:0;font-family:'Inter','Segoe UI',sans-serif;background:linear-gradient(180deg,#111821,#0c1018);color:var(--text);display:grid;place-items:center;padding:2rem}
        .card{width:min(480px,100%);background:var(--panel);border:1px solid var(--border);border-radius:20px;padding:1.75rem}
        h1{margin:0 0 0.5rem}
        p{color:var(--muted);margin:0 0 1rem}
        label{display:block;margin:0 0 .75rem;color:var(--muted)}
        input{width:100%;padding:.9rem;border-radius:12px;border:1px solid rgba(255,255,255,0.08);background:rgba(255,255,255,0.02);color:var(--text);margin-top:.35rem}
        .actions{display:flex;gap:.75rem;justify-content:flex-end;margin-top:1rem}
        .btn{padding:.8rem 1.1rem;border-radius:999px;border:none;cursor:pointer;font-weight:700}
        .btn-primary{background:linear-gradient(135deg,#57a3ff,#8ed1fc);color:#081326}
        .btn-link{background:transparent;border:1px solid rgba(255,255,255,0.06);color:var(--text)}
    </style>
</head>
<body>
    <div class="card">
        <h1>Daftar Akun</h1>
        <p>Isi data untuk membuat akun peminjam.</p>
        <form method="POST">
            <label>Nama
                <input type="text" name="nama" required>
            </label>
            <label>Username
                <input type="text" name="username" required>
            </label>
            <label>Password
                <input type="password" name="password" required>
            </label>
            <div class="actions">
                <a href="login.php" class="btn btn-link">Kembali</a>
                <button type="submit" name="register" class="btn btn-primary">Daftar</button>
            </div>
        </form>
    </div>
</body>
</html>