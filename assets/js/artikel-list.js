document.addEventListener('DOMContentLoaded', function () {
    const searchInput = document.getElementById('searchArtikel');
    const tableBody = document.getElementById('artikelTableBody');
    const pagination = document.getElementById('paginationArtikel');

    if (!searchInput || !tableBody || !pagination) {
        return;
    }

    let currentPage = 1;
    let searchTimer;

    async function loadArtikel(page = 1) {
        try {
            const params = new URLSearchParams({
                q: searchInput.value.trim(),
                page: page
            });

            const response = await fetch(
                `/lab10_php_oop/api/artikel-list.php?${params}`
            );

            const result = await response.json();

            if (!response.ok || !result.success) {
                throw new Error('Gagal mengambil data artikel.');
            }

            currentPage = result.pagination.current_page;
            tableBody.innerHTML = '';

            if (result.data.length === 0) {
                const row = document.createElement('tr');
                const cell = document.createElement('td');

                cell.colSpan = 3;
                cell.textContent = 'Artikel tidak ditemukan.';

                row.appendChild(cell);
                tableBody.appendChild(row);
            } else {
                result.data.forEach(function (artikel) {
                    const row = document.createElement('tr');

                    [artikel.id, artikel.judul, artikel.isi]
                        .forEach(function (value) {
                            const cell = document.createElement('td');
                            cell.textContent = value ?? '';
                            row.appendChild(cell);
                        });

                    tableBody.appendChild(row);
                });
            }

            renderPagination(result.pagination);

        } catch (error) {
            tableBody.textContent = 'Gagal memuat data artikel.';
            pagination.innerHTML = '';
            console.error(error);
        }
    }

    function renderPagination(info) {
        pagination.innerHTML = '';

        if (info.total_pages <= 1) return;

        const previous = document.createElement('button');
        previous.textContent = 'Sebelumnya';
        previous.disabled = currentPage <= 1;
        previous.addEventListener('click', () => {
            loadArtikel(currentPage - 1);
        });

        const next = document.createElement('button');
        next.textContent = 'Berikutnya';
        next.disabled = currentPage >= info.total_pages;
        next.addEventListener('click', () => {
            loadArtikel(currentPage + 1);
        });

        const label = document.createElement('span');
        label.textContent =
            ` Halaman ${currentPage} dari ${info.total_pages} `;

        pagination.append(previous, label, next);
    }

    searchInput.addEventListener('input', function () {
        clearTimeout(searchTimer);

        searchTimer = setTimeout(function () {
            loadArtikel(1);
        }, 350);
    });

    loadArtikel(1);
});