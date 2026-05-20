<?php
session_start();
include 'koneksi.php';

if (isset($_POST['login'])) {
    $username = mysqli_real_escape_string($koneksi, $_POST['username']);
    $password = mysqli_real_escape_string($koneksi, $_POST['password']);

    // Catatan: Untuk kemudahan praktik, password dicek secara plain text.
    $query = "SELECT * FROM user WHERE username='$username' AND password='$password'";
    $login = mysqli_query($koneksi, $query);
    $ketemu = mysqli_num_rows($login);

    if ($ketemu > 0) {
        $data = mysqli_fetch_array($login);
        $_SESSION['id_user']  = $data['id_user'];
        $_SESSION['nama']     = $data['nama'];
        $_SESSION['role']     = $data['role'];

        if ($data['role'] == 'admin') {
            header("location:admin_dashboard.php");
        } else if ($data['role'] == 'peminjam') {
            header("location:user_dashboard.php");
        }
    } else {
        echo "<script>alert('Username atau Password salah!'); window.location='login.php';</script>";
    }
}
?>