<?php
// Cấu hình lưu trữ. Hiện dùng JSON để chạy ngay không cần MySQL.
// Khi có MySQL, thay bằng PDO:
// $pdo = new PDO('mysql:host=localhost;dbname=shop;charset=utf8mb4', 'root', '');

define('DATA_FILE', __DIR__ . '/../data/products.json');

function readProducts(): array {
    if (!file_exists(DATA_FILE)) return [];
    $json = file_get_contents(DATA_FILE);
    return json_decode($json, true) ?: [];
}

function writeProducts(array $products): void {
    file_put_contents(DATA_FILE, json_encode($products, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
}