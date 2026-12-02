<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    echo "<h2>Data Form Berhasil Dikirim</h2>";

    echo "Nama: " . htmlspecialchars($_POST["nama"] ?? "") . "<br>";
    echo "Email: " . htmlspecialchars($_POST["email"] ?? "") . "<br>";
    echo "Tanggal Lahir: " . htmlspecialchars($_POST["tanggal_lahir"] ?? "") . "<br>";
    echo "Jenis Kelamin: " . htmlspecialchars($_POST["jenis_kelamin"] ?? "") . "<br>";
    echo "Agama: " . htmlspecialchars($_POST["agama"] ?? "") . "<br>";

    echo "Hobi: ";
    if (isset($_POST["hobi"]) && is_array($_POST["hobi"])) {
        echo htmlspecialchars(implode(", ", $_POST["hobi"]));
    }

    echo "<br>Alamat: " . htmlspecialchars($_POST["alamat"] ?? "");
} else {
    echo "Akses tidak valid.";
}
?>