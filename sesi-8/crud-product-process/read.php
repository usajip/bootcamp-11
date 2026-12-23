<?php

require_once __DIR__ . '/common.php';

$products = $pdo->query(
    'SELECT p.id, p.name, p.description, p.image, p.price, p.quantity, c.name AS category_name
     FROM products p LEFT JOIN category c ON c.id = p.category_id ORDER BY p.id DESC'
)->fetchAll();