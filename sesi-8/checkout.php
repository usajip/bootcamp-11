<?php
require __DIR__ . '/transaction-common.php';

$source = $_SERVER['REQUEST_METHOD'] === 'POST' ? ($_POST['source'] ?? '') : ($_GET['source'] ?? '');
if (!in_array($source, ['cart', 'direct'], true)) {
    http_response_code(400);
    exit('Sumber checkout tidak valid.');
}
requireLogin('checkout.php?source=' . $source);
$key = $source === 'cart' ? 'cart' : 'direct_purchase';
$cart = $_SESSION[$key] ?? [];
$error = '';
$products = [];
$total = 0;
$phone = '';
$address = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    checkPost();
    $phone = trim(is_string($_POST['phone'] ?? null) ? $_POST['phone'] : '');
    $address = trim(is_string($_POST['address'] ?? null) ? $_POST['address'] : '');
    if (!$cart) {
        $error = 'Tidak ada produk untuk checkout.';
    } elseif (!preg_match('/\A[0-9+() -]{1,20}\z/D', $phone) || !preg_match('/[0-9]/', $phone)) {
        $error = 'Nomor telepon wajib diisi, maksimal 20 karakter, dan hanya boleh berisi angka, spasi, +, -, atau tanda kurung.';
    } elseif (!preg_match('/\A.{1,1000}\z/usD', $address)) {
        $error = 'Alamat wajib diisi dan maksimal 1000 karakter.';
    } else {
        $pdo->beginTransaction();
        $products = cartProducts($pdo, $cart, true);
        if (count($products) !== count($cart)) {
            $error = 'Ada produk yang tidak lagi tersedia. Periksa kembali keranjang Anda.';
        }
        foreach ($products as $product) {
            $quantity = $cart[$product['id']];
            $price = cents($product['price']);
            if ($quantity > (int) $product['quantity']) {
                $error = 'Stok ' . $product['name'] . ' tidak mencukupi.';
                break;
            }
            if ($price > 0 && $quantity > intdiv(999999999999 - $total, $price)) {
                $error = 'Total pesanan melebihi batas yang dapat disimpan.';
                break;
            }
            $total += $price * $quantity;
        }
        if ($error !== '') {
            $pdo->rollBack();
        } else {
            $orderNumber = 'INV-' . strtoupper(bin2hex(random_bytes(12)));
            $statement = $pdo->prepare('INSERT INTO orders (order_number, total_price, user_id, status, phone, address) VALUES (?, ?, ?, ?, ?, ?)');
            $statement->execute([$orderNumber, sprintf('%d.%02d', intdiv($total, 100), $total % 100), $_SESSION['user_id'], 'pending', $phone, $address]);
            $orderId = (int) $pdo->lastInsertId();
            $itemStatement = $pdo->prepare('INSERT INTO order_items (order_id, product_id, quantity, price) VALUES (?, ?, ?, ?)');
            $stockStatement = $pdo->prepare('UPDATE products SET quantity = quantity - ? WHERE id = ?');
            foreach ($products as $product) {
                $quantity = $cart[$product['id']];
                $itemStatement->execute([$orderId, $product['id'], $quantity, $product['price']]);
                $stockStatement->execute([$quantity, $product['id']]);
            }
            $pdo->commit();
            unset($_SESSION[$key]);
            redirect('invoice.php?id=' . $orderId);
        }
    }
}

$products = cartProducts($pdo, $cart);
$found = array_column($products, null, 'id');
$total = 0;
$valid = (bool) $cart;
foreach ($cart as $id => $quantity) {
    if (!isset($found[$id]) || $quantity > (int) $found[$id]['quantity']) {
        $valid = false;
        continue;
    }
    $price = cents($found[$id]['price']);
    if ($price > 0 && $quantity > intdiv(999999999999 - $total, $price)) {
        $valid = false;
        continue;
    }
    $total += $price * $quantity;
}
pageStart('Checkout');
?>
<?php if ($error): ?><div class="alert alert-danger" role="alert"><?= h($error) ?></div><?php endif; ?>
<?php if (!$cart): ?>
    <p>Tidak ada produk untuk checkout. <a href="index.php">Lihat produk</a></p>
<?php else: ?>
    <?php if (!$valid): ?><div class="alert alert-warning">Produk tidak tersedia, stok tidak cukup, atau total melebihi batas. Periksa kembali pilihan Anda.</div><?php endif; ?>
    <div class="card border-0 shadow-sm"><div class="card-body">
        <?php foreach ($cart as $id => $quantity): $product = $found[$id] ?? null; ?>
            <div class="d-flex justify-content-between border-bottom py-2">
                <span><?= h($product['name'] ?? 'Produk tidak tersedia') ?> &times; <?= (int) $quantity ?></span>
                <span><?= $product ? h(money(cents($product['price']))) . ' / item' : '-' ?></span>
            </div>
        <?php endforeach; ?>
        <?php if ($valid): ?><p class="fw-bold mt-3">Total: <?= h(money($total)) ?></p><?php endif; ?>
        <p class="text-muted">Pesanan akan dibuat dengan status menunggu pembayaran. Pembayaran belum terintegrasi.</p>
        <form method="post">
            <?= csrfField() ?><input type="hidden" name="source" value="<?= h($source) ?>">
            <div class="mb-3">
                <label class="form-label" for="phone">Nomor telepon</label>
                <input class="form-control" id="phone" name="phone" type="tel" maxlength="20" autocomplete="tel" required value="<?= h($phone) ?>">
            </div>
            <div class="mb-3">
                <label class="form-label" for="address">Alamat pengiriman</label>
                <textarea class="form-control" id="address" name="address" rows="3" maxlength="1000" autocomplete="street-address" required><?= h($address) ?></textarea>
            </div>
            <button class="btn btn-primary" <?= !$valid ? 'disabled' : '' ?>>Buat Pesanan</button>
        </form>
    </div></div>
<?php endif; pageEnd(); ?>
