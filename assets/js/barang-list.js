document.addEventListener('DOMContentLoaded', function () {
    const searchInput = document.getElementById('searchBarang');
    const tableBody = document.getElementById('barangTableBody');
    const pagination = document.getElementById('paginationBarang');

    if (!searchInput || !tableBody || !pagination) {
        return;
    }

    let currentPage = 1;
    let keyword = '';
    let searchTimer;

    async function loadBarang(page = 1) {
        try {
            const params = new URLSearchParams({
                q: keyword,
                page: page
            });

           const response = await fetch(
    `/lab10_php_oop/api/barang-list.php?${params}`
);

            const result = await response.json();

            if (!response.ok || !result.success) {
                throw new Error('Gagal mengambil data barang.');
            }

            currentPage = result.pagination.current_page;

            tableBody.innerHTML = '';

            if (result.data.length === 0) {
                tableBody.innerHTML = `
                    <tr>
                        <td colspan="7">Data barang tidak ditemukan.</td>
                    </tr>
                `;
            } else {
                result.data.forEach(function (barang) {
                    const row = document.createElement('tr');

                    [
                        barang.id_barang,
                        barang.kategori,
                        barang.nama,
                        barang.harga_jual,
                        barang.stok
                    ].forEach(function (value) {
                        const cell = document.createElement('td');
                        cell.textContent = value ?? '';
                        row.appendChild(cell);
                    });

                    tableBody.appendChild(row);
                });
            }

            renderPagination(result.pagination);

        } catch (error) {
            tableBody.innerHTML = `
                <tr>
                    <td colspan="7">Gagal memuat data barang.</td>
                </tr>
            `;

            pagination.innerHTML = '';
            console.error(error);
        }
    }

    function renderPagination(info) {
        pagination.innerHTML = '';

        if (info.total_pages <= 1) {
            return;
        }

        const previous = document.createElement('button');
        previous.textContent = 'Sebelumnya';
        previous.disabled = currentPage <= 1;
        previous.addEventListener('click', function () {
            loadBarang(currentPage - 1);
        });

        const next = document.createElement('button');
        next.textContent = 'Selanjutnya';
        next.disabled = currentPage >= info.total_pages;
        next.addEventListener('click', function () {
            loadBarang(currentPage + 1);
        });

        const infoText = document.createElement('span');
        infoText.textContent =
            ` Halaman ${currentPage} dari ${info.total_pages} `;

        pagination.append(previous, infoText, next);
    }

    searchInput.addEventListener('input', function () {
        clearTimeout(searchTimer);

        searchTimer = setTimeout(function () {
            keyword = searchInput.value.trim();
            loadBarang(1);
        }, 300);
    });

    loadBarang();
});