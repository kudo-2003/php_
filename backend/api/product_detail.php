<?php
header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, PUT, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') { http_response_code(204); exit; }

require_once __DIR__ . '/../models/product_model.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$method = $_SERVER['REQUEST_METHOD'];

if (!$id) {
    http_response_code(400);
    echo json_encode(['success' => false, 'error' => 'Thiếu id']);
    exit;
}

if ($method === 'GET') {
    $p = product::find($id);
    if (!$p) { http_response_code(404); echo json_encode(['success' => false, 'error' => 'Không tìm thấy']); exit; }
    echo json_encode(['success' => true, 'data' => $p], JSON_UNESCAPED_UNICODE);
} elseif ($method === 'PUT' || $method === 'PATCH') {
    $input = json_decode(file_get_contents('php://input'), true) ?: [];
    $p = product::update($id, $input);
    if (!$p) { http_response_code(404); echo json_encode(['success' => false, 'error' => 'Không tìm thấy']); exit; }
    echo json_encode(['success' => true, 'data' => $p], JSON_UNESCAPED_UNICODE);
} elseif ($method === 'DELETE') {
    if (!product::delete($id)) { http_response_code(404); echo json_encode(['success' => false, 'error' => 'Không tìm thấy']); exit; }
    echo json_encode(['success' => true, 'message' => 'Đã xóa']);
} else {
    http_response_code(405);
    echo json_encode(['success' => false, 'error' => 'Method not allowed']);
}