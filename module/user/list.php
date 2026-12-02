
<?php
$barang = $db->getAllBarang();
?>

<section>
    <div class="heading">
        <h2>Daftar Barang</h2>
        <a class="button" href="../user/add">+ Tambah Barang</a>
    </div>

    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Gambar</th>
                    <th>Nama Barang</th>
                    <th>Kategori</th>
                    <th>Harga Beli</th>
                    <th>Harga Jual</th>
                    <th>Stok</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                <?php if (!empty($barang)): ?>
                    <?php foreach ($barang as $r): ?>
                        <tr>
                            <td>
                                <?php if (!empty($r['gambar'])): ?>
                                    <img class="product-image"
                                         src="../gambar/<?= e($r['gambar']) ?>"
                                         alt="<?= e($r['nama']) ?>">
                                <?php else: ?>
                                    Tidak ada gambar
                                <?php endif; ?>
                            </td>

                            <td><?= e($r['nama']) ?></td>
                            <td><?= e($r['kategori']) ?></td>
                            <td><?= formatRupiah($r['harga_beli']) ?></td>
                            <td><?= formatRupiah($r['harga_jual']) ?></td>
                            <td><?= (int) $r['stok'] ?></td>

                            <td>
                                <a class="button small"
                                   href="../user/edit?id=<?= (int) $r['id_barang'] ?>">
                                    Ubah
                                </a>

                                <form class="inline" method="post"
                                      action="../user/delete"
                                      onsubmit="return confirmHapus()">
                                    <input type="hidden" name="id"
                                           value="<?= (int) $r['id_barang'] ?>">
                                    <button class="button small danger">
                                        Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="7">Belum ada data barang.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</section>
