<?php
require __DIR__ . '/../crud-product-process/common.php';

$product = ['name' => '', 'description' => '', 'image' => '', 'price' => '', 'quantity' => '0', 'category_id' => ''];
$categories = $pdo->query('SELECT id, name FROM category ORDER BY name')->fetchAll();
$title = 'Tambah Produk';
$action = '../crud-product-process/create.php';
require __DIR__ . '/form.php';