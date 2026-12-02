
<nav>
    <a href="/lab10_php_oop/artikel/index">Daftar Artikel</a>
    <a href="/lab10_php_oop/artikel/tambah">Tambah Artikel</a>
    <a href="/lab10_php_oop/user/list">Daftar Barang</a>
    <a href="/lab10_php_oop/user/add">Tambah Barang</a>

    <?php if (!empty($_SESSION['login'])): ?>
        <a href="/lab10_php_oop/auth/logout">Logout</a>
    <?php else: ?>
        <a href="/lab10_php_oop/auth/login">Login</a>
    <?php endif; ?>
</nav>
