<?php
require __DIR__ . '/transaction-common.php';

$id = positiveInt($_SERVER['REQUEST_METHOD'] === 'POST' ? ($_POST['id'] ?? null) : ($_GET['id'] ?? null));
if (!$id) {
    http_response_code(400);
    exit('Produk tidak valid.');
}
$statement = $pdo->prepare('SELECT id, name, description, image, price, quantity FROM products WHERE id = ?');
$statement->execute([$id]);
$product = $statement->fetch();
if (!$product) {
    http_response_code(404);
    exit('Produk tidak ditemukan.');
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    checkPost();
    $action = $_POST['action'] ?? '';
    if (!in_array($action, ['buy', 'cart'], true)) {
        http_response_code(400);
        exit('Aksi tidak valid.');
    }
    $current = $action === 'cart' ? ($_SESSION['cart'][$id] ?? 0) : 0;
    if ((int) $product['quantity'] <= $current) {
        $error = 'Stok produk tidak mencukupi.';
    } else {
        if ($action === 'buy') {
            $_SESSION['direct_purchase'] = [$id => 1];
            $destination = 'checkout.php?source=direct';
        } else {
            $_SESSION['cart'][$id] = $current + 1;
            $destination = 'cart.php';
        }
        requireLogin($destination);
        redirect($destination);
    }
}

$image = $product['image'];
if (!is_string($image) || !preg_match('~^uploads/products/[a-f0-9]{32}\.(jpg|png|gif|webp)$~D', $image)) {
    $image = 'product-placeholder.svg';
}
pageStart('Detail Produk');
?>
<div class="card border-0 shadow-sm"><div class="card-body p-4"><div class="row g-4">
    <div class="col-md-5"><img src="<?= h($image) ?>" alt="<?= h($product['name']) ?>" class="img-fluid rounded" onerror="this.onerror=null;this.src='product-placeholder.svg'"></div>
    <div class="col-md-7">
        <h2 class="h4"><?= h($product['name']) ?></h2>
        <p class="fs-4 text-primary fw-bold"><?= h(money(cents($product['price']))) ?></p>
        <p><?= nl2br(h($product['description'] ?? '')) ?></p>
        <p>Stok: <?= (int) $product['quantity'] ?></p>
        <?php if ($error): ?><div class="alert alert-danger"><?= h($error) ?></div><?php endif; ?>
        <form method="post" class="d-flex flex-wrap gap-2">
            <?= csrfField() ?><input type="hidden" name="id" value="<?= $id ?>">
            <button class="btn btn-primary" name="action" value="buy" <?= (int) $product['quantity'] < 1 ? 'disabled' : '' ?>>Beli Langsung</button>
            <button class="btn btn-outline-primary" name="action" value="cart" <?= (int) $product['quantity'] < 1 ? 'disabled' : '' ?>>Tambah ke Keranjang</button>
        </form>
    </div>
</div></div></div>
<?php pageEnd(); ?>
