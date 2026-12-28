<?php
require __DIR__ . '/transaction-common.php';
requireLogin('cart.php');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    checkPost();
    $id = positiveInt($_POST['id'] ?? null);
    $action = $_POST['action'] ?? '';
    if (!$id || !isset($_SESSION['cart'][$id]) || !in_array($action, ['update', 'remove'], true)) {
        http_response_code(400);
        exit('Data keranjang tidak valid.');
    }
    if ($action === 'remove') {
        unset($_SESSION['cart'][$id]);
    } else {
        $quantity = positiveInt($_POST['quantity'] ?? null);
        if (!$quantity) {
            http_response_code(400);
            exit('Jumlah produk tidak valid.');
        }
        $_SESSION['cart'][$id] = $quantity;
    }
    redirect('cart.php');
}

$cart = $_SESSION['cart'] ?? [];
$products = cartProducts($pdo, $cart);
$found = array_column($products, null, 'id');
pageStart('Keranjang Belanja');
if (!$cart): ?>
    <p>Keranjang masih kosong. <a href="index.php">Lihat produk</a></p>
<?php else: ?>
    <?php foreach ($cart as $id => $quantity): $product = $found[$id] ?? null; ?>
        <div class="card border-0 shadow-sm mb-3"><div class="card-body">
            <h2 class="h5"><?= h($product['name'] ?? 'Produk tidak tersedia') ?></h2>
            <?php if ($product): ?><p><?= h(money(cents($product['price']))) ?> &middot; Stok: <?= (int) $product['quantity'] ?></p><?php endif; ?>
            <form method="post" class="d-flex flex-wrap gap-2 align-items-center">
                <?= csrfField() ?><input type="hidden" name="id" value="<?= (int) $id ?>">
                <label for="quantity-<?= (int) $id ?>">Jumlah</label>
                <input class="form-control" style="width: 100px" id="quantity-<?= (int) $id ?>" name="quantity" type="number" min="1" max="2147483647" value="<?= (int) $quantity ?>" required>
                <button class="btn btn-outline-primary" name="action" value="update">Ubah</button>
                <button class="btn btn-outline-danger" name="action" value="remove" formnovalidate>Hapus</button>
            </form>
        </div></div>
    <?php endforeach; ?>
    <a class="btn btn-primary" href="checkout.php?source=cart">Lanjut ke Checkout</a>
<?php endif; pageEnd(); ?>
