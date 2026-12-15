
<?php
header("Content-Type: application/json; charset=UTF-8");

require_once __DIR__ . "/../class/Database.php";

$method = $_SERVER["REQUEST_METHOD"];

// Cek login untuk POST
if ($method === "POST") {
    if (session_status() !== PHP_SESSION_ACTIVE) {
        session_start();
    }

    if (!isset($_SESSION["user"])) {
        http_response_code(401);
        echo json_encode([
            "status" => "error",
            "message" => "Silakan login terlebih dahulu."
        ]);
        exit;
    }
}

try {
    $db = new Database();

    // Mengambil data artikel
    if ($method === "GET") {
        $data = $db->getAllArticles();

        http_response_code(200);
        echo json_encode([
            "status" => "success",
            "data" => $data
        ]);
    }

    // Menambahkan artikel
    elseif ($method === "POST") {
        $input = json_decode(
            file_get_contents("php://input"),
            true
        );

        $judul = trim($input["judul"] ?? "");
        $isi = trim($input["isi"] ?? "");

        // Validasi input
        if ($judul === "" || $isi === "") {
            http_response_code(400);
            echo json_encode([
                "status" => "error",
                "message" => "Judul dan isi wajib diisi."
            ]);
            exit;
        }

        // Simpan artikel
        if ($db->insertArticle($judul, $isi)) {
            http_response_code(201);
            echo json_encode([
                "status" => "success",
                "message" => "Artikel berhasil ditambahkan."
            ]);
        } else {
            http_response_code(500);
            echo json_encode([
                "status" => "error",
                "message" => "Gagal menyimpan artikel."
            ]);
        }
    }

    // Method tidak diizinkan
    else {
        http_response_code(405);
        echo json_encode([
            "status" => "error",
            "message" => "Method tidak diizinkan."
        ]);
    }

    $db->close();

} catch (Throwable $e) {
    error_log($e->getMessage());

    http_response_code(500);
    echo json_encode([
        "status" => "error",
        "message" => "Terjadi kesalahan pada server."
    ]);
}
?>
