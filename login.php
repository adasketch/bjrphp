<?php
// Username dan password yang ditentukan
$valid_username = "admin";
$valid_password = "12345";

// Ambil input dari form
$username = $_POST['username'];
$password = $_POST['password'];

// Validasi login
if ($username === $valid_username && $password === $valid_password) {
    echo "<h2>Login Berhasil!</h2>";
    echo "<p>Selamat datang, <b>$username</b></p>";
} else {
    echo "<h2>Login Gagal!</h2>";
    echo "<p>Username atau password salah.</p>";
    echo '<a href="login.html">Kembali ke halaman login</a>';
}
?>
