<?php
session_start();
require 'koneksi.php';

if (!isset($_SESSION['nama'])) {
    header("Location: auth.php");
    exit();
}

if (isset($_GET['hapus'])) {
    if ($_SESSION['nama'] == "admin") {
        $id = $_GET['hapus'];

        $stmt = $conn->prepare("DELETE FROM users WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
    }

    header("Location: dashboard.php");
    exit();
}
?>

<h2>Selamat Datang, <?php echo $_SESSION['nama']; ?>!</h2>

<a href="logout.php">
    <button>Logout</button>
</a>

<?php if ($_SESSION['nama'] == "admin") { ?>

    <h3>Menu Admin: Kelola Pengguna</h3>

    <table border="1" cellpadding="8" cellspacing="0">
        <tr>
            <th>ID</th>
            <th>Nama</th>
            <th>Aksi</th>
        </tr>

        <?php
        $result = $conn->query("SELECT id, nama FROM users");

        while ($row = $result->fetch_assoc()) {
        ?>
            <tr>
                <td><?php echo $row['id']; ?></td>
                <td><?php echo $row['nama']; ?></td>
                <td>
                    <a href="edit.php?id=<?php echo $row['id']; ?>">
                        <button>Edit</button>
                    </a>

                    <a href="dashboard.php?hapus=<?php echo $row['id']; ?>">
                        <button>Hapus</button>
                    </a>
                </td>
            </tr>
        <?php } ?>
    </table>

<?php } ?>