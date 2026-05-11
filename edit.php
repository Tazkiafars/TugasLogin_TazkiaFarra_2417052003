<?php
session_start();
require 'koneksi.php';

if (!isset($_SESSION['nama']) || $_SESSION['nama'] != "admin" || !isset($_GET['id'])) {
    header("Location: dashboard.php");
    exit();
}

$id = $_GET['id'];

$stmt = $conn->prepare("SELECT * FROM users WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();

$result = $stmt->get_result();
$data = $result->fetch_assoc();

if (!$data) {
    header("Location: dashboard.php");
    exit();
}

if (isset($_POST['update'])) {
    $nama = $_POST['nama'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $stmt = $conn->prepare("UPDATE users SET nama = ?, password = ? WHERE id = ?");
    $stmt->bind_param("ssi", $nama, $password, $id);
    $stmt->execute();

    header("Location: dashboard.php");
    exit();
}
?>

<h2>Edit Data Pengguna</h2>

<form method="POST">
    Nama Pengguna:<br>
    <input type="text" name="nama" value="<?php echo $data['nama']; ?>" required>
    <br><br>

    Password Baru:<br>
    <input type="password" name="password" required>
    <br><br>

    <button type="submit" name="update">Simpan Perubahan</button>
</form>

<br>

<a href="dashboard.php">
    <button>Batal</button>
</a>