
<?php
session_start();
ob_start();

require_once __DIR__ . "/class/Database.php";
require_once __DIR__ . "/class/Form.php";
require_once __DIR__ . "/class/Auth.php";
require_once __DIR__ . "/helpers/functions.php";

$db = new Database();

$path = $_SERVER["PATH_INFO"] ?? "/artikel/index";
$segments = array_values(array_filter(explode("/", trim($path, "/"))));

$module = $segments[0] ?? "artikel";
$page = $segments[1] ?? "index";

$routes = [
    "auth/register" => __DIR__ . "/module/auth/register.php",
    "auth/login" => __DIR__ . "/module/auth/login.php",
    "auth/logout" => __DIR__ . "/module/auth/logout.php",

    "dashboard/index" => __DIR__ . "/module/dashboard/index.php",

    "artikel/index" => __DIR__ . "/module/artikel/index.php",
    "artikel/api-demo" => __DIR__ . "/module/artikel/api-demo.php",
    "artikel/tambah" => __DIR__ . "/module/artikel/tambah.php",
    "artikel/ubah" => __DIR__ . "/module/artikel/ubah.php",

    "user/list" => __DIR__ . "/module/user/list.php",
    "user/add" => __DIR__ . "/module/user/add.php",
    "user/edit" => __DIR__ . "/module/user/edit.php",
    "user/delete" => __DIR__ . "/module/user/delete.php",
    "admin/kelola" => __DIR__ . "/module/admin/kelola.php",
];

$routeKey = $module . "/" . $page;

$protectedRoutes = [
    "dashboard/index",
    "artikel/tambah",
    "artikel/ubah",
    "user/add",
    "user/edit",
    "user/delete"
];

if (in_array($routeKey, $protectedRoutes, true)) {
    Auth::requireLogin();
}

include __DIR__ . "/template/header.php";

if (isset($routes[$routeKey])) {
    require $routes[$routeKey];
} else {
    http_response_code(404);
    echo "<h2>404 - Modul atau halaman tidak ditemukan</h2>";
}

include __DIR__ . "/template/footer.php";
?>
