<?php

require_once __DIR__ . '/common.php';

$search = $_GET['search'] ?? '';
$category = $_GET['category'] ?? '';
$requestedPage = $_GET['page'] ?? '1';
if (!is_string($search) || !is_string($category) || !is_string($requestedPage)) {
    fail(400, 'Parameter pencarian tidak valid.');
}

$search = trim($search);
if ($category !== '' && $category !== 'none') {
    $category = (string) positiveId($category);
}
$page = positiveId($requestedPage);
$perPage = 5;
// $conditions = ["(p.name LIKE ? ESCAPE '!' OR p.description LIKE ? ESCAPE '!')", 'p.category_id IS NULL', ];
$conditions = [];
$params = [];

if ($search !== '') {
    $conditions[] = "(p.name LIKE ? ESCAPE '!' OR p.description LIKE ? ESCAPE '!')";
    $pattern = '%' . str_replace(['!', '%', '_'], ['!!', '!%', '!_'], $search) . '%';
    $params[] = $pattern;
    $params[] = $pattern;
}
if ($category === 'none') {
    $conditions[] = 'p.category_id IS NULL';
} elseif ($category !== '') {
    $conditions[] = 'p.category_id = ?';
    $params[] = (int) $category;
}

$where = $conditions ? ' WHERE ' . implode(' AND ', $conditions) : '';
$countStatement = $pdo->prepare('SELECT COUNT(*) FROM products p' . $where);
$countStatement->execute($params);
$totalProducts = (int) $countStatement->fetchColumn();
$totalPages = max(1, (int) ceil($totalProducts / $perPage));
$page = min($page, $totalPages);
$offset = ($page - 1) * $perPage;

$statement = $pdo->prepare(
    'SELECT p.id, p.name, p.description, p.image, p.price, p.quantity, c.name AS category_name
     FROM products p LEFT JOIN category c ON c.id = p.category_id' . $where .
    ' ORDER BY p.id DESC LIMIT ? OFFSET ?'
);
foreach ($params as $index => $param) {
    $statement->bindValue($index + 1, $param, is_int($param) ? PDO::PARAM_INT : PDO::PARAM_STR);
}
$statement->bindValue(count($params) + 1, $perPage, PDO::PARAM_INT);
$statement->bindValue(count($params) + 2, $offset, PDO::PARAM_INT);
$statement->execute();
$products = $statement->fetchAll();
$categories = $pdo->query('SELECT id, name FROM category ORDER BY name')->fetchAll();