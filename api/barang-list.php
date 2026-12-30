<?php
require_once __DIR__ . "/../class/Database.php";
ini_set("display_errors", "0");
header("Content-Type: application/json; charset=utf-8");
session_start();
if (!isset($_SESSION["user"])) {
    http_response_code(401);
    echo json_encode(["success" => false, "message" => "Silakan login terlebih dahulu"]);
    exit;
}

try {
    $db = new Database();
    $q = $_GET["q"] ?? "";
    $q = is_string($q) ? trim($q) : "";
    $kategori = is_string($_GET["kategori"] ?? null) ? $_GET["kategori"] : "";
    $page = max(1, (int) ($_GET["page"] ?? 1));
    $perPage = 10;

    $total = $db->countBarang($q, $kategori);
    $totalPages = (int) ceil($total / $perPage);
    $page = min($page, max(1, $totalPages));

    echo json_encode([
        "success" => true,
        "data" => $db->getBarangPage($q, $perPage, ($page - 1) * $perPage, $kategori),
        "pagination" => [
            "current_page" => $page,
            "total" => $total,
            "total_pages" => $totalPages
        ]
    ]);
} catch (Throwable $e) {
    error_log($e->getMessage());
    http_response_code(500);
    echo json_encode(["success" => false, "message" => "Gagal mengambil data."]);
}