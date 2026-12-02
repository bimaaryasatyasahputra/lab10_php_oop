<?php
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id) {
    echo '<p>ID barang tidak valid.</p>';
    return;
}

$data = $db->getBarangById($id);

if (!$data) {
    echo '<p>Data barang tidak ditemukan.</p>';
    return;
}

$pesan = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = trim($_POST['nama'] ?? '');
    $kat = $_POST['kategori'] ?? '';
    $jual = (float) ($_POST['harga_jual'] ?? 0);
    $beli = (float) ($_POST['harga_beli'] ?? 0);
    $stok = (int) ($_POST['stok'] ?? 0);
    $gambar = uploadGambar('file_gambar', $data['gambar']);

    if ($nama === '' || $kat === '') {
        $pesan = 'Nama dan kategori wajib diisi.';
    } else {
        if ($db->updateBarang($id, $kat, $nama, $gambar, $beli, $jual, $stok)) {
            $_SESSION['flash'] = 'Data barang berhasil diubah.';
            header('Location: ../user/list');
            exit;
        }

        $pesan = 'Data gagal diubah.';
    }
}

$form = new Form('', 'Simpan Perubahan');

$form->addField('nama', 'Nama Barang', 'text', [], true, $data['nama']);

$form->addField('kategori', 'Kategori', 'select', [
    'Komputer' => 'Komputer',
    'Elektronik' => 'Elektronik',
    'Hand Phone' => 'Hand Phone'
], true, $data['kategori']);

$form->addField('harga_jual', 'Harga Jual', 'text', [], true, $data['harga_jual']);
$form->addField('harga_beli', 'Harga Beli', 'text', [], true, $data['harga_beli']);
$form->addField('stok', 'Stok', 'text', [], true, $data['stok']);
$form->addField('file_gambar', 'Gambar Baru (opsional)', 'file');
?>

<section class="form-box">
    <h2>Ubah Barang</h2>

    <?php if ($pesan): ?>
        <p class="alert"><?= e($pesan) ?></p>
    <?php endif; ?>

    <?php $form->displayForm(); ?>

    <p>Gambar saat ini: <?= e($data['gambar']) ?></p>

    <a class="button secondary" href="../user/list">Kembali</a>
</section>