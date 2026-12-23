<section>
    <div class="heading">
        <h2>Daftar Artikel</h2>
        <a class="button" href="../artikel/tambah">+ Tambah Artikel</a>
    </div>

    <div>
        <input
            type="text"
            id="searchArtikel"
            placeholder="Cari judul artikel..."
        >
    </div>

    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Judul Artikel</th>
                    <th>Isi Artikel</th>
                </tr>
            </thead>

            <tbody id="artikelTableBody">
                <tr>
                    <td colspan="3">Memuat data...</td>
                </tr>
            </tbody>
        </table>
    </div>

    <div id="paginationArtikel"></div>
</section>

<script src="/lab10_php_oop/assets/js/artikel-list.js"></script>