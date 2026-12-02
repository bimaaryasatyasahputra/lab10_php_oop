
<?php
class Mahasiswa
{
    private $nim;
    private $nama;
    private $programStudi;

    public function __construct($nim, $nama, $programStudi)
    {
        $this->nim = $nim;
        $this->nama = $nama;
        $this->programStudi = $programStudi;
    }

    public function tampilkanData()
    {
        echo "NIM: " . $this->nim . "<br>";
        echo "Nama: " . $this->nama . "<br>";
        echo "Program Studi: " . $this->programStudi . "<br>";
    }

    public function ubahProgramStudi($programStudiBaru)
    {
        $this->programStudi = $programStudiBaru;
    }
}

// Membuat tiga object mahasiswa
$mahasiswa1 = new Mahasiswa("2026001", "Budi", "Informatika");
$mahasiswa2 = new Mahasiswa("2026002", "Andi", "Sistem Informasi");
$mahasiswa3 = new Mahasiswa("2026003", "Rina", "Manajemen");

// Menampilkan data awal
echo "<h3>Mahasiswa 1</h3>";
$mahasiswa1->tampilkanData();

echo "<h3>Mahasiswa 2</h3>";
$mahasiswa2->tampilkanData();

echo "<h3>Mahasiswa 3</h3>";
$mahasiswa3->tampilkanData();

// Mengubah program studi mahasiswa pertama
$mahasiswa1->ubahProgramStudi("Sistem Informasi");

echo "<h3>Setelah Program Studi Diubah</h3>";
$mahasiswa1->tampilkanData();

echo "<h3>Mahasiswa 2 Tetap</h3>";
$mahasiswa2->tampilkanData();
?>
