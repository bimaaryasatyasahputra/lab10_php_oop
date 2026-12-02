<?php
$pesan = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = trim($_POST['nama'] ?? '');
    $kat = $_POST['kategori'] ?? '';
    $jual = (float) ($_POST['harga_jual'] ?? 0);
    $beli = (float) ($_POST['harga_beli'] ?? 0);
    $stok = (int) ($_POST['stok'] ?? 0);
    $gambar = uploadGambar('file_gambar');

    if ($nama === '' || $kat === '') {
        $pesan = 'Nama dan kategori wajib diisi.';
    } else {
        if ($db->insertBarang($kat, $nama, $gambar, $beli, $jual, $stok)) {
            $_SESSION['flash'] = 'Data barang berhasil ditambahkan.';
            header('Location: ../user/list');
            exit;
        }

        $pesan = 'Data gagal disimpan.';
    }
}

$form = new Form('', 'Simpan Barang');
$form->addField('nama', 'Nama Barang', 'text', [], true);
$form->addField('kategori', 'Kategori', 'select', [
    'Komputer' => 'Komputer',
    'Elektronik' => 'Elektronik',
    'Hand Phone' => 'Hand Phone'
], true);
$form->addField('harga_jual', 'Harga Jual', 'text', [], true);
$form->addField('harga_beli', 'Harga Beli', 'text', [], true);
$form->addField('stok', 'Stok', 'text', [], true);
?>

<section class="form-box">
    <h2>Tambah Barang</h2>

    <?php if ($pesan): ?>
        <p class="alert"><?= e($pesan) ?></p>
    <?php endif; ?>

    <?php $form->displayForm(); ?>

    <a class="button secondary" href="../user/list">Kembali</a>
</section>