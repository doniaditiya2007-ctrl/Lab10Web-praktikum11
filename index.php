<?php
// Session harus dimulai sebelum template atau HTML menghasilkan output.
ob_start();
session_start();

require_once __DIR__ . "/class/Form.php";
require_once __DIR__ . "/class/Database.php";
require_once __DIR__ . "/class/Auth.php";

$path = $_SERVER["PATH_INFO"] ?? "/artikel/index";
$segments = array_values(array_filter(explode("/", trim($path, "/"))));
$module = $segments[0] ?? "artikel";
$page = $segments[1] ?? "index";
$routeKey = $module . "/" . $page;

$routes = [
    "artikel/index" => __DIR__ . "/module/artikel/index.php",
    "artikel/tambah" => __DIR__ . "/module/artikel/tambah.php",
    "artikel/ubah" => __DIR__ . "/module/artikel/ubah.php",
    "artikel/hapus" => __DIR__ . "/module/artikel/hapus.php",
    "kategori/index" => __DIR__ . "/module/kategori/index.php",
    "kategori/tambah" => __DIR__ . "/module/kategori/tambah.php",
    "kategori/ubah" => __DIR__ . "/module/kategori/ubah.php",
    "kategori/hapus" => __DIR__ . "/module/kategori/hapus.php",
    "auth/register" => __DIR__ . "/module/auth/register.php",
    "auth/login" => __DIR__ . "/module/auth/login.php",
    "auth/logout" => __DIR__ . "/module/auth/logout.php",
    "dashboard/index" => __DIR__ . "/module/dashboard/index.php",
    "profile/index" => __DIR__ . "/module/profile/index.php",
    "admin/kelola" => __DIR__ . "/module/admin/kelola.php",
];

$protectedRoutes = [
    "artikel/tambah", "artikel/ubah", "artikel/hapus",
    "kategori/tambah", "kategori/ubah", "kategori/hapus",
    "dashboard/index", "profile/index", "admin/kelola"
];

if (in_array($routeKey, $protectedRoutes, true)) {
    Auth::requireLogin();
}
if ($routeKey === "admin/kelola") {
    Auth::requireRole("admin");
}

$pageTitle = "Aplikasi Modular PHP";
include __DIR__ . "/template/header.php";

if (isset($routes[$routeKey])) {
    require $routes[$routeKey];
} else {
    http_response_code(404);
    echo '<section class="panel"><h2>404 - Halaman tidak ditemukan</h2><p>Route yang diminta tidak terdaftar.</p><a class="btn" href="/Lab10Web/artikel/index">Kembali ke Beranda</a></section>';
}

include __DIR__ . "/template/footer.php";
