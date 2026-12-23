
<?php
class Database
{
    protected $conn;

    public function __construct()
    {
        require __DIR__ . '/../config.php';

        $this->conn = new mysqli(
            $config["host"],
            $config["username"],
            $config["password"],
            $config["db_name"]
        );

        if ($this->conn->connect_error) {
            error_log($this->conn->connect_error);
            throw new RuntimeException("Koneksi database gagal.");
        }

        $this->conn->set_charset("utf8mb4");
    }

    public function query($sql)
    {
        return $this->conn->query($sql);
    }

    // Method tabel users
    public function getAllUsers()
    {
        $result = $this->conn->query(
            "SELECT id, nama, email FROM users"
        );

        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function insertUser($nama, $email)
    {
        $stmt = $this->conn->prepare(
            "INSERT INTO users (nama, email) VALUES (?, ?)"
        );

        $stmt->bind_param("ss", $nama, $email);
        return $stmt->execute();
    }

    public function deleteUser($id)
    {
        $stmt = $this->conn->prepare(
            "DELETE FROM users WHERE id = ?"
        );

        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }

    // Method tabel data_barang
    public function getAllBarang()
    {
        $result = $this->conn->query(
            "SELECT * FROM data_barang ORDER BY id_barang ASC"
        );

        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function getBarangById($id)
    {
        $stmt = $this->conn->prepare(
            "SELECT * FROM data_barang WHERE id_barang = ?"
        );

        $stmt->bind_param("i", $id);
        $stmt->execute();

        return $stmt->get_result()->fetch_assoc();
    }

    public function insertBarang($kategori, $nama, $gambar, $harga_beli, $harga_jual, $stok)
    {
        $stmt = $this->conn->prepare(
            "INSERT INTO data_barang
            (kategori, nama, gambar, harga_beli, harga_jual, stok)
            VALUES (?, ?, ?, ?, ?, ?)"
        );

        $stmt->bind_param(
            "sssddi",
            $kategori,
            $nama,
            $gambar,
            $harga_beli,
            $harga_jual,
            $stok
        );

        return $stmt->execute();
    }

    public function updateBarang($id, $kategori, $nama, $gambar, $harga_beli, $harga_jual, $stok)
    {
        $stmt = $this->conn->prepare(
            "UPDATE data_barang
            SET kategori = ?, nama = ?, gambar = ?,
            harga_beli = ?, harga_jual = ?, stok = ?
            WHERE id_barang = ?"
        );

        $stmt->bind_param(
            "sssddii",
            $kategori,
            $nama,
            $gambar,
            $harga_beli,
            $harga_jual,
            $stok,
            $id
        );

        return $stmt->execute();
    }

    public function deleteBarang($id)
    {
        $stmt = $this->conn->prepare(
            "DELETE FROM data_barang WHERE id_barang = ?"
        );

        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }


public function findUserByEmail($email)
{
    $stmt = $this->conn->prepare(
        "SELECT id, nama, email, password_hash, role
         FROM users WHERE email = ? LIMIT 1"
    );

    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    return $result->fetch_assoc() ?: null;
}

public function registerUser($nama, $email, $passwordHash)
{
    $role = "user";

    $stmt = $this->conn->prepare(
        "INSERT INTO users (nama, email, password_hash, role)
         VALUES (?, ?, ?, ?)"
    );

    $stmt->bind_param("ssss", $nama, $email, $passwordHash, $role);

    return $stmt->execute();
}
    // Method tabel artikel
    public function getAllArticles()
    {
        $result = $this->conn->query(
            "SELECT id, judul, isi FROM artikel ORDER BY id DESC"
        );

        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function insertArticle($judul, $isi)
    {
        $stmt = $this->conn->prepare(
            "INSERT INTO artikel (judul, isi) VALUES (?, ?)"
        );

        $stmt->bind_param("ss", $judul, $isi);

        return $stmt->execute();
    }

    // Method pagination dan pencarian barang
public function countBarang($keyword = "")
{
    $like = "%" . $keyword . "%";

    $stmt = $this->conn->prepare(
        "SELECT COUNT(*) AS total
         FROM data_barang
         WHERE nama LIKE ? OR kategori LIKE ?"
    );

    $stmt->bind_param("ss", $like, $like);
    $stmt->execute();

    $result = $stmt->get_result();
    return (int) $result->fetch_assoc()["total"];
}

public function getBarangPage($keyword, $limit, $offset)
{
    $like = "%" . $keyword . "%";

    $stmt = $this->conn->prepare(
        "SELECT id_barang, kategori, nama, gambar,
                harga_jual, stok
         FROM data_barang
         WHERE nama LIKE ? OR kategori LIKE ?
         ORDER BY id_barang ASC
         LIMIT ? OFFSET ?"
    );

    $stmt->bind_param(
        "ssii",
        $like,
        $like,
        $limit,
        $offset
    );

    $stmt->execute();

    return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
}

public function countArtikel($keyword = "")
{
    $like = "%" . $keyword . "%";

    $stmt = $this->conn->prepare(
        "SELECT COUNT(*) AS total
         FROM artikel
         WHERE judul LIKE ?"
    );

    $stmt->bind_param("s", $like);
    $stmt->execute();

    return (int) $stmt->get_result()->fetch_assoc()["total"];
}

public function getArtikelPage($keyword, $limit, $offset)
{
    $like = "%" . $keyword . "%";

    $stmt = $this->conn->prepare(
        "SELECT id, judul, isi
         FROM artikel
         WHERE judul LIKE ?
         ORDER BY id DESC
         LIMIT ? OFFSET ?"
    );

    $stmt->bind_param("sii", $like, $limit, $offset);
    $stmt->execute();

    return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
}
    public function close()
    {
        $this->conn->close();
    }
}
?>
