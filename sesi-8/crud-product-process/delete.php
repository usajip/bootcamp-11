<?php

require __DIR__ . '/common.php';
requirePost();

$id = positiveId($_POST['id'] ?? null);
$statement = $pdo->prepare('SELECT image FROM products WHERE id = ?');
$statement->execute([$id]);
$product = $statement->fetch();
if (!$product) {
    fail(404, 'Produk tidak ditemukan.');
}
$statement = $pdo->prepare('DELETE FROM products WHERE id = ?');
try {
    $statement->execute([$id]);
} catch (PDOException $exception) {
    if ($exception->getCode() === '23000') {
        fail(409, 'Produk tidak dapat dihapus karena masih digunakan dalam pesanan.');
    }
    throw $exception;
}
if ($statement->rowCount() === 0) {
    fail(404, 'Produk tidak ditemukan.');
}

removeProductImage($pdo, $product['image']);
redirectToProducts('deleted');