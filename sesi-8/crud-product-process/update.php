<?php

require __DIR__ . '/common.php';
requirePost();

$id = positiveId($_POST['id'] ?? null);
$statement = $pdo->prepare('SELECT image FROM products WHERE id = ?');
$statement->execute([$id]);
$existing = $statement->fetch();
if (!$existing) {
    fail(404, 'Produk tidak ditemukan.');
}

$product = productInput($pdo);
$newImage = uploadProductImage();
$product[2] = $newImage ?? $existing['image'];
$product[] = $id;
$statement = $pdo->prepare(
    'UPDATE products SET name = ?, description = ?, image = ?, price = ?, quantity = ?, category_id = ? WHERE id = ?'
);
try {
    $statement->execute($product);
} catch (PDOException $exception) {
    removeProductImage($pdo, $newImage);
    throw $exception;
}
if ($newImage !== null) {
    removeProductImage($pdo, $existing['image']);
}

redirectToProducts('updated');