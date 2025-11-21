<?php
require_once __DIR__ . '/../src/db.php';

header('Content-Type: application/json; charset=utf-8');

$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

// Route: GET /products
if ($uri === '/products' && $_SERVER['REQUEST_METHOD'] === 'GET') {
    $stmt = $pdo->query("SELECT ProductID, ProductName, UnitPrice, UnitsInStock FROM product LIMIT 100");
    echo json_encode($stmt->fetchAll());
    exit;
}

// Route: GET /products/{id}
if (preg_match('#^/products/(\d+)$#', $uri, $m) && $_SERVER['REQUEST_METHOD'] === 'GET') {
    $id = (int)$m[1];
    $stmt = $pdo->prepare("SELECT * FROM product WHERE ProductID = ?");
    $stmt->execute([$id]);
    $row = $stmt->fetch();
    if (!$row) {
        http_response_code(404);
        echo json_encode(['error' => 'not found']);
    } else {
        echo json_encode($row);
    }
    exit;
}

echo json_encode(['error' => 'endpoint not found']);
