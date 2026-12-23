<?php

require __DIR__ . '/common.php';
requirePost();

$product = productInput($pdo);
$product[2] = uploadProductImage();
$statement = $pdo->prepare(
    'INSERT INTO products (name, description, image, price, quantity, category_id) VALUES (?, ?, ?, ?, ?, ?)'
);
try {
    $statement->execute($product);
} catch (PDOException $exception) {
    removeProductImage($pdo, $product[2]);
    throw $exception;
}

redirectToProducts('created');