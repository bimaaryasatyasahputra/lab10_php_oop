
<h2>Daftar Artikel dari API</h2>

<form id="form-artikel">
    <label>Judul</label>
    <input type="text" id="judul" required>

    <label>Isi</label>
    <textarea id="isi" required></textarea>

    <button type="submit">Simpan Artikel</button>
</form>

<p id="pesan-api" aria-live="polite"></p>

<hr>

<div id="daftar-artikel" aria-live="polite">
    Data akan dimuat...
</div>

<script src="/lab10_php_oop/assets/js/artikel-api.js" defer></script>
