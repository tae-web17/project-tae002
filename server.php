<?php
header('Content-Type: application/json; charset=utf-8');

echo json_encode([
    'status' => 'success',
    'message' => 'เชื่อมต่อ API สำเร็จ',
    'data' => [
        ['id' => 1, 'name' => 'สินค้า A', 'price' => 150],
        ['id' => 2, 'name' => 'สินค้า B', 'price' => 400]
    ]
], JSON_UNESCAPED_UNICODE);
