<section>
    <div class="heading">
        <h2>Daftar Barang</h2>
        <a class="button" href="../user/add">+ Tambah Barang</a>
    </div>

    <div>
        <input
            type="text"
            id="searchBarang"
            placeholder="Cari nama atau kategori barang..."
        >
    </div>

    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Kategori</th>
                    <th>Nama Barang</th>
                    <th>Harga Jual</th>
                    <th>Stok</th>
                </tr>
            </thead>

            <tbody id="barangTableBody">
                <tr>
                    <td colspan="5">Memuat data...</td>
                </tr>
            </tbody>
        </table>
    </div>

    <div id="paginationBarang"></div>
</section>

<script src="/lab10_php_oop/assets/js/barang-list.js"></script>