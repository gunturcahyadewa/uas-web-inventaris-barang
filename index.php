<?php
// Front controller: semua request lewat sini.
ob_start();
session_start();

define("BASE_URL", rtrim(str_replace("\\", "/", dirname($_SERVER["SCRIPT_NAME"])), "/"));

// Memanggil class
require_once __DIR__ . "/class/Database.php";
require_once __DIR__ . "/class/Form.php";
require_once __DIR__ . "/class/Upload.php";
require_once __DIR__ . "/class/Auth.php";

// ---- fungsi bantu ----
function e($v) {
    return htmlspecialchars((string)$v, ENT_QUOTES, "UTF-8");
}

function redirect($route) {
    header("Location: " . BASE_URL . "/" . ltrim($route, "/"));
    exit;
}

function flash($msg, $type = "ok") {
    $_SESSION["flash"] = ["msg" => $msg, "type" => $type];
}

function rupiah($angka) {
    return "Rp " . number_format((float)$angka, 0, ",", ".");
}

function isAdmin() {
    return (Auth::user()["role"] ?? "") === "admin";
}

function csrf_token() {
    return $_SESSION["csrf"] ??= bin2hex(random_bytes(32));
}

function csrf_field() {
    return '<input type="hidden" name="csrf" value="' . csrf_token() . '">';
}

if ($_SERVER["REQUEST_METHOD"] === "POST" && !hash_equals(csrf_token(), (string)($_POST["csrf"] ?? ""))) {
    http_response_code(419);
    exit("Sesi form kedaluwarsa. Muat ulang halaman lalu coba lagi.");
}

// ---- routing ----
$path = $_SERVER["PATH_INFO"] ?? "/barang/index";

$segments = array_values(
    array_filter(explode("/", trim($path, "/")))
);

$module = $segments[0] ?? "barang";
$page = $segments[1] ?? "index";

$routeKey = $module . "/" . $page;

// ---- daftar route ----
$routes = [
    // Barang
    "barang/index"  => __DIR__ . "/module/barang/index.php",
    "barang/tambah" => __DIR__ . "/module/barang/tambah.php",
    "barang/ubah"   => __DIR__ . "/module/barang/ubah.php",
    "barang/hapus"  => __DIR__ . "/module/barang/hapus.php",

    // Autentikasi
    "auth/register" => __DIR__ . "/module/auth/register.php",
    "auth/login"    => __DIR__ . "/module/auth/login.php",
    "auth/logout"   => __DIR__ . "/module/auth/logout.php",

    // Dashboard
    "dashboard/index" => __DIR__ . "/module/dashboard/index.php",

    // Admin
    "admin/kelola" => __DIR__ . "/module/admin/kelola.php"
];

// ---- halaman yang wajib login ----
$protectedRoutes = [
    "barang/index",
    "barang/tambah",
    "barang/ubah",
    "barang/hapus",
    "dashboard/index",
    "admin/kelola"
];

// Periksa login sebelum halaman ditampilkan
if (in_array($routeKey, $protectedRoutes, true)) {
    Auth::requireLogin();
}

// Hanya admin yang boleh mengubah data
if (in_array($routeKey, ["barang/tambah", "barang/ubah", "barang/hapus", "admin/kelola"], true)) {
    Auth::requireRole("admin");
}

// ---- template dan halaman ----
include __DIR__ . "/template/header.php";

try {
    if (isset($routes[$routeKey])) {

        require $routes[$routeKey];

    } else {

        http_response_code(404);

        echo '<div class="card">
                <h2>404: Halaman Tidak Ditemukan</h2>
                <p>Alamat yang kamu buka tidak terdaftar di aplikasi ini.</p>
                <a class="btn" href="' . BASE_URL . '/barang/index">
                    Ke Data Barang
                </a>
              </div>';
    }

} catch (Throwable $ex) {

    error_log($ex->getMessage());

    http_response_code(500);

    echo '<div class="alert err">'
        . 'Terjadi kesalahan pada server.'
        . '</div>';
}

include __DIR__ . "/template/footer.php";
?>