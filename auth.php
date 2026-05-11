<?php
session_start();
require 'koneksi.php';

if (isset($_POST['register'])) {
    $nama = $_POST['nama'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $stmt = $conn->prepare("INSERT INTO users (nama, password) VALUES (?, ?)");
    $stmt->bind_param("ss", $nama, $password);
    $stmt->execute();

    echo "Registrasi berhasil!";
}

if (isset($_POST['login'])) {
    $nama = $_POST['nama'];
    $password = $_POST['password'];

    $stmt = $conn->prepare("SELECT * FROM users WHERE nama = ?");
    $stmt->bind_param("s", $nama);
    $stmt->execute();

    $result = $stmt->get_result();
    $user = $result->fetch_assoc();

    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['nama'] = $user['nama'];
        header("Location: dashboard.php");
        exit();
    } else {
        echo "Login gagal!";
    }
}
?>

<h2>Login</h2>
<form method="POST">
    Nama: <input type="text" name="nama" required><br><br>
    Password: <input type="password" name="password" required><br><br>
    <button type="submit" name="login">Login</button>
</form>

<hr>

<h2>Register</h2>
<form method="POST">
    Nama: <input type="text" name="nama" required><br><br>
    Password: <input type="password" name="password" required><br><br>
    <button type="submit" name="register">Register</button>
</form>