<?php
header('Content-Type: application/json; charset=utf-8');

require_once __DIR__ . '/../class/Database.php';

try {
    $db = new Database();

    $keyword = trim($_GET['q'] ?? '');
    $page = filter_var($_GET['page'] ?? 1, FILTER_VALIDATE_INT);

    if ($page === false || $page < 1) {
        $page = 1;
    }

    $perPage = 10;

    // Hitung jumlah seluruh data
    $total = $db->countBarang($keyword);

    // Hitung jumlah halaman
    $totalPages = (int) ceil($total / $perPage);

    // Pastikan halaman tidak melebihi jumlah halaman
    if ($totalPages > 0 && $page > $totalPages) {
        $page = $totalPages;
    }

    $offset = ($page - 1) * $perPage;

    // Ambil data sesuai halaman dan pencarian
    $data = $db->getBarangPage(
        $keyword,
        $perPage,
        $offset
    );

    echo json_encode([
        'success' => true,
        'data' => $data,
        'pagination' => [
            'current_page' => $page,
            'per_page' => $perPage,
            'total' => $total,
            'total_pages' => $totalPages
        ]
    ]);

} catch (Throwable $e) {
    error_log($e->getMessage());

    http_response_code(500);

    echo json_encode([
        'success' => false,
        'message' => 'Gagal mengambil data barang.'
    ]);
}