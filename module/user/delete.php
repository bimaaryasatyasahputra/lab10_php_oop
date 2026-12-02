
<?php
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo '<p>Metode tidak diizinkan.</p>';
    return;
}

$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);

if ($id) {
    if ($db->deleteBarang($id)) {
        $_SESSION['flash'] = 'Data barang berhasil dihapus.';
    } else {
        $_SESSION['flash'] = 'Data barang gagal dihapus.';
    }
} else {
    $_SESSION['flash'] = 'ID barang tidak valid.';
}

header('Location: ../user/list');
exit;
?>
