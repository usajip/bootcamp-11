<?php
require __DIR__ . '/../crud-product-process/common.php';

$id = positiveId($_GET['id'] ?? null);
$statement = $pdo->prepare('SELECT * FROM products WHERE id = ?');
$statement->execute([$id]);
$product = $statement->fetch();
if (!$product) {
    fail(404, 'Produk tidak ditemukan.');
}
$categories = $pdo->query('SELECT id, name FROM category ORDER BY name')->fetchAll();
$title = 'Edit Produk';
$action = '../crud-product-process/update.php';
require __DIR__ . '/form.php';