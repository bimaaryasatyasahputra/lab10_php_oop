<?php
require_once __DIR__ . '/class/Database.php';

$db = new Database();
$pesan = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    if (isset($_POST["tambah"])) {
        $nama = trim($_POST["nama"]);
        $email = trim($_POST["email"]);

        if ($nama !== "" && filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $pesan = $db->insertUser($nama, $email)
                ? "Data berhasil ditambahkan."
                : "Data gagal ditambahkan.";
        } else {
            $pesan = "Nama dan email harus diisi dengan benar.";
        }
    }

    if (isset($_POST["hapus"])) {
        $id = (int) $_POST["id"];

        $pesan = $db->deleteUser($id)
            ? "Data berhasil dihapus."
            : "Data gagal dihapus.";
    }
}

$users = $db->getAllUsers();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Test Database</title>
</head>
<body>

<h2>Pengujian Database</h2>

<p><?= htmlspecialchars($pesan, ENT_QUOTES, "UTF-8") ?></p>

<h3>Tambah User</h3>
<form method="POST">
    Nama: <input type="text" name="nama" required>
    Email: <input type="email" name="email" required>
    <button type="submit" name="tambah">Tambah</button>
</form>

<h3>Data User</h3>
<table border="1" cellpadding="8">
    <tr>
        <th>ID</th>
        <th>Nama</th>
        <th>Email</th>
    </tr>

    <?php foreach ($users as $user): ?>
    <tr>
        <td><?= htmlspecialchars($user["id"]) ?></td>
        <td><?= htmlspecialchars($user["nama"]) ?></td>
        <td><?= htmlspecialchars($user["email"]) ?></td>
    </tr>
    <?php endforeach; ?>
</table>

<h3>Hapus User</h3>
<form method="POST">
    ID User: <input type="number" name="id" required>
    <button type="submit" name="hapus">Hapus</button>
</form>

</body>
</html>

<?php
$db->close();
?>